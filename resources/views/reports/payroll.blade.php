@extends('layouts.app')
@section('title', 'Payroll Reports - HRM Laos Management')
@section('content')
    <div class="space-y-6">
        <!-- Breadcrumb -->
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}"
                        class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">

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
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Payroll</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-cash-stack mr-3"></i>{{ t('Payroll Reports & Analytics') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Comprehensive payroll data analysis and salary insights') }}
                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <!-- Print Dropdown -->
                <div class="relative inline-block text-left">
                    <button type="button" onclick="togglePrintDropdown()"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                        <i class="bi bi-printer mr-2"></i>
                        {{ t('Print Report') }}
                        <i class="bi bi-chevron-down ml-2"></i>
                    </button>

                    <div id="printDropdown"
                        class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white dark:bg-dark-800 shadow-lg ring-1 ring-black ring-opacity-5 border border-gray-200 dark:border-dark-600">
                        <div class="py-1">
                            <button onclick="printFullReport()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-file-earmark-text mr-3"></i>
                                {{ t('Print Full Report') }}
                            </button>
                            <button onclick="printStatisticsOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-graph-up mr-3"></i>
                                {{ t('Print Dashboard Summary') }}
                            </button>
                            <button onclick="printPayrollListOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-table mr-3"></i>
                                {{ t('Print Payroll List Only') }}
                            </button>
                            <button onclick="printAnalyticsOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-pie-chart mr-3"></i>
                                {{ t('Print Analytics Only') }}
                            </button>
                        </div>
                    </div>
                </div>

                <a href="{{ route('export.payroll') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    <i class="bi bi-download mr-2"></i>
                    {{ t('Export Excel') }}
                </a>

                <a href="{{ route('export.top-earners-pdf') }}"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                    <i class="bi bi-file-earmark-pdf mr-2"></i>
                    {{ t('Top Earners PDF') }}
                </a>
            </div>
        </div>

        <!-- Dashboard Summary -->
        <div id="statistics-section"
            class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-speedometer2 mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Dashboard Summary') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Overview of payroll metrics and financial summaries') }}
                </p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
                    <!-- Total Records -->
                    <div
                        class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-primary-500 p-3">
                                <i class="bi bi-receipt h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300">
                                {{ t('Total Records') }}</p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-primary-900 dark:text-primary-100">
                                {{ number_format($stats['total_records']) }}</p>
                        </dd>
                    </div>

                    <!-- Total Gross Salary -->
                    <div class="relative overflow-hidden rounded-lg bg-green-50 dark:bg-green-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-green-500 p-3">
                                <i class="bi bi-cash-coin h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-green-600 dark:text-green-300">
                                {{ t('Total Gross') }}</p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-lg font-semibold text-green-900 dark:text-green-100">
                                {{ number_format($stats['total_gross_salary']) }} LAK</p>
                        </dd>
                    </div>

                    <!-- Total Net Salary -->
                    <div class="relative overflow-hidden rounded-lg bg-purple-50 dark:bg-purple-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-purple-500 p-3">
                                <i class="bi bi-wallet2 h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-purple-600 dark:text-purple-300">
                                {{ t('Total Net Pay') }}</p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-lg font-semibold text-purple-900 dark:text-purple-100">
                                {{ number_format($stats['total_net_salary']) }} LAK</p>
                        </dd>
                    </div>

                    <!-- Total Deductions -->
                    <div class="relative overflow-hidden rounded-lg bg-red-50 dark:bg-red-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-red-500 p-3">
                                <i class="bi bi-dash-circle h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-red-600 dark:text-red-300">
                                {{ t('Total Deductions') }}</p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-lg font-semibold text-red-900 dark:text-red-100">
                                {{ number_format($stats['total_deductions']) }} LAK</p>
                        </dd>
                    </div>

                    <!-- Average Salary -->
                    <div class="relative overflow-hidden rounded-lg bg-indigo-50 dark:bg-indigo-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-indigo-500 p-3">
                                <i class="bi bi-calculator h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-indigo-600 dark:text-indigo-300">
                                {{ t('Average Salary') }}</p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-lg font-semibold text-indigo-900 dark:text-indigo-100">
                                {{ number_format($stats['average_salary']) }} LAK</p>
                        </dd>
                    </div>
                </div>

                <!-- Status Summary -->
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ t('Paid') }}</p>
                                <p class="text-2xl font-bold text-green-900 dark:text-green-100">
                                    {{ number_format($stats['paid_count']) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock text-yellow-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">{{ t('Approved') }}</p>
                                <p class="text-2xl font-bold text-yellow-900 dark:text-yellow-100">
                                    {{ number_format($stats['approved_count']) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 dark:bg-gray-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-file-earmark text-gray-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ t('Draft') }}</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                    {{ number_format($stats['pending_count']) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Dashboard -->
        <div id="analytics-section" class="print-section grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Department Payroll -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-building mr-2 text-green-600 dark:text-green-400"></i>
                        {{ t('Department Payroll Distribution') }}
                    </h3>
                </div>
                <div class="p-6">
                    @foreach ($departmentStats as $dept)
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $dept->department }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $dept->total_payrolls }}
                                    records</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Total Net:</p>
                                    <p class="text-sm font-semibold text-green-600 dark:text-green-400">
                                        {{ number_format($dept->total_net) }} LAK</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Average:</p>
                                    <p class="text-sm font-semibold text-primary-600 dark:text-primary-400">
                                        {{ number_format($dept->avg_net) }} LAK</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Monthly Trend -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-graph-up mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Monthly Payroll Trend') }}
                    </h3>
                </div>
                <div class="p-6">
                    @foreach ($monthlyTrend as $trend)
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::createFromFormat('Y-m', $trend->month)->format('M Y') }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $trend->total_payrolls }}
                                    payrolls</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <span class="text-green-600">Net: {{ number_format($trend->net_total / 1000000, 1) }}M
                                        LAK</span>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full"
                                            style="width: {{ ($trend->net_total / $monthlyTrend->max('net_total')) * 100 }}%">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-primary-600">Gross:
                                        {{ number_format($trend->gross_total / 1000000, 1) }}M LAK</span>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-primary-600 h-2 rounded-full"
                                            style="width: {{ ($trend->gross_total / $monthlyTrend->max('gross_total')) * 100 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Earners -->
            <div
                class="lg:col-span-2 bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-trophy mr-2 text-yellow-600 dark:text-yellow-400"></i>
                        {{ t('Top Earners') }}
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        @foreach ($topEarners->take(10) as $earner)
                            <div class="text-center p-4 bg-gray-50 dark:bg-dark-700 rounded-lg">
                                <div class="h-12 w-12 mx-auto mb-2">
                                    <img class="h-12 w-12 rounded-full"
                                        src="https://ui-avatars.com/api/?name={{ urlencode($earner->first_name . ' ' . $earner->last_name) }}&background=10b981&color=fff"
                                        alt="{{ $earner->first_name }} {{ $earner->last_name }}">
                                </div>
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $earner->first_name }} {{ $earner->last_name }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $earner->job_title }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $earner->department }}
                                </div>
                                <div class="mt-2">
                                    <div class="text-lg font-bold text-green-600 dark:text-green-400">
                                        {{ number_format($earner->highest_salary / 1000000, 1) }}M LAK
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        Avg: {{ number_format($earner->avg_salary / 1000000, 1) }}M LAK
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-credit-card mr-2 text-purple-600 dark:text-purple-400"></i>
                        {{ t('Payment Methods') }}
                    </h3>
                </div>
                <div class="p-6">
                    @foreach ($paymentMethodStats as $method)
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}
                            </span>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400 mr-2">{{ $method->count }}</span>
                                <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-purple-600 h-2 rounded-full"
                                        style="width: {{ ($method->count / $paymentMethodStats->sum('count')) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Payroll Filters -->
        <div id="filters-section"
            class="print-section no-print bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-funnel mr-2 text-indigo-600 dark:text-indigo-400"></i>
                    {{ t('Payroll Filters') }}
                </h3>
            </div>
            <div class="p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    <div>
                        <select name="employee_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All Employees') }}</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <select name="department_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All Departments') }}</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <input type="date" name="pay_period_start" value="{{ request('pay_period_start') }}"
                            placeholder="{{ t('Period Start') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <div>
                        <input type="date" name="pay_period_end" value="{{ request('pay_period_end') }}"
                            placeholder="{{ t('Period End') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <div>
                        <select name="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All Status') }}</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                {{ t('Draft') }}</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                {{ t('Approved') }}</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
                                {{ t('Paid') }}</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            <i class="bi bi-search mr-2"></i>
                            {{ t('Filter') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Payroll Table -->
        <div id="payroll-list-section"
            class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-table mr-2 text-gray-600 dark:text-gray-400"></i>
                    {{ t('Payroll Records') }} ({{ $payrolls->total() }} {{ t('total') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                    <thead class="bg-gray-50 dark:bg-dark-900">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Employee') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Period') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Basic Salary') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Overtime/Bonus') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Deductions') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Net Pay') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Status') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Payment') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($payrolls as $payroll)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name={{ urlencode($payroll->employee->first_name . ' ' . $payroll->employee->last_name) }}&background=c2410c&color=fff"
                                                alt="{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $payroll->employee->job_title }} |
                                                {{ $payroll->employee->employee_code }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $payroll->employee->department->name ?? 'No Department' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ \Carbon\Carbon::parse($payroll->pay_period_start)->format('M d') }} -
                                    {{ \Carbon\Carbon::parse($payroll->pay_period_end)->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ number_format($payroll->basic_salary) }} LAK
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    @if ($payroll->overtime_amount > 0 || $payroll->bonus_amount > 0)
                                        <div class="text-xs">
                                            @if ($payroll->overtime_amount > 0)
                                                <div class="text-primary-600">OT:
                                                    {{ number_format($payroll->overtime_amount) }}</div>
                                            @endif
                                            @if ($payroll->bonus_amount > 0)
                                                <div class="text-green-600">Bonus:
                                                    {{ number_format($payroll->bonus_amount) }}</div>
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 dark:text-red-400">
                                    {{ number_format($payroll->total_deductions) }} LAK
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600 dark:text-green-400">
                                    {{ number_format($payroll->net_salary) }} LAK
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($payroll->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($payroll->status === 'approved') bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 @endif">
                                        @if ($payroll->status === 'paid')
                                            <i class="bi bi-check-circle mr-1"></i>
                                        @elseif($payroll->status === 'approved')
                                            <i class="bi bi-clock mr-1"></i>
                                        @else
                                            <i class="bi bi-file-earmark mr-1"></i>
                                        @endif
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <div>
                                        <span
                                            class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $payroll->payment_method)) }}</span>
                                        @if ($payroll->payment_date)
                                            <div class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($payroll->payment_date)->format('M d, Y') }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-inbox text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    {{ t('No payroll records found matching the criteria.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payrolls->hasPages())
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    {{ $payrolls->appends(request()->query())->links() }}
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

            /* Hide breadcrumb when printing */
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

            .space-y-6>*+* {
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

            .grid.grid-cols-2.gap-5.sm\\:grid-cols-3.lg\\:grid-cols-5 {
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

        function printPayrollListOnly() {
            resetPrintSections();
            document.getElementById('payroll-list-section').classList.add('print-show');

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
