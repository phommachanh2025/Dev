<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;

class ReportController extends Controller
{
    public function employees(Request $request)
    {
        $query = Employee::with(['department', 'user']);

        // Apply filters
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        if ($request->filled('job_title')) {
            $query->where('job_title', 'like', '%' . $request->job_title . '%');
        }

        $employees = $query->orderBy('hire_date', 'desc')->paginate(15);
        $departments = Department::all();

        // Employee Statistics
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'inactive_employees' => Employee::where('status', 'inactive')->count(),
            'terminated_employees' => Employee::where('status', 'terminated')->count(),
            'new_hires_this_month' => Employee::whereMonth('hire_date', now()->month)
                ->whereYear('hire_date', now()->year)
                ->count(),
            'average_tenure_months' => $this->calculateAverageTenure(),
            'total_salary_expense' => Employee::where('status', 'active')->sum('salary_amount'),
        ];

        // Department Distribution
        $departmentStats = Employee::selectRaw('departments.name as department, COUNT(*) as count')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->where('employees.status', 'active')
            ->groupBy('departments.name')
            ->get();

        // Job Title Distribution
        $jobTitleStats = Employee::selectRaw('job_title, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('job_title')
            ->orderBy('count', 'desc')
            ->get();

        // Employment Type Distribution
        $employmentTypeStats = Employee::selectRaw('employment_type, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('employment_type')
            ->get();

        // Age Distribution - SQLite compatible
        $ageStats = Employee::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? '
                CASE 
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 < 25 THEN "Under 25"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 25 AND 34 THEN "25-34"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 35 AND 44 THEN "35-44"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 45 AND 54 THEN "45-54"
                    ELSE "55+"
                END as age_group,
                COUNT(*) as count
                '
                : '
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 25 THEN "Under 25"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 25 AND 34 THEN "25-34"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 35 AND 44 THEN "35-44"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 45 AND 54 THEN "45-54"
                    ELSE "55+"
                END as age_group,
                COUNT(*) as count
                '
        )
            ->where('status', 'active')
            ->whereNotNull('date_of_birth')
            ->groupBy('age_group')
            ->get();

        // Hiring Trend (last 12 months) - SQLite compatible
        $hiringTrend = Employee::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? 'strftime("%Y", hire_date) as year, strftime("%m", hire_date) as month, COUNT(*) as count'
                : 'YEAR(hire_date) as year, MONTH(hire_date) as month, COUNT(*) as count'
        )
            ->where('hire_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Salary Analysis
        $salaryStats = [
            'min_salary' => Employee::where('status', 'active')->min('salary_amount'),
            'max_salary' => Employee::where('status', 'active')->max('salary_amount'),
            'avg_salary' => Employee::where('status', 'active')->avg('salary_amount'),
            'median_salary' => $this->calculateMedianSalary(),
        ];

        // Gender Distribution
        $genderStats = Employee::selectRaw('gender, COUNT(*) as count')
            ->where('status', 'active')
            ->whereNotNull('gender')
            ->groupBy('gender')
            ->get();

        return view('reports.employees', compact(
            'employees',
            'departments',
            'stats',
            'departmentStats',
            'jobTitleStats',
            'employmentTypeStats',
            'ageStats',
            'hiringTrend',
            'salaryStats',
            'genderStats'
        ));
    }

