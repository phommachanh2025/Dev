<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Employee;

class EmployeePolicy
{
    /**
     * Determine if the user can view any employees.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_employees');
    }

    /**
     * Determine if the user can view the employee.
     */
    public function view(User $user, Employee $employee): bool
    {
        // User can view their own employee record
        if ($user->employee && $user->employee->id === $employee->id) {
            return true;
        }

        // Check permission
        return $user->can('view_employees');
    }

    /**
     * Determine if the user can create employees.
     */
    public function create(User $user): bool
    {
        return $user->can('create_employees');
    }

    /**
     * Determine if the user can update the employee.
     */
    public function update(User $user, Employee $employee): bool
    {
        // User can update their own basic info (limited fields)
        if ($user->employee && $user->employee->id === $employee->id) {
            return true;
        }

        // Check permission for full edit
        return $user->can('edit_employees');
    }

    /**
     * Determine if the user can delete the employee.
     */
    public function delete(User $user, Employee $employee): bool
    {
        // Cannot delete yourself
        if ($user->employee && $user->employee->id === $employee->id) {
            return false;
        }

        return $user->can('delete_employees');
    }

    /**
     * Determine if the user can manage employees.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_employees');
    }
}
