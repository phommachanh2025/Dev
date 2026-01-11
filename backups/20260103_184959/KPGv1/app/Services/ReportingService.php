<?php

namespace App\Services;

use App\Models\{Employee, JobPosting, JobApplication, Candidate, Resignation};
use Illuminate\Support\Facades\DB;

class ReportingService
{
    public static function getRecruitmentMetrics($dateFrom = null, $dateTo = null)
    {
        $query = JobPosting::query();

        if ($dateFrom) $query->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('created_at', '<=', $dateTo);

        return [
            'total_positions' => $query->count(),
            'open_positions' => $query->where('status', 'open')->count(),
            'closed_positions' => $query->where('status', 'closed')->count(),
            'total_applications' => JobApplication::whereDate('created_at', '>=', $dateFrom ?? now()->subMonths(12))
                ->whereDate('created_at', '<=', $dateTo ?? now())
                ->count(),
            'approved_candidates' => JobApplication::where('status', 'approved')
                ->whereDate('created_at', '>=', $dateFrom ?? now()->subMonths(12))
                ->whereDate('created_at', '<=', $dateTo ?? now())
                ->count(),
            'average_time_to_hire' => self::getAverageTimeToHire($dateFrom, $dateTo),
        ];
    }

    public static function getAverageTimeToHire($dateFrom = null, $dateTo = null)
    {
        $approvedApplications = JobApplication::where('status', 'approved')
            ->whereNotNull('created_at')
            ->whereNotNull('updated_at');

        if ($dateFrom) $approvedApplications->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo) $approvedApplications->whereDate('created_at', '<=', $dateTo);

        return $approvedApplications
            ->selectRaw('AVG(EXTRACT(DAY FROM updated_at - created_at)) as avg_days')
            ->first()
            ->avg_days ?? 0;
    }

    public static function getHrMetrics($dateFrom = null, $dateTo = null)
    {
        $query = Employee::query();
        if ($dateFrom) $query->whereDate('hire_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('hire_date', '<=', $dateTo);

        $resignations = Resignation::query();
        if ($dateFrom) $resignations->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo) $resignations->whereDate('created_at', '<=', $dateTo);

        return [
            'new_hires' => $query->count(),
            'resignations' => $resignations->count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'on_leave_today' => Employee::whereHas('attendance', function ($q) {
                $q->where('attendance_date', today())->where('status', 'on_leave');
            })->count(),
        ];
    }

    public static function getTopPerformers($limit = 10)
    {
        return Employee::with('performanceReviews')
            ->withAvg('performanceReviews', 'overall_rating')
            ->orderByDesc('performance_reviews_avg_overall_rating')
            ->limit($limit)
            ->get();
    }

    public static function getDepartmentWiseStats()
    {
        return Department::withCount('employees')
            ->withAvg('employees', 'salary_amount')
            ->get();
    }
}
