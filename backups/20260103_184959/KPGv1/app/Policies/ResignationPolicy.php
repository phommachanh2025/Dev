<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Resignation;

class ResignationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager', 'hr_staff']);
    }

    public function view(User $user, Resignation $resignation): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager', 'hr_staff']) ||
               $user->id === $resignation->employee->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager', 'hr_staff', 'manager', 'employee']);
    }

    public function update(User $user, Resignation $resignation): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager']) ||
               ($user->id === $resignation->employee->user_id && $resignation->status === 'pending');
    }

    public function delete(User $user, Resignation $resignation): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager']) &&
               $resignation->status === 'pending';
    }

    public function approve(User $user, Resignation $resignation): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager']);
    }

    public function reject(User $user, Resignation $resignation): bool
    {
        return $user->hasAnyRole(['admin', 'hr_manager']);
    }
}
