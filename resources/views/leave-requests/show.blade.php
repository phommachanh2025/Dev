@extends('layouts.app')

@section('title', 'Leave Request Details - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar-event mr-3"></i>{{ t('Leave Request Details') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('View complete leave request information and status') }}
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            @if($leaveRequest->approval_status !== 'approved' && $leaveRequest->approval_status !== 'rejected')
                @if($leaveRequest->employee_id === auth()->user()->employee->id)
                    <a href="{{ route('leave-requests.edit', $leaveRequest) }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                        <i class="bi bi-pencil mr-2"></i>
                        {{ t('Edit') }}
                    </a>
                @endif
            @endif
            <a href="{{ route('leave-requests.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Leave Requests') }}
            </a>
        </div>
    </div>

    <!-- Request Information -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-person mr-2 text-primary-600 dark:text-primary-400"></i>
                {{ t('Request Information') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Basic leave request details') }}
            </p>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Employee') }}
                    </label>
                    <div class="mt-1 flex items-center space-x-3">
                        <img class="h-10 w-10 rounded-full" 
                             src="https://ui-avatars.com/api/?name={{ urlencode($leaveRequest->employee->first_name . ' ' . $leaveRequest->employee->last_name) }}&background=6366f1&color=fff" 
                             alt="{{ $leaveRequest->employee->first_name }} {{ $leaveRequest->employee->last_name }}">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $leaveRequest->employee->first_name }} {{ $leaveRequest->employee->last_name }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $leaveRequest->employee->job_title }} - {{ $leaveRequest->employee->department->name ?? t('No Department') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Approval Status') }}
                    </label>
                    <span class="mt-1 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                        @if($leaveRequest->approval_status === 'pending_manager') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                        @elseif($leaveRequest->approval_status === 'pending_admin') bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                        @elseif($leaveRequest->approval_status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                        @elseif($leaveRequest->approval_status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                        @else bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 @endif">
                        @if($leaveRequest->approval_status === 'pending_manager')
                            {{ t('Pending Manager') }}
                        @elseif($leaveRequest->approval_status === 'pending_admin')
                            {{ t('Pending Admin') }}
                        @elseif($leaveRequest->approval_status === 'approved')
                            {{ t('Approved') }}
                        @elseif($leaveRequest->approval_status === 'rejected')
                            {{ t('Rejected') }}
                        @else
                            {{ ucfirst($leaveRequest->approval_status) }}
                        @endif
                    </span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Leave Type') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $leaveRequest->leaveType->name }}
                        <span class="ml-2 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                            {{ $leaveRequest->leaveType->is_paid ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300' }}">
                            {{ $leaveRequest->leaveType->is_paid ? t('Paid') : t('Unpaid') }}
                        </span>
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Duration') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $leaveRequest->days_requested }} {{ $leaveRequest->days_requested == 1 ? t('day') : t('days') }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Start Date') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $leaveRequest->start_date->format('M d, Y') }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('End Date') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $leaveRequest->end_date->format('M d, Y') }}
                    </p>
                </div>
            </div>

            @if($leaveRequest->reason)
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ t('Reason') }}
                </label>
                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-dark-700 p-3 rounded-md">
                    {{ $leaveRequest->reason }}
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Multi-Step Approval Workflow -->
    @include('leave-requests.partials.approval-workflow')

    <!-- Request Timeline -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-clock-history mr-2 text-purple-600 dark:text-purple-400"></i>
                {{ t('Request Timeline') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Timeline of request activities') }}
            </p>
        </div>
        <div class="p-6">
            <div class="flow-root">
                <ul class="-mb-8">
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-600" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-primary-500 flex items-center justify-center ring-8 ring-white dark:ring-dark-800">
                                        <i class="bi bi-calendar-plus text-white text-sm"></i>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ t('Leave request submitted by') }} 
                                            <span class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $leaveRequest->employee->first_name }} {{ $leaveRequest->employee->last_name }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ $leaveRequest->created_at->format('M d, Y H:i A') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    @if($leaveRequest->manager_approved_by)
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-600" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white dark:ring-dark-800">
                                        <i class="bi bi-check-lg text-white text-sm"></i>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ t('Manager approval by') }}
                                            <span class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $leaveRequest->managerApprovedBy->first_name ?? 'Unknown' }} {{ $leaveRequest->managerApprovedBy->last_name ?? '' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ $leaveRequest->manager_approved_at ? $leaveRequest->manager_approved_at->format('M d, Y H:i A') : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endif

                    @if($leaveRequest->admin_approved_by)
                    <li>
                        <div class="relative {{ $leaveRequest->approval_status === 'rejected' ? 'pb-8' : '' }}">
                            @if($leaveRequest->approval_status === 'rejected')
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-600" aria-hidden="true"></span>
                            @endif
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-primary-500 flex items-center justify-center ring-8 ring-white dark:ring-dark-800">
                                        <i class="bi bi-shield-check text-white text-sm"></i>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ t('Final approval by') }}
                                            <span class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $leaveRequest->adminApprovedBy->first_name ?? 'Unknown' }} {{ $leaveRequest->adminApprovedBy->last_name ?? '' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ $leaveRequest->admin_approved_at ? $leaveRequest->admin_approved_at->format('M d, Y H:i A') : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endif

                    @if($leaveRequest->approval_status === 'rejected')
                    <li>
                        <div class="relative">
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center ring-8 ring-white dark:ring-dark-800">
                                        <i class="bi bi-x-lg text-white text-sm"></i>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ t('Leave request rejected') }}
                                        </p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ now()->format('M d, Y H:i A') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection