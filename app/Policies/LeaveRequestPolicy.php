<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LeaveRequest;

class LeaveRequestPolicy
{
    /**
     * Determine if the user can view any leave requests.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_leave_requests');
    }

    /**
     * Determine if the user can view the leave request.
     */
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        // Users can view their own leave requests
        if ($user->employee && $leaveRequest->employee_id === $user->employee->id) {
            return true;
        }

        // Managers can view their team's leave requests
        if ($user->employee && $leaveRequest->employee->manager_id === $user->employee->id) {
            return true;
        }

        return $user->can('view_leave_requests');
    }

    /**
     * Determine if the user can create leave requests.
     */
    public function create(User $user): bool
    {
        return $user->can('create_leave_requests');
    }

    /**
     * Determine if the user can update the leave request.
     */
    public function update(User $user, LeaveRequest $leaveRequest): bool
    {
        // Cannot edit approved or rejected requests
        if (in_array($leaveRequest->status, ['approved', 'rejected'])) {
            return false;
        }

        // Users can edit their own pending requests
        if ($user->employee && $leaveRequest->employee_id === $user->employee->id) {
            return true;
        }

        return $user->can('edit_leave_requests');
    }

    /**
     * Determine if the user can delete the leave request.
     */
    public function delete(User $user, LeaveRequest $leaveRequest): bool
    {
        // Cannot delete approved requests
        if ($leaveRequest->status === 'approved') {
            return false;
        }

        // Users can delete their own pending/rejected requests
        if ($user->employee && $leaveRequest->employee_id === $user->employee->id) {
            return true;
        }

        return $user->can('delete_leave_requests');
    }

    /**
     * Determine if the user can approve the leave request.
     */
    public function approve(User $user, LeaveRequest $leaveRequest): bool
    {
        // Cannot approve own leave request
        if ($user->employee && $leaveRequest->employee_id === $user->employee->id) {
            return false;
        }

        // Managers can approve their team's requests
        if ($user->employee && $leaveRequest->employee->manager_id === $user->employee->id) {
            return true;
        }

        return $user->can('approve_leave_requests');
    }

    /**
     * Determine if the user can reject the leave request.
     */
    public function reject(User $user, LeaveRequest $leaveRequest): bool
    {
        return $this->approve($user, $leaveRequest);
    }

    /**
     * Determine if the user can manage leave requests.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_leave_requests');
    }
}
