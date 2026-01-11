<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;

class CacheService
{
    const CACHE_TTL = 3600; // 1 hour
    const DASHBOARD_CACHE_TTL = 300; // 5 minutes for real-time dashboard data

    public static function getEmployeeCount(): int
    {
        return Cache::remember('employees.count', self::CACHE_TTL, function () {
            return Employee::where('status', 'active')->count();
        });
    }

    public static function getDepartmentCount(): int
    {
        return Cache::remember('departments.count', self::CACHE_TTL, function () {
            return Department::count();
        });
    }

    public static function getTodayAttendanceCount(): int
    {
        $today = now()->toDateString();
        return Cache::remember("attendance.today.{$today}", 1800, function () use ($today) {
            return Attendance::where('attendance_date', $today)->count();
        });
    }

    public static function getEmployeesByDepartment()
    {
        return Cache::remember('employees.by_department', self::CACHE_TTL, function () {
            return Employee::with('department')
                ->where('status', 'active')
                ->get()
                ->groupBy(function ($employee) {
                    return $employee->department?->name ?? 'Unassigned';
                })
                ->map(function ($employees) {
                    return $employees->count();
                });
        });
    }

    public static function getMonthlyAttendanceStats($month = null, $year = null)
    {
        $month = $month ?: now()->month;
        $year = $year ?: now()->year;

        $cacheKey = "attendance.stats.{$year}.{$month}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($month, $year) {
            return Attendance::whereMonth('attendance_date', $month)
                ->whereYear('attendance_date', $year)
                ->selectRaw('
                    COUNT(*) as total_records,
                    COUNT(check_in_time) as check_ins,
                    COUNT(check_out_time) as check_outs,
                    AVG(total_hours) as avg_hours
                ')
                ->first();
        });
    }

    // Dashboard KPI Cache Methods
    public static function getNewHiresCount()
    {
        $month = now()->month;
        $year = now()->year;
        $cacheKey = "dashboard.new_hires.{$year}.{$month}";

        return Cache::remember($cacheKey, self::DASHBOARD_CACHE_TTL, function () use ($month, $year) {
            return Employee::whereMonth('hire_date', $month)
                ->whereYear('hire_date', $year)
                ->where('status', 'active')
                ->count();
        });
    }

    public static function getTurnoverRate()
    {
        $month = now()->month;
        $year = now()->year;
        $cacheKey = "dashboard.turnover_rate.{$year}.{$month}";

        return Cache::remember($cacheKey, self::DASHBOARD_CACHE_TTL, function () use ($month, $year) {
            $totalEmployees = Employee::where('status', 'active')->count();
            if ($totalEmployees == 0) return 0;

            $resignationsThisMonth = \DB::table('resignations')
                ->whereMonth('last_working_day', $month)
                ->whereYear('last_working_day', $year)
                ->whereIn('status', ['approved', 'completed'])
                ->count();

            return round(($resignationsThisMonth / $totalEmployees) * 100, 1);
        });
    }

    public static function getEmployeesOnProbationCount()
    {
        return Cache::remember('dashboard.probation_count', self::DASHBOARD_CACHE_TTL, function () {
            return Employee::where('status', 'active')
                ->whereNotNull('probation_end_date')
                ->where('probation_end_date', '>=', now())
                ->count();
        });
    }

    public static function getActiveRecruitmentsCount()
    {
        return Cache::remember('dashboard.active_recruitments', self::DASHBOARD_CACHE_TTL, function () {
            return \DB::table('job_postings')
                ->where('status', 'open')
                ->where('closing_date', '>=', now())
                ->count();
        });
    }

    public static function getPayrollSummary()
    {
        $month = now()->month;
        $year = now()->year;
        $cacheKey = "dashboard.payroll_summary.{$year}.{$month}";

        return Cache::remember($cacheKey, self::DASHBOARD_CACHE_TTL, function () use ($month, $year) {
            $totalPayroll = \DB::table('payrolls')
                ->whereMonth('pay_period_end', $month)
                ->whereYear('pay_period_end', $year)
                ->whereIn('status', ['approved', 'paid'])
                ->sum('net_salary');

            $pendingApprovals = \DB::table('payrolls')
                ->whereIn('status', ['draft', 'pending'])
                ->count();

            return [
                'total_payroll' => $totalPayroll,
                'pending_approvals' => $pendingApprovals
            ];
        });
    }

    public static function getAverageSalary()
    {
        return Cache::remember('dashboard.average_salary', self::DASHBOARD_CACHE_TTL, function () {
            return Employee::where('status', 'active')
                ->avg('salary_amount') ?? 0;
        });
    }

    public static function getBenefitsDeductionsSummary()
    {
        $month = now()->month;
        $year = now()->year;
        $cacheKey = "dashboard.benefits_deductions.{$year}.{$month}";

        return Cache::remember($cacheKey, self::DASHBOARD_CACHE_TTL, function () use ($month, $year) {
            $payrolls = \DB::table('payrolls')
                ->whereMonth('pay_period_end', $month)
                ->whereYear('pay_period_end', $year)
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
        });
    }

    public static function getTodayAttendanceSummary()
    {
        $today = now()->toDateString();
        $cacheKey = "dashboard.attendance_summary.{$today}";

        return Cache::remember($cacheKey, self::DASHBOARD_CACHE_TTL, function () use ($today) {
            return [
                'present' => Attendance::where('attendance_date', $today)
                    ->where('status', 'present')
                    ->count(),
                'late' => Attendance::where('attendance_date', $today)
                    ->where('status', 'late')
                    ->count(),
                'absent' => Attendance::where('attendance_date', $today)
                    ->where('status', 'absent')
                    ->count(),
                'on_leave' => Attendance::where('attendance_date', $today)
                    ->where('status', 'on_leave')
                    ->count(),
            ];
        });
    }

    public static function clearEmployeeCache(): void
    {
        Cache::forget('employees.count');
        Cache::forget('employees.by_department');
    }

    public static function clearAttendanceCache(): void
    {
        $today = now()->toDateString();
        Cache::forget("attendance.today.{$today}");
        
        // Clear monthly stats for current month
        $month = now()->month;
        $year = now()->year;
        Cache::forget("attendance.stats.{$year}.{$month}");
    }

    public static function clearDepartmentCache(): void
    {
        Cache::forget('departments.count');
        Cache::forget('employees.by_department');
    }

    public static function clearDashboardCache(): void
    {
        $month = now()->month;
        $year = now()->year;
        $today = now()->toDateString();

        Cache::forget("dashboard.new_hires.{$year}.{$month}");
        Cache::forget("dashboard.turnover_rate.{$year}.{$month}");
        Cache::forget('dashboard.probation_count');
        Cache::forget('dashboard.active_recruitments');
        Cache::forget("dashboard.payroll_summary.{$year}.{$month}");
        Cache::forget('dashboard.average_salary');
        Cache::forget("dashboard.benefits_deductions.{$year}.{$month}");
        Cache::forget("dashboard.attendance_summary.{$today}");
    }

    public static function clearAllCache(): void
    {
        self::clearEmployeeCache();
        self::clearAttendanceCache();
        self::clearDepartmentCache();
        self::clearDashboardCache();
        Cache::flush();
    }
}