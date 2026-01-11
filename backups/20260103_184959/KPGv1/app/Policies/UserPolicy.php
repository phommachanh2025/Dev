<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can view any users.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_users');
    }

    /**
     * Determine if the user can view the specific user.
     */
    public function view(User $user, User $targetUser): bool
    {
        // Users can view their own profile
        if ($user->id === $targetUser->id) {
            return true;
        }

        return $user->can('view_users');
    }

    /**
     * Determine if the user can create users.
     */
    public function create(User $user): bool
    {
        return $user->can('create_users');
    }

    /**
     * Determine if the user can update the specific user.
     */
    public function update(User $user, User $targetUser): bool
    {
        // Users can update their own basic profile
        if ($user->id === $targetUser->id) {
            return true;
        }

        // Cannot modify admin users unless you're admin
        if ($targetUser->hasRole('admin') && !$user->hasRole('admin')) {
            return false;
        }

        return $user->can('edit_users');
    }

    /**
     * Determine if the user can delete the specific user.
     */
    public function delete(User $user, User $targetUser): bool
    {
        // Cannot delete yourself
        if ($user->id === $targetUser->id) {
            return false;
        }

        // Cannot delete admin users unless you're admin
        if ($targetUser->hasRole('admin') && !$user->hasRole('admin')) {
            return false;
        }

        return $user->can('delete_users');
    }

    /**
     * Determine if the user can manage users.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_users');
    }

    /**
     * Determine if the user can assign roles.
     */
    public function assignRole(User $user, User $targetUser): bool
    {
        // Cannot assign roles to yourself
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $user->can('assign_roles');
    }
}
