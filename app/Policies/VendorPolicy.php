<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vendor;

class VendorPolicy
{
    /**
     * Determine if the user can view any vendors
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view vendors
    }

    /**
     * Determine if the user can view the vendor
     */
    public function view(User $user, Vendor $vendor): bool
    {
        return true;
    }

    /**
     * Determine if the user can create vendors
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    /**
     * Determine if the user can update the vendor
     */
    public function update(User $user, Vendor $vendor): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    /**
     * Determine if the user can delete the vendor
     */
    public function delete(User $user, Vendor $vendor): bool
    {
        return $user->hasRole(['admin', 'procurement_manager']);
    }

    /**
     * Determine if the user can verify the vendor
     */
    public function verify(User $user, Vendor $vendor): bool
    {
        return $user->hasRole(['admin', 'procurement_manager']);
    }
}
