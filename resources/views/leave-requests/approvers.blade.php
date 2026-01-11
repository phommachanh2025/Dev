@extends('layouts.app')

@section('title', 'Approval Hierarchy - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-diagram-3 mr-3 text-purple-600"></i>{{ t('Leave Request Approval Hierarchy') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Department managers and administrators who can approve leave requests') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('leave-requests.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Leave Requests') }}
            </a>
        </div>
    </div>

    <!-- Approval Steps Overview -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-arrow-repeat mr-2 text-primary-600"></i>{{ t('Approval Process Steps') }}
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Step 1 -->
                <div class="text-center p-4 border border-gray-200 dark:border-dark-600 rounded-lg">
                    <div class="w-12 h-12 mx-auto mb-3 bg-yellow-100 dark:bg-yellow-900/50 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-check text-xl text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ t('Step 1: Manager Approval') }}</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ t('Department manager reviews and approves') }}</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center p-4 border border-gray-200 dark:border-dark-600 rounded-lg">
                    <div class="w-12 h-12 mx-auto mb-3 bg-primary-100 dark:bg-primary-900/50 rounded-full flex items-center justify-center">
                        <i class="bi bi-shield-check text-xl text-primary-600 dark:text-primary-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ t('Step 2: Admin Approval') }}</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ t('HR/Admin gives final approval') }}</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center p-4 border border-gray-200 dark:border-dark-600 rounded-lg">
                    <div class="w-12 h-12 mx-auto mb-3 bg-green-100 dark:bg-green-900/50 rounded-full flex items-center justify-center">
                        <i class="bi bi-check-circle text-xl text-green-600 dark:text-green-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ t('Step 3: Approved') }}</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ t('Leave request is fully approved') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- HR Special Approver -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-person-badge mr-2 text-purple-600"></i>{{ t('HR Manager (Cross-Department Step 1 Approver)') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('HR Manager can approve Step 1 for ANY department, but cannot give final approval') }}
            </p>
        </div>
        <div class="p-6">
            @php
                $hrUser = \App\Models\User::where('email', 'hr@laodevtech.com')->first();
            @endphp
            @if($hrUser && $hrUser->employee)
                <div class="border border-purple-200 dark:border-purple-700 rounded-lg p-4 bg-purple-50 dark:bg-purple-900/20">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full border-2 border-purple-300" 
                                 src="https://ui-avatars.com/api/?name={{ urlencode($hrUser->employee->first_name . ' ' . $hrUser->employee->last_name) }}&background=8b5cf6&color=fff" 
                                 alt="{{ $hrUser->employee->first_name }} {{ $hrUser->employee->last_name }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $hrUser->employee->first_name }} {{ $hrUser->employee->last_name }}
                            </h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $hrUser->email }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $hrUser->employee->job_title }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300">
                                    <i class="bi bi-check-circle mr-1"></i>
                                    {{ t('Step 1: Can approve ANY department') }}
                                </span>
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300">
                                    <i class="bi bi-x-circle mr-1"></i>
                                    {{ t('Step 2: Cannot give final approval') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Department Managers -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-building mr-2 text-green-600"></i>{{ t('Department Managers (Step 1 Approvers)') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('These managers can approve leave requests from their department employees only') }}
            </p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($departments as $department)
                    <div class="border border-gray-200 dark:border-dark-600 rounded-lg p-4">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/50 rounded-full flex items-center justify-center">
                                    <i class="bi bi-building text-primary-600 dark:text-primary-400"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                    {{ $department->name }}
                                </h4>
                                @if($department->manager)
                                    <div class="mt-2 flex items-center space-x-2">
                                        <img class="h-6 w-6 rounded-full" 
                                             src="https://ui-avatars.com/api/?name={{ urlencode($department->manager->first_name . ' ' . $department->manager->last_name) }}&background=10b981&color=fff&size=24" 
                                             alt="{{ $department->manager->first_name }} {{ $department->manager->last_name }}">
                                        <div>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">
                                                {{ $department->manager->first_name }} {{ $department->manager->last_name }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $department->manager->user->email }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $department->manager->job_title }}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Employee Count -->
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300">
                                            <i class="bi bi-people mr-1"></i>
                                            {{ $department->employees_count }} {{ t('employees') }}
                                        </span>
                                    </div>
                                @else
                                    <div class="mt-2 flex items-center space-x-2 text-red-600 dark:text-red-400">
                                        <i class="bi bi-exclamation-triangle text-sm"></i>
                                        <span class="text-sm">{{ t('No manager assigned') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Admin Approvers -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-shield-check mr-2 text-red-600"></i>{{ t('System Administrator (Final Step 2 Approver)') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Primary system administrator who gives final approval for all leave requests') }}
            </p>
        </div>
        <div class="p-6">
            @php
                $adminUser = \App\Models\User::where('email', 'admin@laodevtech.com')->first();
            @endphp
            @if($adminUser && $adminUser->employee)
                <div class="border border-red-200 dark:border-red-700 rounded-lg p-4 bg-red-50 dark:bg-red-900/20">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            <img class="h-12 w-12 rounded-full border-2 border-red-300" 
                                 src="https://ui-avatars.com/api/?name={{ urlencode($adminUser->employee->first_name . ' ' . $adminUser->employee->last_name) }}&background=ef4444&color=fff" 
                                 alt="{{ $adminUser->employee->first_name }} {{ $adminUser->employee->last_name }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $adminUser->employee->first_name }} {{ $adminUser->employee->last_name }}
                            </h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $adminUser->email }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $adminUser->employee->job_title }}</p>
                            <div class="mt-2">
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300">
                                    <i class="bi bi-person-badge-fill mr-1"></i>
                                    {{ t('Primary System Administrator') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-graph-up mr-2 text-indigo-600"></i>{{ t('System Statistics') }}
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['departments_with_managers'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ t('Departments with Managers') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ $stats['total_managers'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ t('Department Managers') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['total_admins'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ t('System Admins') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['total_employees'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ t('Total Employees') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection