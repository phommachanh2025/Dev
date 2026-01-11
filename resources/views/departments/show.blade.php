@extends('layouts.app')

@section('title', 'Department Details - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-3"></i>{{ $department->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Department details and organizational information') }}
                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <a href="{{ route('departments.edit', $department) }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                    <i class="bi bi-pencil mr-2"></i>
                    {{ t('Edit Department') }}
                </a>
                <a href="{{ route('departments.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Departments') }}
                </a>
            </div>
        </div>

        <!-- Department Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-building mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Department Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Basic department details and identification') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-building mr-1"></i>
                            {{ t('Department Name') }}
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">{{ $department->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-geo-alt mr-1"></i>
                            {{ t('Location') }}
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $department->location ?? t('Not specified') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-toggle-on mr-1"></i>
                            {{ t('Status') }}
                        </label>
                        <span
                            class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                            {{ $department->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300' }}">
                            {{ $department->is_active ? t('Active') : t('Inactive') }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-people-fill mr-1"></i>
                            {{ t('Total Employees') }}
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                            {{ $department->employees->count() }}</p>
                    </div>
                </div>

                @if ($department->description)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-card-text mr-1"></i>
                            {{ t('Description') }}
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $department->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Organizational Structure -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-diagram-3 mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Organizational Structure') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Department hierarchy and management structure') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-diagram-3 mr-1"></i>
                            {{ t('Parent Department') }}
                        </label>
                        @if ($department->parentDepartment)
                            <a href="{{ route('departments.show', $department->parentDepartment) }}"
                                class="mt-1 text-sm text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                                {{ $department->parentDepartment->name }}
                            </a>
                        @else
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ t('Top Level Department') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-person-circle mr-1"></i>
                            {{ t('Department Manager') }}
                        </label>
                        @if ($department->manager)
                            <a href="{{ route('employees.show', $department->manager) }}"
                                class="mt-1 text-sm text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">

                                {{ $department->manager->first_name }} {{ $department->manager->last_name }}
                            </a>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $department->manager->job_title }}</p>
                        @else
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ t('No manager assigned') }}</p>
                        @endif
                    </div>
                </div>

                @if ($department->subDepartments->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            {{ t('Sub Departments') }} ({{ $department->subDepartments->count() }})
                        </label>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($department->subDepartments as $subDept)
                                <div class="border border-gray-200 dark:border-dark-600 rounded-lg p-3">
                                    <a href="{{ route('departments.show', $subDept) }}"
                                        class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                                        {{ $subDept->name }}
                                    </a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $subDept->employees->count() }}
                                        employees</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Financial Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-currency-dollar mr-2 text-purple-600 dark:text-purple-400"></i>
                    {{ t('Financial Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Budget and financial planning for the department') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-wallet2 mr-1"></i>
                            {{ t('Annual Budget') }}
                        </label>
                        @if ($department->budget)
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                {{ number_format($department->budget, 2) }} LAK
                            </p>
                        @else
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ t('No budget assigned') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="bi bi-calculator mr-1"></i>
                            {{ t('Total Budget (with Sub-departments)') }}
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                            {{ number_format($department->total_budget, 2) }} LAK
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Employees -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-people mr-2 text-indigo-600 dark:text-indigo-400"></i>
                    {{ t('Department Employees') }} ({{ $department->employees->count() }})
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('List of employees in this department') }}
                </p>
            </div>
            <div class="p-6">
                @if ($department->employees->count() > 0)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($department->employees as $employee)
                            <div class="border border-gray-200 dark:border-dark-600 rounded-lg p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full"
                                            src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=c2410c&color=fff"
                                            alt="{{ $employee->first_name }} {{ $employee->last_name }}">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('employees.show', $employee) }}"
                                            class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                                            {{ $employee->first_name }} {{ $employee->last_name }}
                                        </a>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $employee->job_title }}</p>
                                        <span
                                            class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium mt-1
                                        {{ $employee->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300' }}">
                                            {{ ucfirst($employee->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="bi bi-people text-4xl text-gray-300 dark:text-gray-600 mb-4 block"></i>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ t('No employees assigned to this department') }}</p>
                        <a href="{{ route('employees.create') }}"
                            class="mt-2 inline-flex items-center text-sm text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                            <i class="bi bi-plus mr-1"></i>
                            {{ t('Add Employee') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Positions in Department -->
        @if (isset($department->positions) && $department->positions->count() > 0)
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-briefcase mr-2 text-orange-600 dark:text-orange-400"></i>
                        {{ t('Available Positions') }} ({{ $department->positions->count() }})
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Job positions available in this department') }}
                    </p>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($department->positions as $position)
                            <div class="border border-gray-200 dark:border-dark-600 rounded-lg p-3">
                                <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $position->title }}
                                </h4>
                                @if ($position->description)
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ Str::limit($position->description, 100) }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
