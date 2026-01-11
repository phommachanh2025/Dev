<?php

namespace App\Http\Controllers;

use App\Models\{
    Employee,
    Department,
    LeaveRequest,
    Attendance,
    Payroll,
    PerformanceReview,
    User,
    Permission
};
use App\Services\CacheService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Basic stats - using cache service
        $stats = [
            'total_employees' => $this->getTotalEmployees($user),
            'total_departments' => CacheService::getDepartmentCount(),
            'pending_leave_requests' => $this->getPendingLeaveRequests($user),
            'employees_present_today' => CacheService::getTodayAttendanceCount(),
            'pending_performance_reviews' => $this->getPendingPerformanceReviews($user),
            'employees_on_leave_today' => $this->getEmployeesOnLeaveToday(),
            'employees_by_department' => CacheService::getEmployeesByDepartment(),
            'monthly_attendance_stats' => CacheService::getMonthlyAttendanceStats(),
        ];

        // Recent data
        $recent_employees = $this->getRecentEmployees($user);
        $recent_leave_requests = $this->getRecentLeaveRequests($user);
        
        // User permissions
        $permissions = $user ? $user->getPermissions() : Permission::query();

        return view('dashboard.index', compact('stats', 'recent_employees', 'recent_leave_requests', 'permissions'));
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
}
