<?php

namespace App\Http\Controllers;

use App\Models\{Employee, Department, LeaveRequest, Attendance, PerformanceReview, Permission};
use App\Services\CacheService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Row 1: At-a-Glance Metrics
        $stats = [
            'total_employees' => $this->getTotalEmployees($user),
            'new_hires_this_month' => $this->getNewHiresThisMonth($user),
            'pending_leave_requests' => $this->getPendingLeaveRequests($user),
            'employees_present_today' => CacheService::getTodayAttendanceCount(),

            // Row 2: Workforce Analytics
            'turnover_rate' => $this->getTurnoverRateThisMonth(),
            'employees_on_probation' => $this->getEmployeesOnProbation(),
            'pending_performance_reviews' => $this->getPendingPerformanceReviews($user),
            'active_recruitments' => $this->getActiveRecruitments(),

            // Row 3: Financial KPIs
            'total_payroll_this_month' => $this->getTotalPayrollThisMonth(),
            'pending_payroll_approvals' => $this->getPendingPayrollApprovals(),
            'average_salary' => $this->getAverageSalary(),
            'benefits_deductions' => $this->getBenefitsDeductionsSummary(),

            // Additional stats for charts
            'total_departments' => CacheService::getDepartmentCount(),
            'employees_on_leave_today' => $this->getEmployeesOnLeaveToday(),
            'employees_late_today' => $this->getEmployeesLateToday(),
            'employees_absent_today' => $this->getEmployeesAbsentToday(),
            'employees_by_department' => CacheService::getEmployeesByDepartment(),
            'monthly_attendance_stats' => CacheService::getMonthlyAttendanceStats(),
        ];

        // Recent data
        $recent_employees = $this->getRecentEmployees($user);
        $recent_leave_requests = $this->getRecentLeaveRequests($user);

        // Chart data
        $monthlyLeaveTrend = $this->getMonthlyLeaveTrend();
        $headcountTrend = $this->getHeadcountTrend();
        $employeesByType = $this->getEmployeesByType();
        $recruitmentFunnel = $this->getRecruitmentFunnel();
        $payrollBreakdown = $this->getPayrollBreakdown();
        $departmentBudget = $this->getDepartmentBudget();

        // Alerts data
        $alerts = $this->getAllAlerts();

        // User permissions
        $permissions = $user ? $user->getPermissions() : Permission::query();

        return view('dashboard.index', compact(
            'stats',
            'recent_employees',
            'recent_leave_requests',
            'monthlyLeaveTrend',
            'headcountTrend',
            'employeesByType',
            'recruitmentFunnel',
            'payrollBreakdown',
            'departmentBudget',
            'alerts',
            'permissions'
        ));
    }

    private function getTotalEmployees($user)
    {
        $query = Employee::active();
        if ($user && $user->isEmployee() && $user->employee) {
            // If regular employee, only show department colleagues
            $query->where('department_id', $user->employee->department_id);
        }
        return $query->count();
    }

    private function getPendingLeaveRequests($user)
    {
        $query = LeaveRequest::where('status', 'pending');

        if ($user && $user->isManager() && $user->employee) {
            // Managers see requests from their subordinates
            $subordinateIds = $user->employee->subordinates()->pluck('id');
            $query->whereIn('employee_id', $subordinateIds);
        } elseif ($user && $user->isEmployee() && $user->employee) {
            // Employees see only their own requests
            $query->where('employee_id', $user->employee->id);
        }

        return $query->count();
    }

    private function getEmployeesPresentToday()
    {
        return Attendance::where('attendance_date', today())
            ->where('status', 'present')
            ->count();
    }

    private function getEmployeesOnLeaveToday()
    {
        return Attendance::where('attendance_date', today())
            ->where('status', 'on_leave')
            ->count();
    }

    private function getPendingPerformanceReviews($user)
    {
        $query = PerformanceReview::whereIn('status', ['pending_employee', 'pending_manager']);

        if ($user && $user->isManager() && $user->employee) {
            $subordinateIds = $user->employee->subordinates()->pluck('id');
            $query->whereIn('employee_id', $subordinateIds);
        } elseif ($user && $user->isEmployee() && $user->employee) {
            $query->where('employee_id', $user->employee->id);
        }

        return $query->count();
    }

    private function getRecentEmployees($user)
    {
        $query = Employee::with(['department', 'manager'])
            ->latest('created_at')
            ->take(5);

        if ($user && $user->isEmployee() && $user->employee) {
            $query->where('department_id', $user->employee->department_id);
        }

        return $query->get();
    }

    private function getRecentLeaveRequests($user)
    {
        $query = LeaveRequest::with(['employee', 'leaveType'])
            ->latest('created_at')
            ->take(5);

        if ($user && $user->isManager() && $user->employee) {
            $subordinateIds = $user->employee->subordinates()->pluck('id');
            $query->whereIn('employee_id', $subordinateIds);
        } elseif ($user && $user->isEmployee() && $user->employee) {
            $query->where('employee_id', $user->employee->id);
        }

        return $query->get();
    }

    // NEW KPI METHODS

    private function getNewHiresThisMonth($user)
    {
        $query = Employee::whereMonth('hire_date', now()->month)
            ->whereYear('hire_date', now()->year)
            ->where('status', 'active');

        if ($user && $user->isEmployee() && $user->employee) {
            $query->where('department_id', $user->employee->department_id);
        }

        return $query->count();
    }

    private function getTurnoverRateThisMonth()
    {
        try {
            $totalEmployees = Employee::where('status', 'active')->count();
            if ($totalEmployees == 0) return 0;

            $resignationsThisMonth = \DB::table('resignations')
                ->whereMonth('last_working_day', now()->month)
                ->whereYear('last_working_day', now()->year)
                ->whereIn('status', ['approved', 'completed'])
                ->count();

            return round(($resignationsThisMonth / $totalEmployees) * 100, 1);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getEmployeesOnProbation()
    {
        return Employee::where('status', 'active')
            ->whereNotNull('probation_end_date')
            ->where('probation_end_date', '>=', now())
            ->count();
    }

    private function getActiveRecruitments()
    {
        try {
            return \DB::table('job_postings')
                ->where('status', 'open')
                ->where('closing_date', '>=', now())
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getTotalPayrollThisMonth()
    {
        try {
            return \DB::table('payrolls')
                ->whereMonth('pay_period_end', now()->month)
                ->whereYear('pay_period_end', now()->year)
                ->whereIn('status', ['approved', 'paid'])
                ->sum('net_salary');
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getPendingPayrollApprovals()
    {
        try {
            return \DB::table('payrolls')
                ->whereIn('status', ['draft', 'pending'])
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getAverageSalary()
    {
        return Employee::where('status', 'active')
            ->avg('salary_amount') ?? 0;
    }

    private function getBenefitsDeductionsSummary()
    {
        try {
            $payrolls = \DB::table('payrolls')
                ->whereMonth('pay_period_end', now()->month)
                ->whereYear('pay_period_end', now()->year)
                ->whereIn('status', ['approved', 'paid'])
                ->select(
                    \DB::raw('SUM(allowances) as total_benefits'),
                    \DB::raw('SUM(total_deductions) as total_deductions')
                )
                ->first();

            return [
                'benefits' => $payrolls->total_benefits ?? 0,
                'deductions' => $payrolls->total_deductions ?? 0,
                'net' => ($payrolls->total_benefits ?? 0) - ($payrolls->total_deductions ?? 0)
            ];
        } catch (\Exception $e) {
            return [
                'benefits' => 0,
                'deductions' => 0,
                'net' => 0
            ];
        }
    }

    private function getEmployeesLateToday()
    {
        return \DB::table('attendance')
            ->where('attendance_date', today())
            ->where('status', 'late')
            ->count();
    }

    private function getEmployeesAbsentToday()
    {
        return \DB::table('attendance')
            ->where('attendance_date', today())
            ->where('status', 'absent')
            ->count();
    }

    // CHART DATA METHODS

    private function getMonthlyLeaveTrend()
    {
        // Get daily leave request counts for current month
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $daysInMonth = $endOfMonth->day;

        $leaveData = LeaveRequest::whereBetween('start_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('DATE(start_date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $result = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $startOfMonth->copy()->day($day)->format('Y-m-d');
            $result[] = [
                'day' => $day,
                'count' => $leaveData[$date] ?? 0
            ];
        }

        return $result;
    }

    private function getHeadcountTrend()
    {
        // Get employee count for last 6 months
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');

            // Count employees hired before or during this month and still active
            $count = Employee::where('hire_date', '<=', $date->endOfMonth())
                ->where('status', 'active')
                ->count();

            $months[] = [
                'month' => $monthName,
                'count' => $count
            ];
        }

        return $months;
    }

    private function getEmployeesByType()
    {
        // Get employees by employment type
        $types = Employee::where('status', 'active')
            ->selectRaw('employment_type, COUNT(*) as count')
            ->groupBy('employment_type')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->employment_type ?? 'Not Specified',
                    'count' => $item->count
                ];
            })
            ->toArray();

        return $types;
    }

    private function getRecruitmentFunnel()
    {
        try {
            // Recruitment pipeline stages
            $funnel = [
                ['stage' => 'Total Applications', 'count' => \DB::table('job_applications')->count()],
                ['stage' => 'Screening', 'count' => \DB::table('job_applications')->where('status', 'screening')->count()],
                ['stage' => 'Interview', 'count' => \DB::table('job_applications')->where('status', 'interview')->count()],
                ['stage' => 'Offer', 'count' => \DB::table('job_applications')->where('status', 'offer')->count()],
                ['stage' => 'Hired', 'count' => \DB::table('job_applications')->where('status', 'hired')->count()],
            ];

            return $funnel;
        } catch (\Exception $e) {
            return [
                ['stage' => 'Total Applications', 'count' => 0],
                ['stage' => 'Screening', 'count' => 0],
                ['stage' => 'Interview', 'count' => 0],
                ['stage' => 'Offer', 'count' => 0],
                ['stage' => 'Hired', 'count' => 0],
            ];
        }
    }

    private function getPayrollBreakdown()
    {
        try {
            // Get payroll totals for last 6 months
            $months = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthName = $date->format('M Y');

                $payroll = \DB::table('payrolls')
                    ->whereMonth('pay_period_end', $date->month)
                    ->whereYear('pay_period_end', $date->year)
                    ->whereIn('status', ['approved', 'paid'])
                    ->selectRaw('
                        SUM(basic_salary) as basic,
                        SUM(allowances) as allowances,
                        SUM(total_deductions) as deductions,
                        SUM(net_salary) as net
                    ')
                    ->first();

                $months[] = [
                    'month' => $monthName,
                    'basic' => $payroll->basic ?? 0,
                    'allowances' => $payroll->allowances ?? 0,
                    'deductions' => $payroll->deductions ?? 0,
                    'net' => $payroll->net ?? 0
                ];
            }

            return $months;
        } catch (\Exception $e) {
            $months = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $months[] = [
                    'month' => $date->format('M Y'),
                    'basic' => 0,
                    'allowances' => 0,
                    'deductions' => 0,
                    'net' => 0
                ];
            }
            return $months;
        }
    }

    private function getDepartmentBudget()
    {
        // Get budget utilization by department
        $departments = Department::with(['employees' => function ($query) {
            $query->where('status', 'active');
        }])->get();

        $budgetData = [];
        foreach ($departments as $dept) {
            $actualSpend = $dept->employees->sum('salary_amount');
            $budget = $dept->budget ?? ($actualSpend * 1.2); // If no budget set, assume 120% of actual
            $utilization = $budget > 0 ? round(($actualSpend / $budget) * 100, 1) : 0;

            $budgetData[] = [
                'department' => $dept->name,
                'budget' => $budget,
                'actual' => $actualSpend,
                'utilization' => $utilization
            ];
        }

        return $budgetData;
    }

    // ALERT METHODS

    private function getAllAlerts()
    {
        $alerts = [];

        // 1. Contract Expiring Soon (30 days)
        try {
            $contractExpiring = Employee::where('status', 'active')
                ->whereNotNull('contract_end_date')
                ->whereBetween('contract_end_date', [now(), now()->addDays(30)])
                ->get()
                ->map(function ($emp) {
                    return [
                        'type' => 'contract_expiring',
                        'priority' => 'high',
                        'employee' => $emp->first_name . ' ' . $emp->last_name,
                        'message' => 'Contract expires on ' . $emp->contract_end_date->format('M d, Y'),
                        'days_left' => now()->diffInDays($emp->contract_end_date),
                        'link' => route('employees.show', $emp->id)
                    ];
                });
        } catch (\Exception $e) {
            $contractExpiring = collect([]);
        }

        // 2. Probation Ending Soon (7 days)
        try {
            $probationEnding = Employee::where('status', 'active')
                ->whereNotNull('probation_end_date')
                ->whereBetween('probation_end_date', [now(), now()->addDays(7)])
                ->get()
                ->map(function ($emp) {
                    return [
                        'type' => 'probation_ending',
                        'priority' => 'medium',
                        'employee' => $emp->first_name . ' ' . $emp->last_name,
                        'message' => 'Probation ends on ' . $emp->probation_end_date->format('M d, Y'),
                        'days_left' => now()->diffInDays($emp->probation_end_date),
                        'link' => route('employees.show', $emp->id)
                    ];
                });
        } catch (\Exception $e) {
            $probationEnding = collect([]);
        }

        // 3. Performance Reviews Overdue
        try {
            $reviewsOverdue = PerformanceReview::where('status', 'pending_employee')
                ->orWhere('status', 'pending_manager')
                ->where('review_period_end', '<', now()->subDays(7))
                ->with('employee')
                ->get()
                ->map(function ($review) {
                    return [
                        'type' => 'review_overdue',
                        'priority' => 'high',
                        'employee' => $review->employee->first_name . ' ' . $review->employee->last_name,
                        'message' => 'Performance review overdue since ' . $review->review_period_end->format('M d, Y'),
                        'days_overdue' => $review->review_period_end->diffInDays(now()),
                        'link' => route('performance-reviews.show', $review->id)
                    ];
                });
        } catch (\Exception $e) {
            $reviewsOverdue = collect([]);
        }

        // 4. Document Expiry Alerts (30 days)
        try {
            $documentsExpiring = \DB::table('employee_documents')
                ->join('employees', 'employee_documents.employee_id', '=', 'employees.id')
                ->whereNotNull('employee_documents.expiry_date')
                ->whereBetween('employee_documents.expiry_date', [now(), now()->addDays(30)])
                ->where('employees.status', 'active')
                ->select(
                    'employee_documents.*',
                    'employees.first_name',
                    'employees.last_name',
                    'employees.id as emp_id'
                )
                ->get()
                ->map(function ($doc) {
                    return [
                        'type' => 'document_expiring',
                        'priority' => 'medium',
                        'employee' => $doc->first_name . ' ' . $doc->last_name,
                        'message' => ($doc->document_type ?? 'Document') . ' expires on ' . \Carbon\Carbon::parse($doc->expiry_date)->format('M d, Y'),
                        'days_left' => now()->diffInDays($doc->expiry_date),
                        'link' => route('employees.show', $doc->emp_id)
                    ];
                });
        } catch (\Exception $e) {
            $documentsExpiring = collect([]);
        }

        // 5. Asset Warranty Expiring (30 days)
        try {
            $warrantyExpiring = \DB::table('assets')
                ->whereNotNull('warranty_expiry')
                ->whereBetween('warranty_expiry', [now(), now()->addDays(30)])
                ->whereIn('status', ['available', 'in_use'])
                ->get()
                ->map(function ($asset) {
                    return [
                        'type' => 'warranty_expiring',
                        'priority' => 'low',
                        'employee' => $asset->name ?? 'Asset #' . $asset->id,
                        'message' => 'Warranty expires on ' . \Carbon\Carbon::parse($asset->warranty_expiry)->format('M d, Y'),
                        'days_left' => now()->diffInDays($asset->warranty_expiry),
                        'link' => route('assets.show', $asset->id)
                    ];
                });
        } catch (\Exception $e) {
            $warrantyExpiring = collect([]);
        }

        // 6. Leave Balance Critical (< 5 days)
        try {
            $criticalLeaveBalance = Employee::where('status', 'active')
                ->whereNotNull('leave_balance')
                ->where('leave_balance', '<', 5)
                ->where('leave_balance', '>', 0)
                ->get()
                ->map(function ($emp) {
                    return [
                        'type' => 'leave_balance_low',
                        'priority' => 'low',
                        'employee' => $emp->first_name . ' ' . $emp->last_name,
                        'message' => 'Leave balance critically low: ' . $emp->leave_balance . ' days remaining',
                        'balance' => $emp->leave_balance,
                        'link' => route('employees.show', $emp->id)
                    ];
                });
        } catch (\Exception $e) {
            $criticalLeaveBalance = collect([]);
        }

        // 7. Training Compliance Due (last training > 6 months ago)
        try {
            $trainingDue = \DB::table('employee_trainings')
                ->join('employees', 'employee_trainings.employee_id', '=', 'employees.id')
                ->select(
                    'employees.id',
                    'employees.first_name',
                    'employees.last_name',
                    \DB::raw('MAX(employee_trainings.completion_date) as last_training')
                )
                ->where('employees.status', 'active')
                ->groupBy('employees.id', 'employees.first_name', 'employees.last_name')
                ->having('last_training', '<', now()->subMonths(6))
                ->get()
                ->map(function ($emp) {
                    return [
                        'type' => 'training_due',
                        'priority' => 'medium',
                        'employee' => $emp->first_name . ' ' . $emp->last_name,
                        'message' => 'No training in last 6 months. Last: ' . \Carbon\Carbon::parse($emp->last_training)->format('M d, Y'),
                        'months_ago' => \Carbon\Carbon::parse($emp->last_training)->diffInMonths(now()),
                        'link' => route('employees.show', $emp->id)
                    ];
                });
        } catch (\Exception $e) {
            $trainingDue = collect([]);
        }

        // Merge all alerts and sort by priority
        $allAlerts = collect()
            ->merge($contractExpiring)
            ->merge($probationEnding)
            ->merge($reviewsOverdue)
            ->merge($documentsExpiring)
            ->merge($warrantyExpiring)
            ->merge($criticalLeaveBalance)
            ->merge($trainingDue);

        // Sort by priority (high > medium > low) and limit to top 10
        $priorityOrder = ['high' => 1, 'medium' => 2, 'low' => 3];
        return $allAlerts->sortBy(function ($alert) use ($priorityOrder) {
            return $priorityOrder[$alert['priority']];
        })->take(10)->values()->all();
    }
}
