@extends('layouts.app')

@section('title', 'Leave Requests - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2
                class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar-x mr-2"></i>
                {{ t('Leave Requests') }}
            </h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                <i class="bi bi-info-circle mr-1"></i>
                {{ t('Manage employee leave requests and approvals') }}
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <a href="{{ route('leave-requests.approvers') }}" 
               class="inline-flex items-center rounded-md bg-purple-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-600">
                <i class="bi bi-diagram-3 mr-2"></i>
                {{ t('View Approvers') }}
            </a>
            <a href="{{ route('leave-requests.create') }}" 
               class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                <i class="bi bi-plus-lg mr-2"></i>
                {{ t('Request Leave') }}
            </a>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">
        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-clock-history text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                {{ t('Pending Manager') }}
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ $stats['pending_manager'] ?? 0 }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-hourglass-split text-primary-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                {{ t('Pending Admin') }}
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ $stats['pending_admin'] ?? 0 }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                {{ t('Approved') }}
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ $stats['approved'] ?? 0 }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-x-circle text-red-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                {{ t('Rejected') }}
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ $stats['rejected'] ?? 0 }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-calendar-event text-primary-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                {{ t('On Leave Today') }}
                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ $stats['on_leave_today'] ?? 0 }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <select name="status" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value="">{{ t('All Status') }}</option>
                    <option value="pending_manager" {{ request('status') == 'pending_manager' ? 'selected' : '' }}>{{ t('Pending Manager') }}</option>
                    <option value="pending_admin" {{ request('status') == 'pending_admin' ? 'selected' : '' }}>{{ t('Pending Admin') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ t('Approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ t('Rejected') }}</option>
                </select>
            </div>
            <div>
                <select name="leave_type" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value="">{{ t('All Leave Types') }}</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" {{ request('leave_type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="department" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value="">{{ t('All Departments') }}</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="text" name="search" placeholder="{{ t('Search employees...') }}" 
                       value="{{ request('search') }}"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
            </div>
            <div>
                <select name="overall_status" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value="">{{ t('All Overall Status') }}</option>
                    <option value="pending" {{ request('overall_status') == 'pending' ? 'selected' : '' }}>{{ t('Pending') }}</option>
                    <option value="approved" {{ request('overall_status') == 'approved' ? 'selected' : '' }}>{{ t('Approved') }}</option>
                    <option value="on_leave" {{ request('overall_status') == 'on_leave' ? 'selected' : '' }}>{{ t('On Leave') }}</option>
                    <option value="rejected" {{ request('overall_status') == 'rejected' ? 'selected' : '' }}>{{ t('Rejected') }}</option>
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

    <!-- Leave Requests Table -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ t('Leave Requests') }} ({{ $leaveRequests->total() }} {{ t('total') }})
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                <thead class="bg-gray-50 dark:bg-dark-600">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-person-lines-fill mr-1"></i>
                            {{ t('Employee') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar2 mr-1"></i>
                            {{ t('Leave Type') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-clock mr-1"></i>
                            {{ t('Duration') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar-range mr-1"></i>
                            {{ t('Dates') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-clipboard-check mr-1"></i>
                            {{ t('Approval Status') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar-check mr-1"></i>
                            {{ t('Applied') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-flag-checkered mr-1"></i>
                            {{ t('Status') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-gear-fill"></i>
                            {{ t('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                    @forelse($leaveRequests as $request)
                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full" 
                                             src="https://ui-avatars.com/api/?name={{ urlencode($request->employee->first_name . ' ' . $request->employee->last_name) }}&background=6366f1&color=fff" 
                                             alt="{{ $request->employee->first_name }} {{ $request->employee->last_name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $request->employee->first_name }} {{ $request->employee->last_name }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $request->employee->department->name ?? t('No Department') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-gray-100">{{ $request->leaveType->name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $request->leaveType->is_paid ? t('Paid') : t('Unpaid') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                {{ $request->days_requested }} {{ $request->days_requested == 1 ? t('day') : t('days') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-gray-100">
                                    {{ $request->start_date->format('M d, Y') }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ t('to') }} {{ $request->end_date->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if($request->approval_status === 'pending_manager') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    @elseif($request->approval_status === 'pending_admin') bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                                    @elseif($request->approval_status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($request->approval_status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 @endif">
                                    @if($request->approval_status === 'pending_manager')
                                        <i class="bi bi-clock mr-1"></i>{{ t('Pending Manager') }}
                                    @elseif($request->approval_status === 'pending_admin')
                                        <i class="bi bi-hourglass-split mr-1"></i>{{ t('Pending Admin') }}
                                    @elseif($request->approval_status === 'approved')
                                        <i class="bi bi-check-circle mr-1"></i>{{ t('Approved') }}
                                    @elseif($request->approval_status === 'rejected')
                                        <i class="bi bi-x-circle mr-1"></i>{{ t('Rejected') }}
                                    @else
                                        {{ ucfirst($request->approval_status) }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $request->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    // Determine overall status based on approval_status
                                    $overallStatus = match($request->approval_status) {
                                        'pending_manager', 'pending_admin' => 'pending',
                                        'approved' => 'active',
                                        'rejected' => 'rejected',
                                        default => 'unknown'
                                    };
                                    
                                    // Check if leave is currently active (ongoing)
                                    $isActive = $request->approval_status === 'approved' && 
                                               now()->between($request->start_date, $request->end_date);
                                    
                                    if ($isActive) {
                                        $overallStatus = 'on_leave';
                                    }
                                @endphp
                                
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if($overallStatus === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    @elseif($overallStatus === 'active') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($overallStatus === 'on_leave') bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                                    @elseif($overallStatus === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 @endif">
                                    
                                    @if($overallStatus === 'pending')
                                        <i class="bi bi-hourglass mr-1"></i>{{ t('Pending') }}
                                    @elseif($overallStatus === 'active')
                                        <i class="bi bi-check-circle mr-1"></i>{{ t('Approved') }}
                                        @if($request->start_date > now())
                                            <small class="block text-gray-500 dark:text-gray-400 mt-0.5">
                                                {{ t('Starts in') }} {{ now()->diffInDays($request->start_date) }} {{ t('days') }}
                                            </small>
                                        @endif
                                    @elseif($overallStatus === 'on_leave')
                                        <i class="bi bi-person-walking mr-1"></i>{{ t('On Leave') }}
                                        <small class="block text-gray-500 dark:text-gray-400 mt-0.5">
                                            {{ t('Ends in') }} {{ now()->diffInDays($request->end_date) }} {{ t('days') }}
                                        </small>
                                    @elseif($overallStatus === 'rejected')
                                        <i class="bi bi-x-circle mr-1"></i>{{ t('Rejected') }}
                                    @else
                                        <i class="bi bi-question-circle mr-1"></i>{{ t('Unknown') }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- View Button -->
                                    <a href="{{ route('leave-requests.show', $request) }}" 
                                       class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-50 hover:bg-primary-100 dark:bg-primary-900/50 dark:text-primary-300 dark:hover:bg-primary-900/75"
                                       title="{{ t('View Details') }}">
                                        <i class="bi bi-eye mr-1"></i>
                                        {{ t('View') }}
                                    </a>

                                    <!-- Edit Button (only for pending requests by owner) -->
                                    @if(in_array($request->approval_status, ['pending_manager']) && auth()->user()->employee && $request->employee_id === auth()->user()->employee->id)
                                        <a href="{{ route('leave-requests.edit', $request) }}" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-indigo-700 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/50 dark:text-indigo-300 dark:hover:bg-indigo-900/75"
                                           title="{{ t('Edit Request') }}">
                                            <i class="bi bi-pencil mr-1"></i>
                                            {{ t('Edit') }}
                                        </a>
                                    @endif

                                    <!-- Manager Approval Buttons -->
                                    @if($request->approval_status === 'pending_manager' && 
                                        ((auth()->user()->role === 'hr_manager') || 
                                         (auth()->user()->employee && 
                                          $request->employee->department && 
                                          $request->employee->department->manager_id && 
                                          $request->employee->department->manager_id == auth()->user()->employee->id)))
                                        <button onclick="approveByManager({{ $request->id }})" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-green-700 bg-green-50 hover:bg-green-100 dark:bg-green-900/50 dark:text-green-300 dark:hover:bg-green-900/75"
                                                title="{{ t('Approve as Manager') }}">
                                            <i class="bi bi-check-lg mr-1"></i>
                                            {{ t('Approve') }}
                                        </button>
                                        <button onclick="rejectRequest({{ $request->id }})" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900/75"
                                                title="{{ t('Reject Request') }}">
                                            <i class="bi bi-x-lg mr-1"></i>
                                            {{ t('Reject') }}
                                        </button>
                                    @endif

                                    <!-- Admin Approval Buttons -->
                                    @if($request->approval_status === 'pending_admin' && 
                                        auth()->user()->role === 'admin')
                                        <button onclick="approveByAdmin({{ $request->id }})" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-50 hover:bg-primary-100 dark:bg-primary-900/50 dark:text-primary-300 dark:hover:bg-primary-900/75"
                                                title="{{ t('Final Approval') }}">
                                            <i class="bi bi-shield-check mr-1"></i>
                                            {{ t('Final Approve') }}
                                        </button>
                                        <button onclick="rejectRequest({{ $request->id }})" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900/75"
                                                title="{{ t('Reject Request') }}">
                                            <i class="bi bi-x-lg mr-1"></i>
                                            {{ t('Reject') }}
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-event text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                {{ t('No leave requests found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($leaveRequests->hasPages())
            <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Include approval modals -->
@include('leave-requests.partials.approval-modals')

<script>
// Functions for Manager approval workflow
function approveByManager(leaveRequestId) {
    const modal = document.getElementById('managerApprovalModal');
    const form = document.getElementById('managerApprovalForm');
    form.action = `/leave-requests/${leaveRequestId}/approve-manager`;
    modal.classList.remove('hidden');
}

function approveByAdmin(leaveRequestId) {
    const modal = document.getElementById('adminApprovalModal');
    const form = document.getElementById('adminApprovalForm');
    form.action = `/leave-requests/${leaveRequestId}/approve-admin`;
    modal.classList.remove('hidden');
}

function rejectRequest(leaveRequestId) {
    const modal = document.getElementById('rejectionModal');
    const form = document.getElementById('rejectionForm');
    form.action = `/leave-requests/${leaveRequestId}/reject`;
    modal.classList.remove('hidden');
}

function closeManagerModal() {
    document.getElementById('managerApprovalModal').classList.add('hidden');
    document.getElementById('manager_comments').value = '';
}

function closeAdminModal() {
    document.getElementById('adminApprovalModal').classList.add('hidden');
    document.getElementById('admin_comments').value = '';
}

function closeRejectionModal() {
    document.getElementById('rejectionModal').classList.add('hidden');
    document.getElementById('rejection_reason').value = '';
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    const modals = ['managerApprovalModal', 'adminApprovalModal', 'rejectionModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});
</script>
@endsection