<?php

namespace App\Policies;

use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TrainingProgramPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_training_programs');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TrainingProgram $trainingProgram): bool
    {
        return $user->can('view_training_programs');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_training_programs');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TrainingProgram $trainingProgram): bool
    {
        return $user->can('edit_training_programs');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TrainingProgram $trainingProgram): bool
    {
        return $user->can('delete_training_programs');
    }

    /**
     * Determine whether the user can enroll in training.
     */
    public function enroll(User $user, TrainingProgram $trainingProgram): bool
    {
        // All employees can enroll
        return $user->employee !== null;
    }

    /**
     * Determine whether the user can manage training programs.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_training_programs');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TrainingProgram $trainingProgram): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TrainingProgram $trainingProgram): bool
    {
        return false;
    }
}