    public function attendance(Request $request)
    {
        $query = Attendance::with(['employee.department']);

        // Apply filters
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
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

        $attendances = $query->orderBy('attendance_date', 'desc')->paginate(15);
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();

        // Attendance Statistics
        $stats = [
            'total_records' => Attendance::count(),
            'present_today' => Attendance::whereDate('attendance_date', today())->where('status', 'present')->count(),
            'late_today' => Attendance::whereDate('attendance_date', today())->where('status', 'late')->count(),
            'absent_today' => Attendance::whereDate('attendance_date', today())->where('status', 'absent')->count(),
            'average_work_hours' => Attendance::whereNotNull('total_hours')->avg('total_hours') ?? 0,
            'total_overtime_hours' => Attendance::sum('overtime_hours'),
        ];

        // Department-wise attendance
        $departmentStats = Attendance::selectRaw('
                departments.name as department,
                COUNT(*) as total_attendance,
                SUM(CASE WHEN attendance.status = "present" THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN attendance.status = "late" THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN attendance.status = "absent" THEN 1 ELSE 0 END) as absent_count
            ')
            ->join('employees', 'attendance.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->groupBy('departments.name')
            ->get();

        // Monthly attendance trend (last 6 months)
        $monthlyTrend = Attendance::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? 'strftime("%Y-%m", attendance_date) as month, COUNT(*) as total, 
                   SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                   SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late,
                   SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent'
                : 'DATE_FORMAT(attendance_date, "%Y-%m") as month, COUNT(*) as total,
                   SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                   SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late,
                   SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent'
        )
            ->where('attendance_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top employees by attendance
        $topEmployees = Employee::selectRaw('
                employees.*,
                COUNT(attendance.id) as total_attendance,
                SUM(CASE WHEN attendance.status = "present" THEN 1 ELSE 0 END) as present_days,
                ROUND(
                    (SUM(CASE WHEN attendance.status = "present" THEN 1 ELSE 0 END) * 100.0 / COUNT(attendance.id)), 2
                ) as attendance_rate
            ')
            ->leftJoin('attendance', 'employees.id', '=', 'attendance.employee_id')
            ->where('employees.status', 'active')
            ->groupBy('employees.id')
            ->havingRaw('COUNT(attendance.id) > 0')
            ->orderBy('attendance_rate', 'desc')
            ->limit(10)
            ->get();

        return view('reports.attendance', compact(
            'attendances',
            'employees',
            'departments',
            'stats',
            'departmentStats',
            'monthlyTrend',
            'topEmployees'
        ));
    }

    public function payroll(Request $request)
    {
        $query = Payroll::with(['employee.department']);

        // Apply filters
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

        $payrolls = $query->orderBy('pay_period_start', 'desc')->paginate(15);
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();

        // Payroll Statistics
        $stats = [
            'total_records' => Payroll::count(),
            'total_gross_salary' => Payroll::sum('gross_salary'),
            'total_net_salary' => Payroll::sum('net_salary'),
            'total_deductions' => Payroll::sum('total_deductions'),
            'total_overtime' => Payroll::sum('overtime_amount'),
            'total_bonus' => Payroll::sum('bonus_amount'),
            'paid_count' => Payroll::where('status', 'paid')->count(),
            'pending_count' => Payroll::where('status', 'draft')->count(),
            'approved_count' => Payroll::where('status', 'approved')->count(),
            'average_salary' => Payroll::avg('net_salary'),
        ];

        // Department-wise payroll
        $departmentStats = Payroll::selectRaw('
                departments.name as department,
                COUNT(*) as total_payrolls,
                SUM(gross_salary) as total_gross,
                SUM(net_salary) as total_net,
                AVG(net_salary) as avg_net
            ')
            ->join('employees', 'payroll.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->groupBy('departments.name')
            ->get();

        // Monthly payroll trend (last 6 months)
        $monthlyTrend = Payroll::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? 'strftime("%Y-%m", pay_period_start) as month, 
                   COUNT(*) as total_payrolls,
                   SUM(gross_salary) as gross_total,
                   SUM(net_salary) as net_total'
                : 'DATE_FORMAT(pay_period_start, "%Y-%m") as month,
                   COUNT(*) as total_payrolls,
                   SUM(gross_salary) as gross_total,
                   SUM(net_salary) as net_total'
        )
            ->where('pay_period_start', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top earners
        $topEarners = Payroll::selectRaw('
                employees.first_name,
                employees.last_name,
                employees.job_title,
                employees.employee_code,
                departments.name as department,
                MAX(net_salary) as highest_salary,
                AVG(net_salary) as avg_salary
            ')
            ->join('employees', 'payroll.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->groupBy('employees.id', 'employees.first_name', 'employees.last_name', 'employees.job_title', 'employees.employee_code', 'departments.name')
            ->orderBy('highest_salary', 'desc')
            ->limit(10)
            ->get();

        // Payment method distribution
        $paymentMethodStats = Payroll::selectRaw('payment_method, COUNT(*) as count')
            ->where('status', 'paid')
            ->groupBy('payment_method')
            ->get();

        return view('reports.payroll', compact(
            'payrolls',
            'employees',
            'departments',
            'stats',
            'departmentStats',
            'monthlyTrend',
            'topEarners',
            'paymentMethodStats'
        ));
    }

    public function leaves(Request $request)
    {
        $query = LeaveRequest::with(['employee.department', 'leaveType']);

        // Apply filters
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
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
            $query->where('status', $request->status);
        }

        $leaves = $query->orderBy('start_date', 'desc')->paginate(15);
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();
        $leaveTypes = \App\Models\LeaveType::all();

        // Leave Statistics
        $stats = [
            'total_requests' => LeaveRequest::count(),
            'pending_requests' => LeaveRequest::where('status', 'pending')->count(),
            'approved_requests' => LeaveRequest::where('status', 'approved')->count(),
            'rejected_requests' => LeaveRequest::where('status', 'rejected')->count(),
            'total_days_taken' => LeaveRequest::where('status', 'approved')->sum('days_requested'),
            'current_month_requests' => LeaveRequest::whereMonth('start_date', now()->month)
                ->whereYear('start_date', now()->year)
                ->count(),
        ];

        // Department-wise leave analysis
        $departmentStats = LeaveRequest::selectRaw('
                departments.name as department,
                COUNT(*) as total_requests,
                SUM(CASE WHEN leave_requests.status = "approved" THEN 1 ELSE 0 END) as approved_count,
                SUM(CASE WHEN leave_requests.status = "pending" THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN leave_requests.status = "rejected" THEN 1 ELSE 0 END) as rejected_count,
                SUM(CASE WHEN leave_requests.status = "approved" THEN days_requested ELSE 0 END) as total_days
            ')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->groupBy('departments.name')
            ->get();

        // Leave type distribution
        $leaveTypeStats = LeaveRequest::selectRaw('
                leave_types.name as leave_type,
                COUNT(*) as total_requests,
                SUM(CASE WHEN leave_requests.status = "approved" THEN 1 ELSE 0 END) as approved_count,
                SUM(CASE WHEN leave_requests.status = "approved" THEN days_requested ELSE 0 END) as total_days,
                AVG(days_requested) as avg_days
            ')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->groupBy('leave_types.name')
            ->orderBy('total_requests', 'desc')
            ->get();

        // Monthly leave trend (last 6 months)
        $monthlyTrend = LeaveRequest::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? 'strftime("%Y-%m", start_date) as month, 
                   COUNT(*) as total_requests,
                   SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                   SUM(CASE WHEN status = "approved" THEN days_requested ELSE 0 END) as total_days'
                : 'DATE_FORMAT(start_date, "%Y-%m") as month,
                   COUNT(*) as total_requests,
                   SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                   SUM(CASE WHEN status = "approved" THEN days_requested ELSE 0 END) as total_days'
        )
            ->where('start_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top leave takers (by approved days)
        $topLeaveTakers = Employee::selectRaw('
                employees.*,
                COUNT(leave_requests.id) as total_requests,
                SUM(CASE WHEN leave_requests.status = "approved" THEN days_requested ELSE 0 END) as total_days_taken,
                departments.name as department_name
            ')
            ->leftJoin('leave_requests', 'employees.id', '=', 'leave_requests.employee_id')
            ->leftJoin('departments', 'employees.department_id', '=', 'departments.id')
            ->where('employees.status', 'active')
            ->groupBy('employees.id')
            ->havingRaw('total_days_taken > 0')
            ->orderBy('total_days_taken', 'desc')
            ->limit(10)
            ->get();

        return view('reports.leaves', compact(
            'leaves',
            'employees',
            'departments',
            'leaveTypes',
            'stats',
            'departmentStats',
            'leaveTypeStats',
            'monthlyTrend',
            'topLeaveTakers'
        ));
    }

    public function departments(Request $request)
    {
        // Will implement department reports
        return view('reports.departments');
    }

    public function exportLeaves(Request $request)
    {
        $query = LeaveRequest::with(['employee.department', 'leaveType']);

        // Apply filters
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->filled('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('end_date', '<=', $request->date_to);
        }
        if ($request->filled('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $leaves = $query->orderBy('start_date', 'desc')->get();

        $filename = 'leave_reports_' . now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($leaves) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'Employee Code',
                'Employee Name',
                'Department',
                'Leave Type',
                'Start Date',
                'End Date',
                'Days Requested',
                'Reason',
                'Status',
                'Applied Date',
                'Approved By',
                'Comments'
            ]);

            // CSV data
            foreach ($leaves as $leave) {
                fputcsv($file, [
                    $leave->employee->employee_code ?? '',
                    ($leave->employee->first_name ?? '') . ' ' . ($leave->employee->last_name ?? ''),
                    $leave->employee->department->name ?? 'No Department',
                    $leave->leaveType->name ?? '',
                    $leave->start_date,
                    $leave->end_date,
                    $leave->days_requested,
                    $leave->reason ?? '',
                    ucfirst($leave->status),
                    $leave->created_at->format('Y-m-d'),
                    $leave->approved_by ?? '',
                    $leave->comments ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function employeeAnalytics(Request $request)
    {
        // Get all active employees with relationships
        $employees = Employee::with(['department', 'user'])
            ->where('status', 'active')
            ->orderBy('hire_date', 'desc')
            ->get();

        // Employee Statistics
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'inactive_employees' => Employee::where('status', 'inactive')->count(),
            'terminated_employees' => Employee::where('status', 'terminated')->count(),
            'new_hires_this_month' => Employee::whereMonth('hire_date', now()->month)
                ->whereYear('hire_date', now()->year)
                ->count(),
            'average_tenure_months' => $this->calculateAverageTenure(),
            'total_salary_expense' => Employee::where('status', 'active')->sum('salary_amount'),
            'average_salary' => Employee::where('status', 'active')->avg('salary_amount'),
        ];

        // Department Distribution
        $departmentStats = Employee::selectRaw('departments.name as department, COUNT(*) as count')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->where('employees.status', 'active')
            ->groupBy('departments.name')
            ->orderBy('count', 'desc')
            ->get();

        // Job Title Distribution
        $jobTitleStats = Employee::selectRaw('job_title, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('job_title')
            ->orderBy('count', 'desc')
            ->get();

        // Employment Type Distribution
        $employmentTypeStats = Employee::selectRaw('employment_type, COUNT(*) as count')
            ->where('status', 'active')
            ->groupBy('employment_type')
            ->get();

        // Age Distribution - SQLite compatible
        $ageStats = Employee::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? '
                CASE 
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 < 25 THEN "Under 25"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 25 AND 34 THEN "25-34"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 35 AND 44 THEN "35-44"
                    WHEN (julianday("now") - julianday(date_of_birth)) / 365.25 BETWEEN 45 AND 54 THEN "45-54"
                    ELSE "55+"
                END as age_group,
                COUNT(*) as count
                '
                : '
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 25 THEN "Under 25"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 25 AND 34 THEN "25-34"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 35 AND 44 THEN "35-44"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 45 AND 54 THEN "45-54"
                    ELSE "55+"
                END as age_group,
                COUNT(*) as count
                '
        )
            ->where('status', 'active')
            ->whereNotNull('date_of_birth')
            ->groupBy('age_group')
            ->get();

        // Hiring Trend (last 12 months) - SQLite compatible
        $hiringTrend = Employee::selectRaw(
            DB::connection()->getDriverName() === 'sqlite'
                ? 'strftime("%Y", hire_date) as year, strftime("%m", hire_date) as month, COUNT(*) as count'
                : 'YEAR(hire_date) as year, MONTH(hire_date) as month, COUNT(*) as count'
        )
            ->where('hire_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Salary Analysis
        $salaryStats = [
            'min_salary' => Employee::where('status', 'active')->min('salary_amount'),
            'max_salary' => Employee::where('status', 'active')->max('salary_amount'),
            'avg_salary' => Employee::where('status', 'active')->avg('salary_amount'),
            'median_salary' => $this->calculateMedianSalary(),
        ];

        // Gender Distribution
        $genderStats = Employee::selectRaw('gender, COUNT(*) as count')
            ->where('status', 'active')
            ->whereNotNull('gender')
            ->groupBy('gender')
            ->get();

        // Chart colors for consistency
        $chartColors = [
            '#3B82F6',
            '#EF4444',
            '#10B981',
            '#F59E0B',
            '#8B5CF6',
            '#06B6D4',
            '#F97316',
            '#84CC16',
            '#EC4899',
            '#6366F1'
        ];

        // Get all departments for filtering
        $departments = Department::all();

        return view('reports.employee-analytics', compact(
            'employees',
            'departments',
            'stats',
            'departmentStats',
            'jobTitleStats',
            'employmentTypeStats',
            'ageStats',
            'hiringTrend',
            'salaryStats',
            'genderStats',
            'chartColors'
        ));
    }

    private function calculateAverageTenure()
    {
        $employees = Employee::where('status', 'active')
            ->whereNotNull('hire_date')
            ->get();

        if ($employees->isEmpty()) {
            return 0;
        }

        $totalMonths = $employees->sum(function ($employee) {
            return Carbon::parse($employee->hire_date)->diffInMonths(now());
        });

        return round($totalMonths / $employees->count(), 1);
    }

    private function calculateMedianSalary()
    {
        $salaries = Employee::where('status', 'active')
            ->whereNotNull('salary_amount')
            ->orderBy('salary_amount')
            ->pluck('salary_amount')
            ->toArray();

        if (empty($salaries)) {
            return 0;
        }

        $count = count($salaries);
        $middle = floor($count / 2);

        if ($count % 2 == 0) {
            return ($salaries[$middle - 1] + $salaries[$middle]) / 2;
        } else {
            return $salaries[$middle];
        }
    }

    public function exportTopEarnersPdf(Request $request)
    {
        // Get top earners data (same logic as payroll method)
        $topEarners = Payroll::selectRaw('
                employees.first_name,
                employees.last_name,
                employees.job_title,
                employees.employee_code,
                departments.name as department,
                MAX(net_salary) as highest_salary,
                AVG(net_salary) as avg_salary,
                COUNT(payroll.id) as total_payrolls,
                SUM(overtime_amount) as total_overtime,
                SUM(bonus_amount) as total_bonus
            ')
            ->join('employees', 'payroll.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->groupBy('employees.id', 'employees.first_name', 'employees.last_name', 'employees.job_title', 'employees.employee_code', 'departments.name')
            ->orderBy('highest_salary', 'desc')
            ->limit(20) // Extended to top 20
            ->get();

        // Calculate statistics
        $stats = [
            'total_employees' => $topEarners->count(),
            'highest_salary' => $topEarners->max('highest_salary'),
            'average_salary' => $topEarners->avg('highest_salary'),
            'total_payrolls' => $topEarners->sum('total_payrolls'),
            'total_overtime' => $topEarners->sum('total_overtime'),
            'total_bonus' => $topEarners->sum('total_bonus'),
            'generated_date' => now()->format('d/m/Y H:i'),
            'generated_by' => auth()->user() ? (auth()->user()->first_name . ' ' . auth()->user()->last_name) : 'System Administrator'
        ];

        // Generate PDF
        $pdf = PDF::loadView('reports.pdf.top-earners', compact('topEarners', 'stats'));

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Set options for better Lao font support
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'DejaVu Sans'
        ]);

        $filename = 'top_earners_report_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    public function sales(Request $request)
    {
        $user = auth()->user();
        $query = \App\Models\Sale::with(['customer', 'car', 'salesAgent'])
            ->orderByDesc('sale_date');
        if ($user && $user->role === 'sales_agent') {
            $query->where('sales_agent_id', $user->id);
        }
        // Filters (optional: by date, status, etc.)
        if ($request->filled('from')) {
            $query->whereDate('sale_date', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('sale_date', '<=', $request->input('to'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        $sales = $query->paginate(20);
        $stats = [
            'total_sales' => (clone $query)->count(),
            'total_revenue' => (clone $query)->sum('final_price'),
            'total_paid' => (clone $query)->with('payments')->get()->sum(function ($sale) {
                return $sale->total_paid;
            }),
        ];
        // Sales trend (last 30 days)
        $trendQuery = \App\Models\Sale::query();
        if ($user && $user->role === 'sales_agent') {
            $trendQuery->where('sales_agent_id', $user->id);
        }
        $trendQuery->whereBetween('sale_date', [now()->subDays(29)->toDateString(), now()->toDateString()]);
        $trendData = $trendQuery->selectRaw(
            (\DB::connection()->getDriverName() === 'sqlite')
                ? "strftime('%Y-%m-%d', sale_date) as date, count(*) as count"
                : "DATE(sale_date) as date, count(*) as count"
        )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
        $sales_trend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $sales_trend[] = [
                'date' => $date,
                'count' => $trendData[$date]->count ?? 0
            ];
        }
        return view('reports.sales', compact('sales', 'stats', 'sales_trend'));
    }

    public function revenue(Request $request)
    {
        $user = auth()->user();
        $query = \App\Models\Sale::query()->where('status', 'completed');
        if ($user && $user->role === 'sales_agent') {
            $query->where('sales_agent_id', $user->id);
        }
        // Filters (optional: by date)
        if ($request->filled('from')) {
            $query->whereDate('sale_date', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('sale_date', '<=', $request->input('to'));
        }
        $total_revenue = (clone $query)->sum('final_price');
        $total_sales = (clone $query)->count();
        $average_sale = $total_sales > 0 ? $total_revenue / $total_sales : 0;
        // Revenue by month (last 12 months) - SQLite compatible
        $monthly_revenue = (clone $query)
            ->selectRaw(
                DB::connection()->getDriverName() === 'sqlite'
                    ?
                    "strftime('%Y', sale_date) as year, strftime('%m', sale_date) as month, SUM(final_price) as revenue"
                    :
                    "YEAR(sale_date) as year, MONTH(sale_date) as month, SUM(final_price) as revenue"
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        return view('reports.revenue', compact('total_revenue', 'total_sales', 'average_sale', 'monthly_revenue'));
    }

    public function inventory(Request $request)
    {
        $query = \App\Models\Car::query();
        // Filters (optional: by status, make, year)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('make')) {
            $query->where('make', $request->input('make'));
        }
        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }
        $cars = $query->orderByDesc('import_date')->paginate(20);
        $stats = [
            'total_cars' => \App\Models\Car::count(),
            'in_stock' => \App\Models\Car::where('status', 'in_stock')->count(),
            'sold' => \App\Models\Car::where('status', 'sold')->count(),
            'total_value_in_stock' => \App\Models\Car::where('status', 'in_stock')->sum('selling_price'),
            'average_price' => \App\Models\Car::avg('selling_price'),
        ];
        return view('reports.inventory', compact('cars', 'stats'));
    }

    /**
     * Export employees to PDF with company information
     */
    public function exportEmployeesPdf(Request $request)
    {
        $query = Employee::with(['department', 'user']);

        // Apply filters
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }
        if ($request->filled('job_title')) {
            $query->where('job_title', 'like', '%' . $request->job_title . '%');
        }

        $employees = $query->orderBy('hire_date', 'desc')->get();

        // Get statistics
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'inactive_employees' => Employee::where('status', 'inactive')->count(),
            'terminated_employees' => Employee::where('status', 'terminated')->count(),
            'new_hires_this_month' => Employee::whereMonth('hire_date', now()->month)
                ->whereYear('hire_date', now()->year)
                ->count(),
            'average_tenure_months' => $this->calculateAverageTenure(),
            'total_salary_expense' => Employee::where('status', 'active')->sum('salary_amount'),
        ];

        // Company information
        $companyInfo = [
            'name' => 'Khamphay Sana Group Co., Ltd.',
            'name_lao' => 'ບໍລິສັດ ຄຳໄພ ສະນາ ກຸ່ມ ຈຳກັດ',
            'address' => 'No. 123, Panyathip Road, Xaysetha District, Vientiane Capital, Lao PDR',
            'address_lao' => 'ບ້ານ ເລກ 123 ຖະໜົນ ປະຍາທິບ ເມືອງ ຊາຍເສດ ນະຄອນ ວຽງຈັນ, ສ.ປ.ປ. ລາວ',
            'phone' => '+8562059991550',
            'email' => 'info@khamphaysanagroup.com',
            'website' => 'www.khamphaysanagroup.com',
            'logo' => '/images/company-logo.png', // Update this path as needed
        ];

        // Report metadata
        $reportInfo = [
            'title' => 'Employee Report',
            'title_lao' => 'ບົດລາຍງານພະນັກງານ',
            'generated_date' => now()->format('d/m/Y H:i'),
            'generated_by' => auth()->user() ? (auth()->user()->first_name . ' ' . auth()->user()->last_name) : 'System Administrator',
            'filters_applied' => $this->getAppliedFilters($request),
            'total_records' => $employees->count(),
        ];

        // Generate PDF
        $pdf = PDF::loadView('reports.pdf.employees', compact('employees', 'stats', 'companyInfo', 'reportInfo'));

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Set options for better Lao font support
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'DejaVu Sans'
        ]);

        $filename = 'employee_report_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export employees to Excel with detailed information
     */
    public function exportEmployeesExcel(Request $request)
    {
        $filename = 'employee_report_' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new EmployeesExport($request), $filename);
    }

    /**
     * Get applied filters for report
     */
    private function getAppliedFilters(Request $request)
    {
        $filters = [];

        if ($request->filled('department')) {
            $dept = Department::find($request->department);
            $filters[] = 'Department: ' . ($dept ? $dept->name : 'Unknown');
        }

        if ($request->filled('status')) {
            $filters[] = 'Status: ' . ucfirst($request->status);
        }

        if ($request->filled('employment_type')) {
            $filters[] = 'Employment Type: ' . ucfirst(str_replace('_', ' ', $request->employment_type));
        }

        if ($request->filled('job_title')) {
            $filters[] = 'Job Title: ' . $request->job_title;
        }

        return empty($filters) ? ['No filters applied'] : $filters;
    }
}
