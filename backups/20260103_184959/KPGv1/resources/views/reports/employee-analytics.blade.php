@extends('layouts.app')

@section('title', 'Employee Analytics Dashboard - HRM Laos Management')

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
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Employee Analytics</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-graph-up mr-3 text-primary-600"></i>{{ t('Employee Analytics Dashboard') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Comprehensive employee data visualization and analysis') }}
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <button onclick="printDashboard()" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-printer mr-2"></i>
                {{ t('Print Dashboard') }}
            </button>
            <a href="{{ route('export.employees') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                <i class="bi bi-download mr-2"></i>
                {{ t('Export Data') }}
            </a>
        </div>
    </div>

    <!-- Key Metrics Summary -->
    <div class="grid grid-cols-2 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
            <dt>
                <div class="absolute rounded-md bg-primary-500 p-3">
                    <i class="bi bi-people h-6 w-6 text-white"></i>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300">{{ t('Total Employees') }}</p>
            </dt>
            <dd class="ml-16 flex items-baseline">
                <p class="text-2xl font-semibold text-primary-900 dark:text-primary-100">{{ number_format($stats['total_employees']) }}</p>
            </dd>
        </div>

        <div class="relative overflow-hidden rounded-lg bg-green-50 dark:bg-green-900/20 px-4 py-5 shadow-sm">
            <dt>
                <div class="absolute rounded-md bg-green-500 p-3">
                    <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-green-600 dark:text-green-300">{{ t('Active Employees') }}</p>
            </dt>
            <dd class="ml-16 flex items-baseline">
                <p class="text-2xl font-semibold text-green-900 dark:text-green-100">{{ number_format($stats['active_employees']) }}</p>
            </dd>
        </div>

        <div class="relative overflow-hidden rounded-lg bg-purple-50 dark:bg-purple-900/20 px-4 py-5 shadow-sm">
            <dt>
                <div class="absolute rounded-md bg-purple-500 p-3">
                    <i class="bi bi-currency-dollar h-6 w-6 text-white"></i>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-purple-600 dark:text-purple-300">{{ t('Avg Salary') }}</p>
            </dt>
            <dd class="ml-16 flex items-baseline">
                <p class="text-2xl font-semibold text-purple-900 dark:text-purple-100">{{ number_format($stats['average_salary']) }} ₭</p>
            </dd>
        </div>

        <div class="relative overflow-hidden rounded-lg bg-orange-50 dark:bg-orange-900/20 px-4 py-5 shadow-sm">
            <dt>
                <div class="absolute rounded-md bg-orange-500 p-3">
                    <i class="bi bi-calendar-plus h-6 w-6 text-white"></i>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-orange-600 dark:text-orange-300">{{ t('New Hires') }}</p>
            </dt>
            <dd class="ml-16 flex items-baseline">
                <p class="text-2xl font-semibold text-orange-900 dark:text-orange-100">{{ number_format($stats['new_hires_this_month']) }}</p>
                <span class="ml-2 text-sm text-orange-600">{{ t('this month') }}</span>
            </dd>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Department Distribution Pie Chart -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-pie-chart mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Employee Distribution by Department') }}
                </h3>
            </div>
            <div class="p-6">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="departmentPieChart"></canvas>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    @foreach($departmentStats as $index => $dept)
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $chartColors[$index % count($chartColors)] }}"></div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $dept->department }} ({{ $dept->count }})</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Age Distribution Pie Chart -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-pie-chart-fill mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Age Distribution') }}
                </h3>
            </div>
            <div class="p-6">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="agePieChart"></canvas>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    @foreach($ageStats as $index => $age)
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $chartColors[($index + 2) % count($chartColors)] }}"></div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $age->age_group }} ({{ $age->count }})</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Department Comparison Bar Chart -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-bar-chart mr-2 text-purple-600 dark:text-purple-400"></i>
                    {{ t('Department Employee Count') }}
                </h3>
            </div>
            <div class="p-6">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="departmentBarChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Hiring Trend Bar Chart -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-graph-up mr-2 text-orange-600 dark:text-orange-400"></i>
                    {{ t('Hiring Trend (Last 12 Months)') }}
                </h3>
            </div>
            <div class="p-6">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="hiringTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Details Table -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-table mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Employee Details') }}
                </h3>
                <div class="flex space-x-2">
                    <select id="departmentFilter" class="px-3 py-1 border border-gray-300 dark:border-dark-600 rounded-md text-sm">
                        <option value="">{{ t('All Departments') }}</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" id="searchEmployee" placeholder="{{ t('Search employees...') }}" class="px-3 py-1 border border-gray-300 dark:border-dark-600 rounded-md text-sm">
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table id="employeeTable" class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                <thead class="bg-gray-50 dark:bg-dark-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Employee') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Department') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Job Title') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Salary') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Hire Date') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ t('Status') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                    @foreach($employees as $employee)
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <img class="h-10 w-10 rounded-full" 
                                         src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=c2410c&color=fff" 
                                         alt="{{ $employee->first_name }} {{ $employee->last_name }}">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $employee->employee_code }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                            {{ $employee->department->name ?? 'No Department' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                            {{ $employee->job_title }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600 dark:text-green-400">
                            {{ number_format($employee->salary_amount) }} ₭
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                            {{ \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                @if($employee->status === 'active') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                @elseif($employee->status === 'inactive') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Salary Analysis -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Salary Statistics -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-cash-stack mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Salary Statistics') }}
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Minimum Salary') }}</span>
                    <span class="font-semibold text-red-600">{{ number_format($salaryStats['min_salary']) }} ₭</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Maximum Salary') }}</span>
                    <span class="font-semibold text-green-600">{{ number_format($salaryStats['max_salary']) }} ₭</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Average Salary') }}</span>
                    <span class="font-semibold text-primary-600">{{ number_format($salaryStats['avg_salary']) }} ₭</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Median Salary') }}</span>
                    <span class="font-semibold text-purple-600">{{ number_format($salaryStats['median_salary']) }} ₭</span>
                </div>
            </div>
        </div>

        <!-- Job Title Distribution -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-briefcase mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Job Title Distribution') }}
                </h3>
            </div>
            <div class="p-6">
                @foreach($jobTitleStats as $job)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $job->job_title }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $job->count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-primary-600 h-2 rounded-full" style="width: {{ ($job->count / $jobTitleStats->sum('count')) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Gender Distribution -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-people-fill mr-2 text-pink-600 dark:text-pink-400"></i>
                    {{ t('Gender Distribution') }}
                </h3>
            </div>
            <div class="p-6">
                <div style="position: relative; height: 200px; width: 100%;">
                    <canvas id="genderPieChart"></canvas>
                </div>
                <div class="mt-4 space-y-2">
                    @foreach($genderStats as $index => $gender)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $index === 0 ? '#3B82F6' : '#EF4444' }}"></div>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ ucfirst($gender->gender) }}</span>
                        </div>
                        <span class="text-sm font-semibold">{{ $gender->count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    nav[aria-label="Breadcrumb"] {
        display: none !important;
    }
    
    .md\:flex.md\:items-center.md\:justify-between .mt-4 {
        display: none !important;
    }
    
    .grid {
        page-break-inside: avoid;
    }
    
    .space-y-6 > * + * {
        margin-top: 1rem !important;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data from PHP
const chartData = {
    departments: @json($departmentStats),
    ages: @json($ageStats),
    hiring: @json($hiringTrend),
    genders: @json($genderStats),
    colors: @json($chartColors)
};

console.log('Chart Data:', chartData); // Debug log

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all charts
    initDepartmentPieChart();
    initAgePieChart();
    initDepartmentBarChart();
    initHiringTrendChart();
    initGenderPieChart();
    
    // Initialize table filtering
    initTableFiltering();
});

function initDepartmentPieChart() {
    const ctx = document.getElementById('departmentPieChart');
    if (!ctx || !chartData.departments || chartData.departments.length === 0) {
        console.log('No department data available');
        return;
    }
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: chartData.departments.map(d => d.department),
            datasets: [{
                data: chartData.departments.map(d => parseInt(d.count)),
                backgroundColor: chartData.colors.slice(0, chartData.departments.length),
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function initAgePieChart() {
    const ctx = document.getElementById('agePieChart');
    if (!ctx || !chartData.ages || chartData.ages.length === 0) {
        console.log('No age data available');
        return;
    }
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: chartData.ages.map(a => a.age_group),
            datasets: [{
                data: chartData.ages.map(a => parseInt(a.count)),
                backgroundColor: chartData.colors.slice(2, 2 + chartData.ages.length),
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function initDepartmentBarChart() {
    const ctx = document.getElementById('departmentBarChart');
    if (!ctx || !chartData.departments || chartData.departments.length === 0) {
        console.log('No department data for bar chart');
        return;
    }
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.departments.map(d => d.department),
            datasets: [{
                label: 'Employee Count',
                data: chartData.departments.map(d => parseInt(d.count)),
                backgroundColor: '#3B82F6',
                borderColor: '#1D4ED8',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

function initHiringTrendChart() {
    const ctx = document.getElementById('hiringTrendChart');
    if (!ctx || !chartData.hiring || chartData.hiring.length === 0) {
        console.log('No hiring data available');
        return;
    }
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.hiring.map(h => {
                if (h.year && h.month) {
                    const date = new Date(h.year, h.month - 1);
                    return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }
                return 'Unknown';
            }),
            datasets: [{
                label: 'New Hires',
                data: chartData.hiring.map(h => parseInt(h.count)),
                backgroundColor: '#F59E0B',
                borderColor: '#D97706',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

function initGenderPieChart() {
    const ctx = document.getElementById('genderPieChart');
    if (!ctx || !chartData.genders || chartData.genders.length === 0) {
        console.log('No gender data available');
        return;
    }
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: chartData.genders.map(g => g.gender.charAt(0).toUpperCase() + g.gender.slice(1)),
            datasets: [{
                data: chartData.genders.map(g => parseInt(g.count)),
                backgroundColor: ['#3B82F6', '#EF4444', '#10B981'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function initTableFiltering() {
    const deptFilter = document.getElementById('departmentFilter');
    const searchInput = document.getElementById('searchEmployee');
    
    if (deptFilter) deptFilter.addEventListener('change', filterTable);
    if (searchInput) searchInput.addEventListener('input', filterTable);
}

function filterTable() {
    const deptFilter = document.getElementById('departmentFilter');
    const searchInput = document.getElementById('searchEmployee');
    const table = document.getElementById('employeeTable');
    
    if (!deptFilter || !searchInput || !table) return;
    
    const deptValue = deptFilter.value.toLowerCase();
    const searchValue = searchInput.value.toLowerCase();
    const tbody = table.getElementsByTagName('tbody')[0];
    
    if (!tbody) return;
    
    const rows = tbody.getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        if (cells.length >= 2) {
            const nameText = cells[0].textContent.toLowerCase();
            const deptText = cells[1].textContent.toLowerCase();
            
            const nameMatch = searchValue === '' || nameText.includes(searchValue);
            const deptMatch = deptValue === '' || deptText.includes(deptValue);
            
            rows[i].style.display = nameMatch && deptMatch ? '' : 'none';
        }
    }
}

function printDashboard() {
    window.print();
}
</script>
@endsection