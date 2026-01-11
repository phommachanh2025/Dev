<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view projects list
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        // Users can view project if they are:
        // 1. Project manager
        // 2. Team member
        // 3. Admin/HR Manager
        return $user->hasRole(['admin', 'hr_manager']) ||
               $project->manager_id === $user->employee->id ?? null ||
               $project->teamMembers()->where('employee_id', $user->employee->id ?? null)->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admin and hr_manager can create projects
        return $user->hasRole(['admin', 'hr_manager']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        // Users can update project if they are:
        // 1. Admin/HR Manager
        // 2. Project manager
        return $user->hasRole(['admin', 'hr_manager']) ||
               $project->manager_id === $user->employee->id ?? null;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only admin and hr_manager can delete projects
        return $user->hasRole(['admin', 'hr_manager']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        // Only admin can restore deleted projects
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        // Only admin can permanently delete projects
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can manage team members.
     */
    public function manageTeam(User $user, Project $project): bool
    {
        // Project manager and admins can manage team
        return $user->hasRole(['admin', 'hr_manager']) ||
               $project->manager_id === $user->employee->id ?? null;
    }

    /**
     * Determine whether the user can view project financials.
     */
    public function viewFinancials(User $user, Project $project): bool
    {
        // Admin, HR Manager, and Project Manager can view financials
        return $user->hasRole(['admin', 'hr_manager']) ||
               $project->manager_id === $user->employee->id ?? null;
    }
}
