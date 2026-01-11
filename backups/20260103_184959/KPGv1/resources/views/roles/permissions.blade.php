@extends('layouts.app')

@section('title', 'Role Permissions Overview')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-shield-fill-check text-primary-600 mr-3"></i>
                {{ __('Role Permissions Overview') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ __('Complete overview of all roles and their assigned permissions') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0 space-x-2">
            <a href="{{ route('roles.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ __('Back to Roles') }}
            </a>
        </div>
    </div>

    <!-- Permissions Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($rolePermissions as $roleName => $roleData)
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <!-- Role Header -->
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        @switch($roleName)
                            @case('admin')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                    <i class="bi bi-shield-fill-exclamation text-white text-lg"></i>
                                </div>
                                @break
                            @case('hr_manager')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                    <i class="bi bi-person-badge-fill text-white text-lg"></i>
                                </div>
                                @break
                            @case('hr_staff')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-primary-500 to-primary-600 flex items-center justify-center">
                                    <i class="bi bi-person-fill text-white text-lg"></i>
                                </div>
                                @break
                            @case('manager')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-primary-500 to-primary-600 flex items-center justify-center">
                                    <i class="bi bi-person-check-fill text-white text-lg"></i>
                                </div>
                                @break
                            @case('employee')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                    <i class="bi bi-person text-white text-lg"></i>
                                </div>
                                @break
                            @case('viewer')
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-gray-500 to-gray-600 flex items-center justify-center">
                                    <i class="bi bi-eye-fill text-white text-lg"></i>
                                </div>
                                @break
                            @default
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-gray-500 to-gray-600 flex items-center justify-center">
                                    <i class="bi bi-person-badge text-white text-lg"></i>
                                </div>
                        @endswitch
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                            {{ $roleData['display_name'] }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ ucfirst(str_replace('_', ' ', $roleName)) }}
                        </p>
                    </div>
                </div>

                <!-- Permissions by Category -->
                <div class="space-y-4">
                    @foreach($roleData['permissions'] as $category => $permissions)
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2 flex items-center">
                            @switch($category)
                                @case('User Management')
                                    <i class="bi bi-people text-red-600 mr-2"></i>
                                    @break
                                @case('Employee Management')
                                    <i class="bi bi-person-workspace text-primary-600 mr-2"></i>
                                    @break
                                @case('Leave Management')
                                    <i class="bi bi-calendar-check text-green-600 mr-2"></i>
                                    @break
                                @case('Payroll')
                                    <i class="bi bi-cash-stack text-emerald-600 mr-2"></i>
                                    @break
                                @case('Reports')
                                    <i class="bi bi-bar-chart text-cyan-600 mr-2"></i>
                                    @break
                                @case('System')
                                    <i class="bi bi-gear text-gray-600 mr-2"></i>
                                    @break
                                @case('Performance')
                                    <i class="bi bi-star text-yellow-600 mr-2"></i>
                                    @break
                                @case('Team Management')
                                    <i class="bi bi-people text-purple-600 mr-2"></i>
                                    @break
                                @case('Personal')
                                    <i class="bi bi-person-circle text-primary-600 mr-2"></i>
                                    @break
                                @case('Leave')
                                    <i class="bi bi-calendar-x text-orange-600 mr-2"></i>
                                    @break
                                @case('Attendance')
                                    <i class="bi bi-clock text-primary-500 mr-2"></i>
                                    @break
                                @case('View Only')
                                    <i class="bi bi-eye text-gray-500 mr-2"></i>
                                    @break
                                @default
                                    <i class="bi bi-shield text-gray-600 mr-2"></i>
                            @endswitch
                            {{ $category }}
                        </h4>
                        
                        <div class="grid grid-cols-1 gap-1">
                            @foreach($permissions as $permission)
                            <div class="flex items-center py-1">
                                <i class="bi bi-check-circle text-green-500 text-xs mr-2"></i>
                                <span class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $permission }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Role Action -->
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                    <a href="{{ route('roles.show', $roleName) }}" 
                       class="inline-flex items-center text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
                        <i class="bi bi-eye mr-1"></i>
                        {{ __('View Role Details') }}
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Summary Statistics -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                <i class="bi bi-graph-up text-primary-600 mr-2"></i>
                {{ __('Permission Summary') }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $rolePermissions->count() }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Total Roles') }}</div>
                </div>
                
                <div class="text-center">
                    @php
                        $totalPermissions = $rolePermissions->sum(function($role) {
                            return collect($role['permissions'])->sum(function($perms) {
                                return count($perms);
                            });
                        });
                    @endphp
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPermissions }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Total Permission Assignments') }}</div>
                </div>
                
                <div class="text-center">
                    @php
                        $uniqueCategories = collect();
                        $rolePermissions->each(function($role) use ($uniqueCategories) {
                            $uniqueCategories = $uniqueCategories->merge(array_keys($role['permissions']));
                        });
                        $categoriesCount = $uniqueCategories->unique()->count();
                    @endphp
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $categoriesCount }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Permission Categories') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection