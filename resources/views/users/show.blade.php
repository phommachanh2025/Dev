@extends('layouts.app')

@section('title', t('User Details'))

@section('content')
<div class="space-y-6">
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-person-circle text-primary-600 mr-3"></i>
                {{ t('User Details') }}: {{ $user->full_name }}
            </h2>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Users') }}
            </a>
            @can('edit_users')
            <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                <i class="bi bi-pencil mr-2"></i>
                {{ t('Edit User') }}
            </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main User Information -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                <!-- Header with Avatar -->
                <div class="bg-gradient-to-r from-primary-500 to-purple-600 px-6 py-8">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-20 w-20 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">
                                    {{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}
                                </span>
                            </div>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-white">{{ $user->full_name }}</h3>
                            <p class="text-primary-100">{{ $user->email }}</p>
                            <div class="mt-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    @if($user->is_active) bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $user->is_active ? t('Active') : t('Inactive') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Details -->
                <div class="px-6 py-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-person mr-1 text-primary-600"></i>
                                {{ t('First Name') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->first_name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-person mr-1 text-primary-600"></i>
                                {{ t('Last Name') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->last_name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-envelope mr-1 text-primary-600"></i>
                                {{ t('Email') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                <a href="mailto:{{ $user->email }}" class="text-primary-600 hover:text-primary-500">{{ $user->email }}</a>
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-telephone mr-1 text-primary-600"></i>
                                {{ t('Phone') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->phone ?: t('Not provided') }}</p>
                        </div>
                        
                        @if($user->employee_id)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-card-text mr-1 text-primary-600"></i>
                                {{ t('Employee ID') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->employee_id }}</p>
                        </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-shield-check mr-1 text-primary-600"></i>
                                {{ t('Role') }}
                            </label>
                            <p class="mt-1">
                                @if($user->roles->count() > 0)
                                    @foreach($user->roles as $role)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($role->name === 'admin') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                            @elseif($role->name === 'hr_manager') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                            @elseif($role->name === 'hr_staff') bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200
                                            @elseif($role->name === 'manager') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                            @elseif($role->name === 'employee') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">{{ t('No role assigned') }}</span>
                                @endif
                            </p>
                        </div>
                        
                        @if($user->commission_rate)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-percent mr-1 text-primary-600"></i>
                                {{ t('Commission Rate') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->commission_rate }}%</p>
                        </div>
                        @endif
                        
                        @if($user->hire_date)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-event mr-1 text-primary-600"></i>
                                {{ t('Hire Date') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($user->hire_date)->format('M d, Y') }}</p>
                        </div>
                        @endif
                        
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-geo-alt mr-1 text-primary-600"></i>
                                {{ t('Address') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->address ?: t('Not provided') }}</p>
                        </div>
                        
                        @if($user->notes)
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-journal-text mr-1 text-primary-600"></i>
                                {{ t('Notes') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->notes }}</p>
                        </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-plus mr-1 text-primary-600"></i>
                                {{ t('Created At') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->created_at->format('M d, Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                <i class="bi bi-arrow-repeat mr-1 text-primary-600"></i>
                                {{ t('Last Updated') }}
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Security & Additional Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Security Info Card -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        <i class="bi bi-shield-lock text-primary-600 mr-2"></i>
                        {{ t('Security Information') }}
                    </h3>
                </div>
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Account Security') }}</label>
                        <div class="mt-1">
                            @if($user->must_change_password ?? false)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    {{ t('Must Change Password') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ t('Password OK') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Failed Login Attempts') }}</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ ($user->failed_login_attempts ?? 0) > 0 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' }}">
                                {{ $user->failed_login_attempts ?? 0 }}
                            </span>
                        </div>
                    </div>

                    @if($user->locked_until ?? false)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Account Locked Until') }}</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                {{ \Carbon\Carbon::parse($user->locked_until)->format('M d, Y H:i') }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Two-Factor Authentication') }}</label>
                        <div class="mt-1">
                            @if($user->two_factor_enabled ?? false)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ t('Enabled') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200">
                                    {{ t('Disabled') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($user->password_changed_at ?? false)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Password Last Changed') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($user->password_changed_at)->format('M d, Y') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Permissions Card -->
            @if($user->roles->count() > 0)
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        <i class="bi bi-key text-primary-600 mr-2"></i>
                        {{ t('Roles & Permissions') }}
                    </h3>
                </div>
                <div class="px-6 py-4 space-y-4">
                    @foreach($user->roles as $role)
                    <div>
                        <h4 class="text-sm font-medium text-primary-600 dark:text-primary-400 mb-2">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</h4>
                        @if($role->permissions->count() > 0)
                            <div class="space-y-1">
                                @foreach($role->permissions as $permission)
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <i class="bi bi-check-circle-fill text-green-500 mr-2"></i>
                                    {{ str_replace('_', ' ', ucfirst($permission->name)) }}
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('No permissions assigned') }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Associated Employee -->
            @if($user->employee)
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        <i class="bi bi-person-badge text-primary-600 mr-2"></i>
                        {{ t('Employee Information') }}
                    </h3>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Employee Code') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->employee->employee_code }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Department') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->employee->department->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Job Title') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->employee->job_title ?? 'N/A' }}</p>
                    </div>
                    <div class="pt-3">
                        <a href="{{ route('employees.show', $user->employee) }}" class="inline-flex items-center px-3 py-2 border border-primary-300 shadow-sm text-sm font-medium rounded-md text-primary-600 bg-white hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-primary-400 dark:border-primary-600 dark:hover:bg-gray-600">
                            <i class="bi bi-eye mr-2"></i>
                            {{ t('View Employee Details') }}
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

