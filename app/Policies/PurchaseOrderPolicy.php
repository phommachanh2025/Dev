<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PurchaseOrder;

class PurchaseOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // Can only update draft POs
        if (!$purchaseOrder->canBeEdited()) {
            return false;
        }

        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->hasRole(['admin', 'procurement_manager']);
    }

    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        // Can receive items if PO is confirmed or partial
        if (!$purchaseOrder->canReceiveItems()) {
            return false;
        }

        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }
}
