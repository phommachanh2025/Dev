<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Department;
use App\Services\PayrollService;
use App\Exceptions\Custom\PayrollException;
use App\Exceptions\Custom\UnauthorizedActionException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        try {
            $month = $request->get('month', date('n'));
            $year = $request->get('year', date('Y'));

            $query = Payroll::with(['employee.department']);

            // Filter by month/year
            $query->whereMonth('pay_period_start', $month)
                ->whereYear('pay_period_start', $year);

            if ($request->filled('department')) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->where('department_id', $request->department);
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $payrollRecords = $query->orderBy('pay_period_start', 'desc')->paginate(15);
            $departments = Department::all();

            // Calculate summary
            $summary = [
                'total_gross' => Payroll::whereMonth('pay_period_start', $month)
                    ->whereYear('pay_period_start', $year)
                    ->sum('gross_salary'),
                'total_deductions' => Payroll::whereMonth('pay_period_start', $month)
                    ->whereYear('pay_period_start', $year)
                    ->sum('total_deductions'),
                'total_net' => Payroll::whereMonth('pay_period_start', $month)
                    ->whereYear('pay_period_start', $year)
                    ->sum('net_salary'),
                'employees_count' => Payroll::whereMonth('pay_period_start', $month)
                    ->whereYear('pay_period_start', $year)
                    ->distinct('employee_id')
                    ->count(),
            ];

            return view('payroll.index', compact('payrollRecords', 'departments', 'summary', 'month', 'year'));
        } catch (\Exception $e) {
            Log::error('Error fetching payroll records', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to load payroll records.');
        }
    }

    public function create()
    {
        try {
            // Authorization check
            if (!auth()->user()->can('create', Payroll::class)) {
                throw new UnauthorizedActionException('You are not authorized to create payroll records.');
            }

            $employees = Employee::active()->get();

            return view('payroll.create', compact('employees'));
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error loading payroll creation form', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('payroll.index')
                ->with('error', 'Failed to load form.');
        }
    }

    public function store(Request $request)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('create', Payroll::class)) {
                throw new UnauthorizedActionException('You are not authorized to create payroll records.');
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'pay_period_start' => 'required|date',
                'pay_period_end' => 'required|date|after:pay_period_start',
                'basic_salary' => 'nullable|numeric|min:0',
                'overtime_amount' => 'nullable|numeric|min:0',
                'bonus_amount' => 'nullable|numeric|min:0',
                'allowances' => 'nullable|numeric|min:0',
                'tax_deduction' => 'nullable|numeric|min:0',
                'social_security_deduction' => 'nullable|numeric|min:0',
                'other_deductions' => 'nullable|numeric|min:0',
                'payment_method' => 'required|in:bank_transfer,cash,check',
                'notes' => 'nullable|string|max:1000',
            ]);

            DB::beginTransaction();

            try {
                $employee = Employee::findOrFail($validated['employee_id']);
                $periodStart = Carbon::parse($validated['pay_period_start']);
                $periodEnd = Carbon::parse($validated['pay_period_end']);

                // If basic_salary is not provided, use automated calculation
                if (!isset($validated['basic_salary'])) {
                    $payroll = $this->payrollService->generatePayroll($employee, $periodStart, $periodEnd);

                    // Update with custom values if provided
                    if ($validated['overtime_amount'] ?? false) {
                        $payroll->overtime_amount = $validated['overtime_amount'];
                    }
                    if ($validated['bonus_amount'] ?? false) {
                        $payroll->bonus_amount = $validated['bonus_amount'];
                    }
                    if ($validated['allowances'] ?? false) {
                        $payroll->allowances = $validated['allowances'];
                    }

                    // Recalculate if custom values were added
                    if ($validated['overtime_amount'] || $validated['bonus_amount'] || $validated['allowances']) {
                        $payroll->gross_salary = $payroll->basic_salary +
                            ($payroll->overtime_amount ?? 0) +
                            ($payroll->bonus_amount ?? 0) +
                            ($payroll->allowances ?? 0);

                        $payroll->net_salary = $payroll->gross_salary - $payroll->total_deductions;
                    }

                    $payroll->payment_method = $validated['payment_method'];
                    $payroll->notes = $validated['notes'] ?? null;
                    $payroll->processed_by = auth()->id();
                    $payroll->save();
                } else {
                    // Manual entry - calculate totals
                    $grossSalary = $validated['basic_salary'] +
                        ($validated['overtime_amount'] ?? 0) +
                        ($validated['bonus_amount'] ?? 0) +
                        ($validated['allowances'] ?? 0);

                    $totalDeductions = ($validated['tax_deduction'] ?? 0) +
                        ($validated['social_security_deduction'] ?? 0) +
                        ($validated['other_deductions'] ?? 0);

                    $netSalary = $grossSalary - $totalDeductions;

                    $validated['gross_salary'] = $grossSalary;
                    $validated['total_deductions'] = $totalDeductions;
                    $validated['net_salary'] = $netSalary;
                    $validated['processed_by'] = auth()->id();

                    $payroll = Payroll::create($validated);
                }

                DB::commit();

                return redirect()->route('payroll.index')
                    ->with('success', 'Payroll record created successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (PayrollException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating payroll record', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'data' => $request->all(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to create payroll record.')
                ->withInput();
        }
    }

    public function show(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('view', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to view this payroll record.');
            }

            $payroll->load(['employee', 'processedBy', 'approvedBy']);

            return view('payroll.show', compact('payroll'));
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error viewing payroll record', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('payroll.index')
                ->with('error', 'Failed to load payroll details.');
        }
    }

    public function edit(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('update', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to edit this payroll record.');
            }

            if ($payroll->status === 'paid') {
                return redirect()->route('payroll.show', $payroll)
                    ->with('error', 'Cannot edit paid payroll.');
            }

            $employees = Employee::active()->get();

            return view('payroll.edit', compact('payroll', 'employees'));
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error loading payroll edit form', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('payroll.index')
                ->with('error', 'Failed to load edit form.');
        }
    }

    public function update(Request $request, Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('update', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to update this payroll record.');
            }

            if ($payroll->status === 'paid') {
                return redirect()->route('payroll.show', $payroll)
                    ->with('error', 'Cannot update paid payroll.');
            }

            $validated = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'pay_period_start' => 'required|date',
                'pay_period_end' => 'required|date|after:pay_period_start',
                'basic_salary' => 'required|numeric|min:0',
                'overtime_amount' => 'nullable|numeric|min:0',
                'bonus_amount' => 'nullable|numeric|min:0',
                'allowances' => 'nullable|numeric|min:0',
                'tax_deduction' => 'nullable|numeric|min:0',
                'social_security_deduction' => 'nullable|numeric|min:0',
                'other_deductions' => 'nullable|numeric|min:0',
                'payment_method' => 'required|in:bank_transfer,cash,check',
                'notes' => 'nullable|string|max:1000',
            ]);

            DB::beginTransaction();

            try {
                // Calculate totals
                $grossSalary = $validated['basic_salary'] +
                    ($validated['overtime_amount'] ?? 0) +
                    ($validated['bonus_amount'] ?? 0) +
                    ($validated['allowances'] ?? 0);

                $totalDeductions = ($validated['tax_deduction'] ?? 0) +
                    ($validated['social_security_deduction'] ?? 0) +
                    ($validated['other_deductions'] ?? 0);

                $netSalary = $grossSalary - $totalDeductions;

                $validated['gross_salary'] = $grossSalary;
                $validated['total_deductions'] = $totalDeductions;
                $validated['net_salary'] = $netSalary;

                $payroll->update($validated);

                DB::commit();

                return redirect()->route('payroll.show', $payroll)
                    ->with('success', 'Payroll record updated successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error updating payroll record', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update payroll record.')
                ->withInput();
        }
    }

    public function approve(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('approve', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to approve payroll.');
            }

            DB::beginTransaction();

            try {
                $this->payrollService->approvePayroll($payroll);

                DB::commit();

                return redirect()->back()->with('success', 'Payroll approved successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (PayrollException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error approving payroll', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to approve payroll.');
        }
    }

    public function markAsPaid(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('markAsPaid', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to mark payroll as paid.');
            }

            if ($payroll->status !== 'approved') {
                throw new PayrollException('Payroll must be approved before marking as paid.');
            }

            DB::beginTransaction();

            try {
                $this->payrollService->markAsPaid($payroll);

                DB::commit();

                return redirect()->back()->with('success', 'Payroll marked as paid successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException | PayrollException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error marking payroll as paid', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to mark payroll as paid.');
        }
    }

    public function destroy(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('delete', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to delete this payroll record.');
            }

            if ($payroll->status === 'paid') {
                return redirect()->route('payroll.index')
                    ->with('error', 'Cannot delete paid payroll.');
            }

            DB::beginTransaction();

            try {
                $payroll->delete();

                DB::commit();

                return redirect()->route('payroll.index')
                    ->with('success', 'Payroll record deleted successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error deleting payroll record', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('payroll.index')
                ->with('error', 'Failed to delete payroll record.');
        }
    }

    public function generateMonthly(Request $request)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('create', Payroll::class)) {
                throw new UnauthorizedActionException('You are not authorized to generate payroll.');
            }

            $validated = $request->validate([
                'month' => 'required|date_format:Y-m',
            ]);

            DB::beginTransaction();

            try {
                $date = Carbon::createFromFormat('Y-m', $validated['month']);
                $startDate = $date->copy()->startOfMonth();
                $endDate = $date->copy()->endOfMonth();

                // Use PayrollService bulk generation
                $result = $this->payrollService->bulkGeneratePayroll($startDate, $endDate);

                DB::commit();

                $generated = count($result['success']);
                $failed = count($result['failed']);

                if ($failed > 0) {
                    $failureMessages = array_map(function ($failure) {
                        return "{$failure['employee']}: {$failure['error']}";
                    }, $result['failed']);

                    Log::warning('Payroll generation had failures', [
                        'failures' => $failureMessages,
                        'user_id' => auth()->id(),
                    ]);
                }

                $message = "Generated {$generated} payroll records for {$validated['month']}.";
                if ($failed > 0) {
                    $message .= " {$failed} failed.";
                }

                return redirect()->route('payroll.index')
                    ->with('success', $message);
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error generating monthly payroll', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'month' => $request->month,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate monthly payroll.');
        }
    }

    public function export(Request $request)
    {
        try {
            $query = Payroll::with(['employee.department']);

            // Apply same filters as reports
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            if ($request->filled('department_id')) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->where('department_id', $request->department_id);
                });
            }

            if ($request->filled('pay_period_start')) {
                $query->whereDate('pay_period_start', '>=', $request->pay_period_start);
            }

            if ($request->filled('pay_period_end')) {
                $query->whereDate('pay_period_end', '<=', $request->pay_period_end);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            $payrolls = $query->orderBy('pay_period_start', 'desc')->get();

            // Generate CSV content
            $csvData = [];
            $csvData[] = [
                'Employee Code',
                'Employee Name',
                'Job Title',
                'Department',
                'Period Start',
                'Period End',
                'Basic Salary (LAK)',
                'Overtime Amount (LAK)',
                'Bonus Amount (LAK)',
                'Allowances (LAK)',
                'Gross Salary (LAK)',
                'Tax Deduction (LAK)',
                'Social Security (LAK)',
                'Other Deductions (LAK)',
                'Total Deductions (LAK)',
                'Net Salary (LAK)',
                'Payment Method',
                'Payment Date',
                'Status',
                'Processed By',
                'Notes'
            ];

            foreach ($payrolls as $payroll) {
                $csvData[] = [
                    $payroll->employee->employee_code ?? '',
                    $payroll->employee->first_name . ' ' . $payroll->employee->last_name,
                    $payroll->employee->job_title ?? '',
                    $payroll->employee->department->name ?? 'No Department',
                    $payroll->pay_period_start,
                    $payroll->pay_period_end,
                    $payroll->basic_salary,
                    $payroll->overtime_amount,
                    $payroll->bonus_amount,
                    $payroll->allowances,
                    $payroll->gross_salary,
                    $payroll->tax_deduction,
                    $payroll->social_security_deduction,
                    $payroll->other_deductions,
                    $payroll->total_deductions,
                    $payroll->net_salary,
                    ucfirst(str_replace('_', ' ', $payroll->payment_method)),
                    $payroll->payment_date ?? '',
                    ucfirst($payroll->status),
                    $payroll->processedBy->name ?? '',
                    $payroll->notes ?? ''
                ];
            }

            // Create CSV response
            $filename = 'payroll_export_' . date('Y-m-d_H-i-s') . '.csv';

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
        } catch (\Exception $e) {
            Log::error('Error exporting payroll records', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to export payroll records.');
        }
    }

    public function downloadPayslip(Payroll $payroll)
    {
        try {
            // Authorization check
            if (!auth()->user()->can('view', $payroll)) {
                throw new UnauthorizedActionException('You are not authorized to download this payslip.');
            }

            // Load relationships
            $payroll->load(['employee.department', 'processedBy', 'approvedBy']);

            // Generate PDF using DomPDF
            $pdf = Pdf::loadView('payroll.payslip-pdf', compact('payroll'));

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            // Generate filename
            $filename = 'payslip_' . $payroll->employee->employee_code . '_' . Carbon::parse($payroll->pay_period_start)->format('Y-m') . '.pdf';

            // Return PDF for download
            return $pdf->download($filename);
        } catch (UnauthorizedActionException $e) {
            return redirect()->route('payroll.index')
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Error downloading payslip', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->back()->with('error', 'Failed to download payslip.');
        }
    }

    public function generatePayslips(Request $request)
    {
        try {
            $month = $request->get('month', date('n'));
            $year = $request->get('year', date('Y'));

            // Get all payroll records for the specified period
            $payrollRecords = Payroll::with(['employee.department', 'processedBy', 'approvedBy'])
                ->whereMonth('pay_period_start', $month)
                ->whereYear('pay_period_start', $year)
                ->get();

            if ($payrollRecords->isEmpty()) {
                return redirect()->back()->with('error', 'No payroll records found for the selected period.');
            }

            // Generate combined payslips PDF
            $pdf = Pdf::loadView('payroll.bulk-payslips-pdf', compact('payrollRecords', 'month', 'year'));

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            // Generate filename
            $filename = 'payslips_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';

            // Return PDF for download
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error generating payslips', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'month' => $month,
                'year' => $year,
            ]);

            return redirect()->back()->with('error', 'Failed to generate payslips.');
        }
    }

    public function summary(Request $request)
    {
        try {
            $startDate = Carbon::parse($request->get('start_date', now()->startOfMonth()));
            $endDate = Carbon::parse($request->get('end_date', now()->endOfMonth()));

            $summary = $this->payrollService->getPayrollSummary($startDate, $endDate);

            return view('payroll.summary', compact('summary', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            Log::error('Error generating payroll summary', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('payroll.index')
                ->with('error', 'Failed to generate payroll summary.');
        }
    }
}
