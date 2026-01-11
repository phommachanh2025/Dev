<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payroll;

class PayrollPolicy
{
    /**
     * Determine if the user can view any payroll.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_payroll');
    }

    /**
     * Determine if the user can view the payroll.
     */
    public function view(User $user, Payroll $payroll): bool
    {
        // Employees can only view their own payroll
        if ($user->employee && $payroll->employee_id === $user->employee->id) {
            return true;
        }

        return $user->can('view_payroll');
    }

    /**
     * Determine if the user can create payroll.
     */
    public function create(User $user): bool
    {
        return $user->can('create_payroll');
    }

    /**
     * Determine if the user can update the payroll.
     */
    public function update(User $user, Payroll $payroll): bool
    {
        // Cannot edit approved or paid payroll
        if (in_array($payroll->status, ['approved', 'paid'])) {
            return false;
        }

        return $user->can('edit_payroll');
    }

    /**
     * Determine if the user can delete the payroll.
     */
    public function delete(User $user, Payroll $payroll): bool
    {
        // Cannot delete approved or paid payroll
        if (in_array($payroll->status, ['approved', 'paid'])) {
            return false;
        }

        return $user->can('delete_payroll');
    }

    /**
     * Determine if the user can approve payroll.
     */
    public function approve(User $user, Payroll $payroll): bool
    {
        // Cannot approve already approved payroll
        if ($payroll->status === 'approved') {
            return false;
        }

        return $user->can('approve_payroll');
    }

    /**
     * Determine if the user can manage payroll.
     */
    public function manage(User $user): bool
    {
        return $user->can('manage_payroll');
    }
}
