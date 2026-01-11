<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Department;

class DepartmentPolicy
{
    /**
     * Determine if the user can view any departments.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_departments');
    }

    /**
     * Determine if the user can view the department.
     */
    public function view(User $user, Department $department): bool
    {
        return $user->can('view_departments');
    }

    /**
     * Determine if the user can create departments.
     */
    public function create(User $user): bool
    {
        return $user->can('create_departments');
    }

    /**
     * Determine if the user can update the department.
     */
    public function update(User $user, Department $department): bool
    {
        return $user->can('edit_departments');
    }

    /**
     * Determine if the user can delete the department.
     */
    public function delete(User $user, Department $department): bool
    {
        // Cannot delete department with active employees
        if ($department->employees()->count() > 0) {
            return false;
        }

        return $user->can('delete_departments');
    }

    /**
     * Determine if the user can manage departments.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_departments');
    }
}
