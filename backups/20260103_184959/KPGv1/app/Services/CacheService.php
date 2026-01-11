<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;

class CacheService
{
    const CACHE_TTL = 3600; // 1 hour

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

    public static function clearAllCache(): void
    {
        self::clearEmployeeCache();
        self::clearAttendanceCache();
        self::clearDepartmentCache();
        Cache::flush();
    }
}