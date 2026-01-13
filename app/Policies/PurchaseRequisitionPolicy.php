<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PurchaseRequisition;

class PurchaseRequisitionPolicy
{
    /**
     * Determine whether the user can view any purchase requisitions.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer', 'department_manager']);
    }

    /**
     * Determine whether the user can view the purchase requisition.
     */
    public function view(User $user, PurchaseRequisition $requisition): bool
    {
        // Admin and procurement staff can view all
        if ($user->hasRole(['admin', 'procurement_manager', 'procurement_officer'])) {
            return true;
        }

        // Department managers can view their department's requisitions
        if ($user->hasRole('department_manager') && $user->department_id === $requisition->department_id) {
            return true;
        }

        // Users can view their own requisitions
        return $user->id === $requisition->requested_by;
    }

    /**
     * Determine whether the user can create purchase requisitions.
     */
    public function create(User $user): bool
    {
        // All authenticated users can create requisitions
        return true;
    }

    /**
     * Determine whether the user can update the purchase requisition.
     */
    public function update(User $user, PurchaseRequisition $requisition): bool
    {
        // Can only edit draft requisitions
        if (!$requisition->canBeEdited()) {
            return false;
        }

        // Admin and procurement manager can edit any draft
        if ($user->hasRole(['admin', 'procurement_manager'])) {
            return true;
        }

        // Users can edit their own draft requisitions
        return $user->id === $requisition->requested_by;
    }

    /**
     * Determine whether the user can delete the purchase requisition.
     */
    public function delete(User $user, PurchaseRequisition $requisition): bool
    {
        // Can only delete draft requisitions
        if (!$requisition->canBeEdited()) {
            return false;
        }

        // Admin and procurement manager can delete any draft
        if ($user->hasRole(['admin', 'procurement_manager'])) {
            return true;
        }

        // Users can delete their own draft requisitions
        return $user->id === $requisition->requested_by;
    }

    /**
     * Determine whether the user can approve/reject purchase requisitions.
     */
    public function approve(User $user, PurchaseRequisition $requisition): bool
    {
        // Only admin and procurement_manager can approve
        if (!$user->hasRole(['admin', 'procurement_manager'])) {
            return false;
        }

        // Cannot approve own requisition
        if ($user->id === $requisition->requested_by) {
            return false;
        }

        return true;
    }
}
