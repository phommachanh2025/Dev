@extends('layouts.app')

@section('title', 'Leave Reports - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white">
                    <i class="bi bi-house mr-2"></i>Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bi bi-chevron-right text-gray-400"></i>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Reports</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <i class="bi bi-chevron-right text-gray-400"></i>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Leaves</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar2-x mr-3"></i>{{ t('Leave Reports & Analytics') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Comprehensive leave management data analysis and insights') }}
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <!-- Print Dropdown -->
            <div class="relative inline-block text-left">
                <button type="button" onclick="togglePrintDropdown()" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-printer mr-2"></i>
                    {{ t('Print Report') }}
                    <i class="bi bi-chevron-down ml-2"></i>
                </button>
                
                <div id="printDropdown" class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white dark:bg-dark-800 shadow-lg ring-1 ring-black ring-opacity-5 border border-gray-200 dark:border-dark-600">
                    <div class="py-1">
                        <button onclick="printFullReport()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-file-earmark-text mr-3"></i>
                            {{ t('Print Full Report') }}
                        </button>
                        <button onclick="printStatisticsOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-graph-up mr-3"></i>
                            {{ t('Print Statistics Only') }}
                        </button>
                        <button onclick="printLeaveListOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-calendar2-x mr-3"></i>
                            {{ t('Print Leave List Only') }}
                        </button>
                        <button onclick="printAnalyticsOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-pie-chart mr-3"></i>
                            {{ t('Print Analytics Only') }}
                        </button>
                    </div>
                </div>
            </div>

            <a href="{{ route('export.leaves') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                <i class="bi bi-download mr-2"></i>
                {{ t('Export Excel') }}
            </a>
        </div>
    </div>

    <!-- Key Statistics -->
    <div id="statistics-section" class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-speedometer2 mr-2 text-primary-600 dark:text-primary-400"></i>
                {{ t('Key Statistics') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Overview of current leave management metrics') }}
            </p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">
                <!-- Total Requests -->
                <div class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-primary-500 p-3">
                            <i class="bi bi-calendar2-check h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300">{{ t('Total Requests') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-primary-900 dark:text-primary-100">{{ number_format($stats['total_requests']) }}</p>
                    </dd>
                </div>

                <!-- Approved -->
                <div class="relative overflow-hidden rounded-lg bg-green-50 dark:bg-green-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-green-500 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-green-600 dark:text-green-300">{{ t('Approved') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-green-900 dark:text-green-100">{{ number_format($stats['approved_requests']) }}</p>
                    </dd>
                </div>

                <!-- Pending -->
                <div class="relative overflow-hidden rounded-lg bg-yellow-50 dark:bg-yellow-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-clock h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-yellow-600 dark:text-yellow-300">{{ t('Pending') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-yellow-900 dark:text-yellow-100">{{ number_format($stats['pending_requests']) }}</p>
                    </dd>
                </div>

                <!-- Rejected -->
                <div class="relative overflow-hidden rounded-lg bg-red-50 dark:bg-red-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-red-500 p-3">
                            <i class="bi bi-x-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-red-600 dark:text-red-300">{{ t('Rejected') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-red-900 dark:text-red-100">{{ number_format($stats['rejected_requests']) }}</p>
                    </dd>
                </div>

                <!-- Total Days -->
                <div class="relative overflow-hidden rounded-lg bg-purple-50 dark:bg-purple-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-purple-500 p-3">
                            <i class="bi bi-calendar-range h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-purple-600 dark:text-purple-300">{{ t('Total Days') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-purple-900 dark:text-purple-100">{{ number_format($stats['total_days_taken']) }}</p>
                    </dd>
                </div>

                <!-- This Month -->
                <div class="relative overflow-hidden rounded-lg bg-indigo-50 dark:bg-indigo-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-indigo-500 p-3">
                            <i class="bi bi-calendar-month h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-indigo-600 dark:text-indigo-300">{{ t('This Month') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-indigo-900 dark:text-indigo-100">{{ number_format($stats['current_month_requests']) }}</p>
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Dashboard -->
    <div id="analytics-section" class="print-section grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Department Leave Analysis -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-building mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Department Leave Analysis') }}
                </h3>
            </div>
            <div class="p-6">
                @foreach($departmentStats as $dept)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $dept->department }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $dept->total_requests }} requests</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($dept->approved_count / max($dept->total_requests, 1)) * 100 }}%"></div>
                            </div>
                            <span class="text-green-600">Approved: {{ $dept->approved_count }}</span>
                        </div>
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ ($dept->pending_count / max($dept->total_requests, 1)) * 100 }}%"></div>
                            </div>
                            <span class="text-yellow-600">Pending: {{ $dept->pending_count }}</span>
                        </div>
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-red-600 h-2 rounded-full" style="width: {{ ($dept->rejected_count / max($dept->total_requests, 1)) * 100 }}%"></div>
                            </div>
                            <span class="text-red-600">Rejected: {{ $dept->rejected_count }}</span>
                        </div>
                    </div>
                    <div class="mt-2 text-center">
                        <span class="text-xs text-purple-600">Total Days: {{ $dept->total_days }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Leave Type Distribution -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-tags mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Leave Type Distribution') }}
                </h3>
            </div>
            <div class="p-6">
                @foreach($leaveTypeStats as $type)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $type->leave_type }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $type->total_requests }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                        <div class="bg-primary-600 h-3 rounded-full" style="width: {{ ($type->total_requests / $leaveTypeStats->sum('total_requests')) * 100 }}%"></div>
                    </div>
                    <div class="mt-1 grid grid-cols-3 gap-2 text-xs">
                        <span class="text-green-600">Approved: {{ $type->approved_count }}</span>
                        <span class="text-purple-600">Days: {{ $type->total_days }}</span>
                        <span class="text-gray-600">Avg: {{ number_format($type->avg_days, 1) }} days</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Monthly Leave Trend -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-graph-up mr-2 text-purple-600 dark:text-purple-400"></i>
                    {{ t('Monthly Leave Trend') }}
                </h3>
            </div>
            <div class="p-6">
                @foreach($monthlyTrend as $trend)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::createFromFormat('Y-m', $trend->month)->format('M Y') }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $trend->total_requests }} requests</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 flex overflow-hidden">
                        <div class="bg-green-600 h-4" style="width: {{ ($trend->approved / max($trend->total_requests, 1)) * 100 }}%" title="Approved: {{ $trend->approved }}"></div>
                        <div class="bg-yellow-600 h-4" style="width: {{ (($trend->total_requests - $trend->approved) / max($trend->total_requests, 1)) * 100 }}%" title="Pending/Rejected: {{ $trend->total_requests - $trend->approved }}"></div>
                    </div>
                    <div class="mt-1 text-xs text-center">
                        <span class="text-purple-600">Total Days: {{ $trend->total_days }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Leave Takers -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-trophy mr-2 text-yellow-600 dark:text-yellow-400"></i>
                    {{ t('Top Leave Takers') }}
                </h3>
            </div>
            <div class="p-6">
                @foreach($topLeaveTakers->take(8) as $index => $employee)
                <div class="flex items-center mb-3 p-2 bg-gray-50 dark:bg-dark-700 rounded-lg">
                    <div class="flex-shrink-0 mr-3">
                        <img class="h-8 w-8 rounded-full" 
                             src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=f59e0b&color=fff" 
                             alt="{{ $employee->first_name }} {{ $employee->last_name }}">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $employee->job_title }} | {{ $employee->department_name }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-orange-600 dark:text-orange-400">
                            {{ $employee->total_days_taken }} days
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $employee->total_requests }} requests
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Leave Filters -->
    <div id="filters-section" class="print-section no-print bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-funnel mr-2 text-indigo-600 dark:text-indigo-400"></i>
                {{ t('Leave Filters') }}
            </h3>
        </div>
        <div class="p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div>
                    <select name="employee_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Employees') }}</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="department_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Departments') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="leave_type_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Leave Types') }}</option>
                        @foreach($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}" {{ request('leave_type_id') == $leaveType->id ? 'selected' : '' }}>
                                {{ $leaveType->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="date" name="start_date" 
                           value="{{ request('start_date') }}"
                           placeholder="{{ t('Start Date') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>

                <div>
                    <select name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ t('Pending') }}</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ t('Approved') }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ t('Rejected') }}</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        {{ t('Filter') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Leave Requests List -->
    <div id="leave-list-section" class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-list-ul mr-2 text-gray-600 dark:text-gray-400"></i>
                {{ t('Leave Requests') }} ({{ $leaves->total() }} {{ t('total') }})
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                <thead class="bg-gray-50 dark:bg-dark-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Employee') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Leave Type') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Period') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Days') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Reason') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Status') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Applied Date') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                    @forelse($leaves as $leave)
                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full" 
                                             src="https://ui-avatars.com/api/?name={{ urlencode($leave->employee->first_name . ' ' . $leave->employee->last_name) }}&background=6366f1&color=fff" 
                                             alt="{{ $leave->employee->first_name }} {{ $leave->employee->last_name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $leave->employee->first_name }} {{ $leave->employee->last_name }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $leave->employee->job_title }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $leave->employee->department->name ?? 'No Department' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300">
                                    {{ $leave->leaveType->name ?? 'Unknown' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <div>
                                    {{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-purple-600 dark:text-purple-400">
                                {{ $leave->days_requested }} {{ $leave->days_requested == 1 ? 'day' : 'days' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 max-w-xs truncate">
                                {{ $leave->reason }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if($leave->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($leave->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                                    @if($leave->status === 'approved')
                                        <i class="bi bi-check-circle mr-1"></i>
                                    @elseif($leave->status === 'pending')
                                        <i class="bi bi-clock mr-1"></i>
                                    @else
                                        <i class="bi bi-x-circle mr-1"></i>
                                    @endif
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                {{ $leave->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-x text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                {{ t('No leave requests found matching the criteria.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($leaves->hasPages())
            <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                {{ $leaves->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<style>
/* Print Styles */
@media print {
    .print-section {
        display: none !important;
    }
    
    .print-show {
        display: block !important;
    }
    
    .no-print {
        display: none !important;
    }
    
    .md\\:flex.md\\:items-center.md\\:justify-between .mt-4 {
        display: none !important;
    }
    
    nav[aria-label="Breadcrumb"] {
        display: none !important;
    }
    
    table {
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    .space-y-6 > * + * {
        margin-top: 1rem !important;
    }
    
    .print-section {
        page-break-before: auto;
        page-break-after: auto;
        page-break-inside: avoid;
    }
    
    .grid.grid-cols-1.gap-6.lg\\:grid-cols-2 {
        grid-template-columns: 1fr 1fr !important;
        gap: 1rem !important;
    }
    
    .grid.grid-cols-2.gap-5.sm\\:grid-cols-3.lg\\:grid-cols-6 {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 0.5rem !important;
    }
}

/* Dropdown styles */
#printDropdown {
    transition: opacity 0.1s ease-out, transform 0.1s ease-out;
}

#printDropdown.hidden {
    opacity: 0;
    transform: scale(0.95);
    pointer-events: none;
}

#printDropdown:not(.hidden) {
    opacity: 1;
    transform: scale(1);
}
</style>

<script>
// Toggle print dropdown
function togglePrintDropdown() {
    const dropdown = document.getElementById('printDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('printDropdown');
    const button = event.target.closest('button[onclick="togglePrintDropdown()"]');
    
    if (!dropdown.contains(event.target) && !button) {
        dropdown.classList.add('hidden');
    }
});

// Print functions
function printFullReport() {
    const sections = document.querySelectorAll('.print-section');
    sections.forEach(section => {
        section.classList.add('print-show');
    });
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        sections.forEach(section => {
            section.classList.remove('print-show');
        });
    }, 100);
}

function printStatisticsOnly() {
    resetPrintSections();
    document.getElementById('statistics-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function printLeaveListOnly() {
    resetPrintSections();
    document.getElementById('leave-list-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function printAnalyticsOnly() {
    resetPrintSections();
    document.getElementById('analytics-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function resetPrintSections() {
    const sections = document.querySelectorAll('.print-section');
    sections.forEach(section => {
        section.classList.remove('print-show');
    });
}

// Handle escape key to close dropdown
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.getElementById('printDropdown').classList.add('hidden');
    }
});
</script>
@endsection