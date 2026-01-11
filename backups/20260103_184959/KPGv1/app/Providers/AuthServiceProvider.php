<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Employee::class => \App\Policies\EmployeePolicy::class,
        \App\Models\Department::class => \App\Policies\DepartmentPolicy::class,
        \App\Models\Payroll::class => \App\Policies\PayrollPolicy::class,
        \App\Models\LeaveRequest::class => \App\Policies\LeaveRequestPolicy::class,
        \App\Models\Attendance::class => \App\Policies\AttendancePolicy::class,
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Resignation::class => \App\Policies\ResignationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Automatically register all permissions as gates
        Gate::before(function ($user, $ability) {
            // Admin has all permissions
            if ($user->hasRole('admin')) {
                return true;
            }

            // Check if user has the permission via Spatie
            return $user->hasPermissionTo($ability) ? true : null;
        });
    }
}