<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Quotation;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function view(User $user, Quotation $quotation): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function update(User $user, Quotation $quotation): bool
    {
        return $user->hasRole(['admin', 'procurement_manager', 'procurement_officer']);
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return $user->hasRole(['admin', 'procurement_manager']);
    }

    public function select(User $user, Quotation $quotation): bool
    {
        // Only managers can select winning quotations
        return $user->hasRole(['admin', 'procurement_manager']);
    }
}
