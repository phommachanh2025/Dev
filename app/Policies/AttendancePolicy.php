<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;

class AttendancePolicy
{
    /**
     * Determine if the user can view any attendance.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_attendance');
    }

    /**
     * Determine if the user can view the attendance.
     */
    public function view(User $user, Attendance $attendance): bool
    {
        // Users can view their own attendance
        if ($user->employee && $attendance->employee_id === $user->employee->id) {
            return true;
        }

        // Managers can view their team's attendance
        if ($user->employee && $attendance->employee->manager_id === $user->employee->id) {
            return true;
        }

        return $user->can('view_attendance');
    }

    /**
     * Determine if the user can create attendance.
     */
    public function create(User $user): bool
    {
        return $user->can('create_attendance');
    }

    /**
     * Determine if the user can update the attendance.
     */
    public function update(User $user, Attendance $attendance): bool
    {
        // Users cannot edit their own attendance after checkout
        if ($user->employee &&
            $attendance->employee_id === $user->employee->id &&
            $attendance->check_out !== null) {
            return false;
        }

        return $user->can('edit_attendance');
    }

    /**
     * Determine if the user can delete the attendance.
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        // Users cannot delete their own attendance
        if ($user->employee && $attendance->employee_id === $user->employee->id) {
            return false;
        }

        return $user->can('delete_attendance');
    }

    /**
     * Determine if the user can manage attendance.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_attendance');
    }
}
