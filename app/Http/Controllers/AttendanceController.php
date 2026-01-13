<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);

        $date = $request->get('date', now()->format('Y-m-d'));
        $departments = Department::all();
        
        $query = Attendance::with(['employee.department'])
                          ->whereDate('attendance_date', $date);
                          
        if ($request->filled('department')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department);
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }
        
        $attendanceRecords = $query->paginate(15);
        
        // Calculate today's stats
        $todayStats = [
            'present' => Attendance::whereDate('attendance_date', $date)->where('status', 'present')->count(),
            'absent' => Attendance::whereDate('attendance_date', $date)->where('status', 'absent')->count(),
            'late' => Attendance::whereDate('attendance_date', $date)->where('status', 'late')->count(),
            'on_leave' => Attendance::whereDate('attendance_date', $date)->where('status', 'on_leave')->count(),
        ];
        
        return view('attendance.index', compact('attendanceRecords', 'departments', 'todayStats'));
    }

    public function create()
    {
        $this->authorize('create', Attendance::class);

        $employees = Employee::active()->get();
        
        return view('attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Attendance::class);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i|after:break_start_time',
            'status' => 'required|in:present,absent,late,half_day,on_leave,holiday',
            'notes' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
        ]);

        // Calculate total hours
        if ($validated['check_in_time'] && $validated['check_out_time']) {
            $checkIn = Carbon::createFromFormat('H:i', $validated['check_in_time']);
            $checkOut = Carbon::createFromFormat('H:i', $validated['check_out_time']);
            $totalMinutes = $checkOut->diffInMinutes($checkIn);

            // Subtract break time if provided
            if ($validated['break_start_time'] && $validated['break_end_time']) {
                $breakStart = Carbon::createFromFormat('H:i', $validated['break_start_time']);
                $breakEnd = Carbon::createFromFormat('H:i', $validated['break_end_time']);
                $breakMinutes = $breakEnd->diffInMinutes($breakStart);
                $totalMinutes -= $breakMinutes;
            }

            $validated['total_hours'] = round($totalMinutes / 60, 2);

            // Calculate overtime (assuming 8 hours standard)
            $validated['overtime_hours'] = max(0, $validated['total_hours'] - 8);
        }

        Attendance::create($validated);

        return redirect()->route('attendance.index')
                        ->with('success', 'Attendance record created successfully.');
    }

    public function show(Attendance $attendance)
    {
        $this->authorize('view', $attendance);

        $attendance->load('employee');
        
        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $this->authorize('update', $attendance);

        $employees = Employee::active()->get();
        
        return view('attendance.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->authorize('update', $attendance);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i|after:break_start_time',
            'status' => 'required|in:present,absent,late,half_day,on_leave,holiday',
            'notes' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
        ]);

        // Calculate total hours
        if ($validated['check_in_time'] && $validated['check_out_time']) {
            $checkIn = Carbon::createFromFormat('H:i', $validated['check_in_time']);
            $checkOut = Carbon::createFromFormat('H:i', $validated['check_out_time']);
            $totalMinutes = $checkOut->diffInMinutes($checkIn);

            // Subtract break time if provided
            if ($validated['break_start_time'] && $validated['break_end_time']) {
                $breakStart = Carbon::createFromFormat('H:i', $validated['break_start_time']);
                $breakEnd = Carbon::createFromFormat('H:i', $validated['break_end_time']);
                $breakMinutes = $breakEnd->diffInMinutes($breakStart);
                $totalMinutes -= $breakMinutes;
            }

            $validated['total_hours'] = round($totalMinutes / 60, 2);

            // Calculate overtime (assuming 8 hours standard)
            $validated['overtime_hours'] = max(0, $validated['total_hours'] - 8);
        }

        $attendance->update($validated);

        return redirect()->route('attendance.show', $attendance)
                        ->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $this->authorize('delete', $attendance);

        $attendance->delete();

        return redirect()->route('attendance.index')
                        ->with('success', 'Attendance record deleted successfully.');
    }

    public function checkIn(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $today = today();
        $existing = Attendance::where('employee_id', $user->employee->id)
                             ->where('attendance_date', $today)
                             ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Already checked in today.');
        }

        Attendance::create([
            'employee_id' => $user->employee->id,
            'attendance_date' => $today,
            'check_in_time' => now()->format('H:i:s'),
            'status' => now()->format('H:i:s') > '09:00:00' ? 'late' : 'present',
            'location' => $request->location ?? 'Office',
            'entry_method' => 'manual',
        ]);

        return redirect()->back()->with('success', 'Checked in successfully.');
    }

    public function checkOut(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $today = today();
        $attendance = Attendance::where('employee_id', $user->employee->id)
                                ->where('attendance_date', $today)
                                ->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'No check-in record found for today.');
        }

        if ($attendance->check_out_time) {
            return redirect()->back()->with('error', 'Already checked out today.');
        }

        $checkInTime = Carbon::createFromFormat('H:i:s', $attendance->check_in_time);
        $checkOutTime = now();
        $totalMinutes = $checkOutTime->diffInMinutes($checkInTime);
        $totalHours = round($totalMinutes / 60, 2);

        $attendance->update([
            'check_out_time' => $checkOutTime->format('H:i:s'),
            'total_hours' => $totalHours,
            'overtime_hours' => max(0, $totalHours - 8),
        ]);

        return redirect()->back()->with('success', 'Checked out successfully.');
    }


    public function export(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);

        $query = Attendance::with(['employee.department']);

        // Apply same filters as reports
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('attendance_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('attendance_date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->get();

        // Generate CSV content
        $csvData = [];
        $csvData[] = [
            'Employee Code',
            'Employee Name',
            'Department',
            'Date',
            'Check In Time',
            'Check Out Time',
            'Break Start',
            'Break End',
            'Total Hours',
            'Overtime Hours',
            'Status',
            'Location',
            'Notes'
        ];

        foreach ($attendances as $attendance) {
            $csvData[] = [
                $attendance->employee->employee_code ?? '',
                $attendance->employee->first_name . ' ' . $attendance->employee->last_name,
                $attendance->employee->department->name ?? 'No Department',
                $attendance->attendance_date,
                $attendance->check_in_time ?? '',
                $attendance->check_out_time ?? '',
                $attendance->break_start_time ?? '',
                $attendance->break_end_time ?? '',
                $attendance->total_hours ?? '',
                $attendance->overtime_hours ?? '',
                ucfirst($attendance->status),
                $attendance->location ?? '',
                $attendance->notes ?? ''
            ];
        }

        // Create CSV response
        $filename = 'attendance_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $response = new Response();
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        // Generate CSV content
        $handle = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row, ',', '"', '\\');
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        $response->setContent($csvContent);

        return $response;
    }

    public function dashboard(Request $request)
    {
        $this->authorize('manage', Attendance::class);

        try {
            // Calculate date range for current month
            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();

            // Total active employees
            $totalEmployees = Employee::where('status', 'active')->count();

            // Calculate average attendance rate for current month
            $totalWorkingDays = Attendance::whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->distinct('attendance_date')
                ->count('attendance_date');

            $totalPresentDays = Attendance::whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->whereIn('status', ['present', 'late'])
                ->count();

            $averageAttendanceRate = $totalWorkingDays > 0 && $totalEmployees > 0
                ? round(($totalPresentDays / ($totalWorkingDays * $totalEmployees)) * 100, 1)
                : 0;

            // Total late arrivals this month
            $totalLateCount = Attendance::whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->where('status', 'late')
                ->count();

            // Average daily work hours this month
            $averageWorkHours = Attendance::whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->whereNotNull('total_hours')
                ->avg('total_hours');
            $averageWorkHours = $averageWorkHours ? round($averageWorkHours, 1) : 0;

            $stats = [
                'total_employees' => $totalEmployees,
                'average_attendance_rate' => $averageAttendanceRate,
                'total_late_count' => $totalLateCount,
                'average_work_hours' => $averageWorkHours,
            ];

            // Late arrivals data (top 5 employees with most late arrivals this month)
            $lateArrivalsData = Attendance::with('employee')
                ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
                ->where('status', 'late')
                ->select('employee_id', \DB::raw('COUNT(*) as late_count'))
                ->groupBy('employee_id')
                ->orderByDesc('late_count')
                ->limit(5)
                ->get()
                ->map(function ($record) {
                    return [
                        'name' => $record->employee->first_name . ' ' . $record->employee->last_name,
                        'late_count' => $record->late_count
                    ];
                })
                ->toArray();

            // Monthly work hours (last 6 months)
            $monthlyWorkHours = [];
            for ($i = 5; $i >= 0; $i--) {
                $monthStart = now()->subMonths($i)->startOfMonth();
                $monthEnd = now()->subMonths($i)->endOfMonth();

                $totalHours = Attendance::whereBetween('attendance_date', [$monthStart, $monthEnd])
                    ->whereNotNull('total_hours')
                    ->sum('total_hours');

                $monthlyWorkHours[] = [
                    'month' => $monthStart->format('M Y'),
                    'total_hours' => round($totalHours, 0)
                ];
            }

            return view('attendance.dashboard', compact('stats', 'lateArrivalsData', 'monthlyWorkHours'));
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    }
}