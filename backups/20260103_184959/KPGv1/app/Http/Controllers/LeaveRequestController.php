<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use App\Services\LeaveService;
use App\Exceptions\Custom\LeaveRequestException;
use App\Exceptions\Custom\UnauthorizedActionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    protected $leaveService;

    public function __construct(LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    public function index(Request $request)
    {
        try {
            $query = LeaveRequest::with(['employee.department', 'leaveType']);

            if ($request->filled('status')) {
                $query->where('approval_status', $request->status);
            }

            if ($request->filled('leave_type')) {
                $query->where('leave_type_id', $request->leave_type);
            }

            if ($request->filled('department')) {
                $query->whereHas('employee', function($q) use ($request) {
                    $q->where('department_id', $request->department);
                });
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->whereHas('employee', function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                });
            }

            // Filter by overall status
            if ($request->filled('overall_status')) {
                $overallStatus = $request->overall_status;
                switch ($overallStatus) {
                    case 'pending':
                        $query->whereIn('approval_status', ['pending_manager', 'pending_admin']);
                        break;
                    case 'approved':
                        $query->where('approval_status', 'approved')
                              ->where(function($q) {
                                  // Approved but not currently on leave
                                  $q->where('start_date', '>', now())
                                    ->orWhere('end_date', '<', now());
                              });
                        break;
                    case 'on_leave':
                        $query->where('approval_status', 'approved')
                              ->where('start_date', '<=', now())
                              ->where('end_date', '>=', now());
                        break;
                    case 'rejected':
                        $query->where('approval_status', 'rejected');
                        break;
                }
            }

            $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15);
            $leaveTypes = LeaveType::all();
            $departments = Department::all();

            // Calculate stats
            $stats = [
                'pending_manager' => LeaveRequest::where('approval_status', 'pending_manager')->count(),
                'pending_admin' => LeaveRequest::where('approval_status', 'pending_admin')->count(),
                'approved' => LeaveRequest::where('approval_status', 'approved')->count(),
                'rejected' => LeaveRequest::where('approval_status', 'rejected')->count(),
                'on_leave_today' => LeaveRequest::where('approval_status', 'approved')
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now())
                    ->count(),
            ];

            return view('leave-requests.index', compact('leaveRequests', 'leaveTypes', 'departments', 'stats'));
        } catch (\Exception $e) {
            Log::error('Error fetching leave requests', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to load leave requests. Please try again.');
        }
    }

    public function create()
    {
        try {
            $user = auth()->user();
            $leaveTypes = LeaveType::active()->get();
            $employees = collect();

            if ($user->canManageHR()) {
                $employees = Employee::active()->get();
            }

            return view('leave-requests.create', compact('leaveTypes', 'employees'));
        } catch (\Exception $e) {
            Log::error('Error loading leave request form', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('leave-requests.index')
                           ->with('error', 'Failed to load form. Please try again.');
        }
    }

    public function store(Request $request)
    {
        try {
            $user = auth()->user();

            $validated = $request->validate([
                'employee_id' => $user->canManageHR() ? 'required|exists:employees,id' : 'nullable',
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after_or_equal:start_date',
                'reason' => 'nullable|string|max:1000',
            ]);

            if (!$user->canManageHR()) {
                if (!$user->employee) {
                    throw new LeaveRequestException('Employee record not found for current user.');
                }
                $validated['employee_id'] = $user->employee->id;
            }

            $employee = Employee::findOrFail($validated['employee_id']);
            $startDate = Carbon::parse($validated['start_date']);
            $endDate = Carbon::parse($validated['end_date']);
            $daysRequested = $startDate->diffInDays($endDate) + 1;

            // Validate leave request using LeaveService
            $errors = $this->leaveService->validateLeaveRequest(
                $employee,
                $validated['leave_type_id'],
                $startDate,
                $endDate,
                $daysRequested
            );

            if (!empty($errors)) {
                return redirect()->back()
                               ->withErrors($errors)
                               ->withInput();
            }

            DB::beginTransaction();

            try {
                // Reserve leave days (mark as pending)
                $this->leaveService->reserveLeave(
                    $employee,
                    $validated['leave_type_id'],
                    $daysRequested,
                    $startDate->year
                );

                // Create leave request
                $validated['days_requested'] = $daysRequested;
                $leaveRequest = LeaveRequest::create($validated);

                DB::commit();

                return redirect()->route('leave-requests.index')
                               ->with('success', 'Leave request submitted successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (LeaveRequestException $e) {
            return redirect()->back()
                           ->with('error', $e->getMessage())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating leave request', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'data' => $request->all(),
            ]);

            return redirect()->back()
                           ->with('error', 'Failed to submit leave request. Please try again.')
                           ->withInput();
        }
    }

    public function show(LeaveRequest $leaveRequest)
    {
        try {
            // Authorization check
            $user = auth()->user();
            if (!$user->can('view', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to view this leave request.');
            }

            $leaveRequest->load([
                'employee.department',
                'leaveType',
                'managerApprovedBy',
                'adminApprovedBy'
            ]);

            // Get leave balance for this employee
            $year = Carbon::parse($leaveRequest->start_date)->year;
            $balance = $leaveRequest->employee->getCurrentYearLeaveBalance($leaveRequest->leave_type_id);

            return view('leave-requests.show', compact('leaveRequest', 'balance'));
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('leave-requests.index')
                           ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error viewing leave request', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('leave-requests.index')
                           ->with('error', 'Failed to load leave request details.');
        }
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('update', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to edit this leave request.');
            }

            if ($leaveRequest->approval_status === 'approved' || $leaveRequest->approval_status === 'rejected') {
                return redirect()->route('leave-requests.show', $leaveRequest)
                               ->with('error', 'Cannot edit approved/rejected leave request.');
            }

            $leaveTypes = LeaveType::active()->get();

            return view('leave-requests.edit', compact('leaveRequest', 'leaveTypes'));
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('leave-requests.index')
                           ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error loading leave request edit form', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('leave-requests.index')
                           ->with('error', 'Failed to load edit form.');
        }
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('update', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to update this leave request.');
            }

            if ($leaveRequest->approval_status === 'approved' || $leaveRequest->approval_status === 'rejected') {
                return redirect()->route('leave-requests.show', $leaveRequest)
                               ->with('error', 'Cannot update approved/rejected leave request.');
            }

            $validated = $request->validate([
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after_or_equal:start_date',
                'reason' => 'nullable|string|max:1000',
            ]);

            $startDate = Carbon::parse($validated['start_date']);
            $endDate = Carbon::parse($validated['end_date']);
            $daysRequested = $startDate->diffInDays($endDate) + 1;

            // Validate using LeaveService
            $errors = $this->leaveService->validateLeaveRequest(
                $leaveRequest->employee,
                $validated['leave_type_id'],
                $startDate,
                $endDate,
                $daysRequested,
                $leaveRequest->id // Exclude current request from conflict check
            );

            if (!empty($errors)) {
                return redirect()->back()
                               ->withErrors($errors)
                               ->withInput();
            }

            DB::beginTransaction();

            try {
                // If leave type or days changed, update balance reservation
                $oldDays = $leaveRequest->days_requested;
                $oldLeaveTypeId = $leaveRequest->leave_type_id;
                $year = Carbon::parse($leaveRequest->start_date)->year;

                // Remove old reservation
                $balance = $leaveRequest->employee->getCurrentYearLeaveBalance($oldLeaveTypeId);
                if ($balance) {
                    $balance->removePendingDays($oldDays);
                }

                // Add new reservation
                $this->leaveService->reserveLeave(
                    $leaveRequest->employee,
                    $validated['leave_type_id'],
                    $daysRequested,
                    $year
                );

                // Update leave request
                $validated['days_requested'] = $daysRequested;
                $leaveRequest->update($validated);

                DB::commit();

                return redirect()->route('leave-requests.show', $leaveRequest)
                               ->with('success', 'Leave request updated successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('leave-requests.index')
                           ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error updating leave request', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()
                           ->with('error', 'Failed to update leave request.')
                           ->withInput();
        }
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('delete', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to delete this leave request.');
            }

            if ($leaveRequest->approval_status === 'approved' || $leaveRequest->approval_status === 'rejected') {
                return redirect()->route('leave-requests.index')
                               ->with('error', 'Cannot delete approved/rejected leave request.');
            }

            DB::beginTransaction();

            try {
                // Cancel the leave (releases reserved days)
                $this->leaveService->cancelLeave($leaveRequest);

                // Delete the request
                $leaveRequest->delete();

                DB::commit();

                return redirect()->route('leave-requests.index')
                               ->with('success', 'Leave request deleted successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('leave-requests.index')
                           ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error deleting leave request', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('leave-requests.index')
                           ->with('error', 'Failed to delete leave request.');
        }
    }

    public function export(Request $request)
    {
        try {
            $query = LeaveRequest::with(['employee.department', 'leaveType']);

            // Apply the same filters as the reports
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            if ($request->filled('department_id')) {
                $query->whereHas('employee', function($q) use ($request) {
                    $q->where('department_id', $request->department_id);
                });
            }

            if ($request->filled('leave_type_id')) {
                $query->where('leave_type_id', $request->leave_type_id);
            }

            if ($request->filled('start_date')) {
                $query->whereDate('start_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('end_date', '<=', $request->end_date);
            }

            if ($request->filled('status')) {
                $query->where('approval_status', $request->status);
            }

            $leaves = $query->orderBy('start_date', 'desc')->get();

            $filename = 'leave_requests_' . date('Y-m-d_H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($leaves) {
                $file = fopen('php://output', 'w');

                // UTF-8 BOM for proper Excel encoding
                fwrite($file, "\xEF\xBB\xBF");

                // CSV Headers
                fputcsv($file, [
                    'Employee Code',
                    'Employee Name',
                    'Department',
                    'Job Title',
                    'Leave Type',
                    'Start Date',
                    'End Date',
                    'Days Requested',
                    'Reason',
                    'Status',
                    'Applied Date',
                    'Approved By',
                    'Approved Date',
                    'Rejection Reason'
                ]);

                // Data rows
                foreach ($leaves as $leave) {
                    $approvedBy = '';
                    if ($leave->approved_by) {
                        $approver = Employee::find($leave->approved_by);
                        $approvedBy = $approver ? $approver->first_name . ' ' . $approver->last_name : '';
                    }

                    fputcsv($file, [
                        $leave->employee->employee_code ?? '',
                        $leave->employee->first_name . ' ' . $leave->employee->last_name,
                        $leave->employee->department->name ?? 'No Department',
                        $leave->employee->job_title ?? '',
                        $leave->leaveType->name ?? 'Unknown',
                        Carbon::parse($leave->start_date)->format('Y-m-d'),
                        Carbon::parse($leave->end_date)->format('Y-m-d'),
                        $leave->days_requested,
                        $leave->reason,
                        ucfirst($leave->status),
                        $leave->created_at->format('Y-m-d H:i:s'),
                        $approvedBy,
                        $leave->approved_at ? Carbon::parse($leave->approved_at)->format('Y-m-d H:i:s') : '',
                        $leave->rejection_reason ?? ''
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Error exporting leave requests', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to export leave requests.');
        }
    }

    public function approvers()
    {
        try {
            // Get departments with their managers and employee counts
            $departments = Department::with(['manager.user', 'employees'])
                                    ->withCount('employees')
                                    ->orderBy('name')
                                    ->get();

            // Get admin users who can give final approval
            $admins = User::with('employee.department')
                         ->whereIn('role', ['admin', 'hr_manager', 'hr'])
                         ->get();

            // Calculate statistics
            $stats = [
                'departments_with_managers' => Department::whereNotNull('manager_id')->count(),
                'total_managers' => User::where('role', 'manager')->count(),
                'total_admins' => $admins->count(),
                'total_employees' => Employee::count(),
            ];

            return view('leave-requests.approvers', compact('departments', 'admins', 'stats'));
        } catch (\Exception $e) {
            Log::error('Error loading approvers page', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('leave-requests.index')
                           ->with('error', 'Failed to load approvers information.');
        }
    }

    // Approval workflow methods
    public function approveByManager(Request $request, LeaveRequest $leaveRequest)
    {
        try {
            $currentEmployee = auth()->user()->employee;

            if (!$currentEmployee) {
                throw new UnauthorizedActionException('Employee record not found.');
            }

            // Check authorization using policy
            if (!auth()->user()->can('approveAsManager', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to approve this leave request.');
            }

            $request->validate([
                'manager_comments' => 'nullable|string|max:1000'
            ]);

            $leaveRequest->approveByManager($currentEmployee->id, $request->manager_comments);

            return redirect()->back()->with('success', 'Leave request approved by manager. Waiting for admin approval.');
        } catch (UnauthorizedActionException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error approving leave as manager', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to approve leave request.');
        }
    }

    public function approveByAdmin(Request $request, LeaveRequest $leaveRequest)
    {
        try {
            $currentEmployee = auth()->user()->employee;

            if (!$currentEmployee) {
                throw new UnauthorizedActionException('Employee record not found.');
            }

            // Check authorization using policy
            if (!auth()->user()->can('approve', $leaveRequest)) {
                throw new UnauthorizedActionException('Only system administrator can give final approval.');
            }

            if (!$leaveRequest->canBeApprovedByAdmin($currentEmployee->id)) {
                throw new LeaveRequestException('This leave request is not ready for admin approval.');
            }

            $request->validate([
                'admin_comments' => 'nullable|string|max:1000'
            ]);

            DB::beginTransaction();

            try {
                // Approve using LeaveService (moves pending to used days)
                $this->leaveService->approveLeave($leaveRequest);

                // Update with admin comments
                $leaveRequest->update([
                    'admin_approved_by' => $currentEmployee->id,
                    'admin_approved_at' => now(),
                    'admin_comments' => $request->admin_comments,
                ]);

                DB::commit();

                return redirect()->back()->with('success', 'Leave request fully approved!');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException | LeaveRequestException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error approving leave as admin', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to approve leave request.');
        }
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        try {
            $currentEmployee = auth()->user()->employee;

            if (!$currentEmployee) {
                throw new UnauthorizedActionException('Employee record not found.');
            }

            // Check authorization using policy
            if (!auth()->user()->can('reject', $leaveRequest)) {
                throw new UnauthorizedActionException('You are not authorized to reject this leave request.');
            }

            $request->validate([
                'rejection_reason' => 'required|string|max:1000'
            ]);

            DB::beginTransaction();

            try {
                // Reject using LeaveService (releases pending days)
                $this->leaveService->rejectLeave($leaveRequest);

                // Update with rejection details
                $leaveRequest->update([
                    'rejection_reason' => $request->rejection_reason,
                ]);

                DB::commit();

                return redirect()->back()->with('success', 'Leave request rejected.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error rejecting leave request', [
                'error' => $e->getMessage(),
                'leave_request_id' => $leaveRequest->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to reject leave request.');
        }
    }
}
