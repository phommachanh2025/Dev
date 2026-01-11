@extends('layouts.app')

@section('title', 'Resignation Details - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="h-20 w-20 rounded-full bg-gradient-to-r from-primary-500 to-purple-600 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">
                                {{ strtoupper(substr($resignation->employee->first_name, 0, 1) . substr($resignation->employee->last_name, 0, 1)) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $resignation->employee->full_name }}
                        </h1>
                        <p class="text-lg text-gray-600 dark:text-gray-300">{{ $resignation->employee->job_title }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ t('Employee Code') }}: {{ $resignation->employee->employee_code }}
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                        @if ($resignation->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                        @elseif($resignation->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                        @elseif($resignation->status === 'completed') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                        @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                        {{ ucfirst($resignation->status) }}
                    </span>
                    
                    @if ($resignation->status === 'pending')
                    <a href="{{ route('resignations.edit', $resignation) }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        {{ t('Edit') }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Resignation Details -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <!-- Main Details -->
            <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Resignation Details') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Notice Date') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $resignation->notice_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Last Working Day') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $resignation->last_working_day->format('M d, Y') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Reason for Resignation') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $resignation->reason ?: t('Not provided') }}</p>
                    </div>
                    @if($resignation->notes)
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Additional Notes') }}</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $resignation->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Exit Interview -->
            <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Exit Interview') }}</h3>
                @if ($resignation->exitInterview)
                    <div class="space-y-4">
                        <p><strong>{{ t('Interview Date') }}:</strong> {{ $resignation->exitInterview->interview_date->format('M d, Y') }}</p>
                        <p><strong>{{ t('Overall Experience') }}:</strong> {{ ucfirst($resignation->exitInterview->overall_experience) }}</p>
                        @if ($resignation->exitInterview->feedback)
                            <p><strong>{{ t('Feedback') }}:</strong> {{ $resignation->exitInterview->feedback }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('No exit interview has been conducted yet.') }}</p>
                    @if ($resignation->status === 'approved')
                        <div class="mt-4">
                            <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-500">{{ t('Conduct Exit Interview') }}</a>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Final Settlement -->
            <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Final Settlement') }}</h3>
                 @if ($resignation->finalSettlement)
                    <div class="space-y-4">
                        <p><strong>{{ t('Basic Salary') }}:</strong> {{ number_format($resignation->finalSettlement->basic_salary, 2) }}</p>
                         <p><strong>{{ t('Allowances') }}:</strong> {{ number_format($resignation->finalSettlement->allowances, 2) }}</p>
                        <p><strong>{{ t('Deductions') }}:</strong> {{ number_format($resignation->finalSettlement->deductions, 2) }}</p>
                        <p><strong>{{ t('Total Payout') }}:</strong> {{ number_format($resignation->finalSettlement->total_payout, 2) }}</p>
                        <p><small>{{ t('Payment Status') }}: {{ ucfirst($resignation->finalSettlement->payment_status) }}</small></p>
                    </div>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('No final settlement has been processed yet.') }}</p>
                    @if ($resignation->status === 'approved')
                         <div class="mt-4">
                            <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-500">{{ t('Process Final Settlement') }}</a>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-6">
            <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Actions') }}</h3>
                <div class="space-y-3">
                     @if ($resignation->status === 'pending' && auth()->user()->hasAnyRole(['admin', 'hr_manager']))
                        <form action="{{ route('resignations.approve', $resignation) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                                <i class="bi bi-check-circle mr-2"></i> {{ t('Approve') }}
                            </button>
                        </form>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#rejectModal" class="w-full inline-flex justify-center items-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                           <i class="bi bi-x-circle mr-2"></i> {{ t('Reject') }}
                        </button>
                    @endif

                    @if ($resignation->status === 'approved' && now()->gt($resignation->last_working_day))
                         <form action="{{ route('resignations.complete', $resignation) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                                <i class="bi bi-check2-square mr-2"></i> {{ t('Mark as Completed') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('resignations.reject', $resignation) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ t('Reject Resignation') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">{{ t('Reason for Rejection') }}</label>
                        <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Cancel') }}</button>
                    <button type="submit" class="btn btn-danger">{{ t('Reject') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection