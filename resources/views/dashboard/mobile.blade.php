@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-dark-900 dark:to-dark-800 p-4 md:p-6">
    
    <!-- Mobile Header Stats -->
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4 mb-6">
        <!-- Total Employees Card -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-600 dark:text-gray-400">Total Employees</p>
                    <p class="text-lg md:text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_employees'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Leave Requests -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-600 dark:text-gray-400">Pending Leaves</p>
                    <p class="text-lg md:text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['pending_leave_requests'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 dark:bg-yellow-900 p-2 rounded">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Present Today -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-600 dark:text-gray-400">Present Today</p>
                    <p class="text-lg md:text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['employees_present_today'] ?? 0 }}</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900 p-2 rounded">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Performance Reviews -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-600 dark:text-gray-400">Pending Reviews</p>
                    <p class="text-lg md:text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['pending_performance_reviews'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900 p-2 rounded">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Recent Employees -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Recent Hires</h3>
            <div class="space-y-3">
                @forelse ($recent_employees as $employee)
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-dark-600 rounded">
                        <div class="flex-1">
                            <p class="font-medium text-slate-900 dark:text-white text-sm">{{ $employee->full_name }}</p>
                            <p class="text-xs text-slate-600 dark:text-gray-400">{{ $employee->job_title }}</p>
                        </div>
                        <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-1 rounded">New</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-600 dark:text-gray-400">No recent hires</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Leave Requests -->
        <div class="bg-white dark:bg-dark-700 rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Leave Requests</h3>
            <div class="space-y-3">
                @forelse ($recent_leave_requests as $leave)
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-dark-600 rounded">
                        <div class="flex-1">
                            <p class="font-medium text-slate-900 dark:text-white text-sm">{{ $leave->employee->full_name ?? 'N/A' }}</p>
                            <p class="text-xs text-slate-600 dark:text-gray-400">{{ $leave->leave_type->name ?? 'Leave' }}</p>
                        </div>
                        <span class="text-xs bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-300 px-2 py-1 rounded">{{ ucfirst($leave->status) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-600 dark:text-gray-400">No pending requests</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('employees.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg text-center text-sm font-medium transition">
            + Add Employee
        </a>
        <a href="{{ route('leave-requests.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg text-center text-sm font-medium transition">
            + Leave Request
        </a>
        <a href="{{ route('attendance.dashboard') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg text-center text-sm font-medium transition">
            Attendance
        </a>
        <a href="{{ route('payroll.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg text-center text-sm font-medium transition">
            Payroll
        </a>
    </div>
</div>
@endsection
