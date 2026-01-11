<?php

namespace App\Policies;

use App\Models\ProjectTask;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectTaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view tasks
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProjectTask $task): bool
    {
        // Users can view task if they can view the project
        return $user->can('view', $task->project);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Any authenticated user can create tasks
        // But they must be project member (checked in controller)
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ProjectTask $task): bool
    {
        // Users can update task if they are:
        // 1. Admin/HR Manager
        // 2. Project manager
        // 3. Task assignee
        // 4. Task creator
        return $user->hasRole(['admin', 'hr_manager']) ||
               $task->project->manager_id === $user->employee->id ?? null ||
               $task->assigned_to === $user->employee->id ?? null ||
               $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProjectTask $task): bool
    {
        // Users can delete task if they are:
        // 1. Admin/HR Manager
        // 2. Project manager
        // 3. Task creator
        return $user->hasRole(['admin', 'hr_manager']) ||
               $task->project->manager_id === $user->employee->id ?? null ||
               $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProjectTask $task): bool
    {
        // Project manager and admins can restore tasks
        return $user->hasRole(['admin', 'hr_manager']) ||
               $task->project->manager_id === $user->employee->id ?? null;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProjectTask $task): bool
    {
        // Only admins can permanently delete tasks
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can change task status.
     */
    public function changeStatus(User $user, ProjectTask $task): bool
    {
        // Assigned user, project manager, and admins can change status
        return $user->hasRole(['admin', 'hr_manager']) ||
               $task->project->manager_id === $user->employee->id ?? null ||
               $task->assigned_to === $user->employee->id ?? null;
    }

    /**
     * Determine whether the user can reassign the task.
     */
    public function reassign(User $user, ProjectTask $task): bool
    {
        // Project manager and admins can reassign tasks
        return $user->hasRole(['admin', 'hr_manager']) ||
               $task->project->manager_id === $user->employee->id ?? null;
    }
}
