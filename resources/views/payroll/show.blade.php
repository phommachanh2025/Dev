@extends('layouts.app')

@section('title', 'Payroll Details - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-receipt mr-3"></i>{{ t('Payroll Details') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Complete payroll information and payment details') }}
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            @if($payroll->status !== 'paid')
                <a href="{{ route('payroll.edit', $payroll) }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                    <i class="bi bi-pencil mr-2"></i>
                    {{ t('Edit') }}
                </a>
            @endif
            @if($payroll->status === 'approved')
                <button onclick="markAsPaid({{ $payroll->id }})" 
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    <i class="bi bi-check-lg mr-2"></i>
                    {{ t('Mark as Paid') }}
                </button>
            @endif
            <button onclick="downloadPayslip({{ $payroll->id }})" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-download mr-2"></i>
                {{ t('Download Payslip') }}
            </button>
            <a href="{{ route('payroll.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Payroll') }}
            </a>
        </div>
    </div>

    <!-- Employee & Payment Period -->
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-person-badge mr-2 text-primary-600 dark:text-primary-400"></i>
                {{ t('Employee & Payment Information') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Employee details and payment period') }}
            </p>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Employee') }}
                    </label>
                    <div class="mt-1 flex items-center space-x-3">
                        <img class="h-12 w-12 rounded-full" 
                             src="https://ui-avatars.com/api/?name={{ urlencode($payroll->employee->first_name . ' ' . $payroll->employee->last_name) }}&background=6366f1&color=fff" 
                             alt="{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $payroll->employee->job_title }} - {{ $payroll->employee->department->name ?? t('No Department') }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ t('Employee ID') }}: {{ $payroll->employee->employee_id }}
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Status') }}
                    </label>
                    <span class="mt-1 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium
                        @if($payroll->status === 'draft') bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300
                        @elseif($payroll->status === 'approved') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                        @elseif($payroll->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                        @endif">
                        {{ ucfirst($payroll->status) }}
                    </span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Pay Period') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $payroll->pay_period_start->format('M d, Y') }} - {{ $payroll->pay_period_end->format('M d, Y') }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Payment Method') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ t(ucfirst(str_replace('_', ' ', $payroll->payment_method))) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Breakdown -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Earnings -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-plus-circle mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Earnings') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Salary components and additions') }}
                </p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Basic Salary') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->basic_salary, 2) }}</span>
                </div>
                @if($payroll->overtime_amount > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Overtime Amount') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->overtime_amount, 2) }}</span>
                </div>
                @endif
                @if($payroll->bonus_amount > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Bonus Amount') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->bonus_amount, 2) }}</span>
                </div>
                @endif
                @if($payroll->allowances > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Allowances') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->allowances, 2) }}</span>
                </div>
                @endif
                <div class="pt-4 border-t border-gray-200 dark:border-dark-700">
                    <div class="flex justify-between items-center">
                        <span class="text-base font-medium text-gray-900 dark:text-gray-100">{{ t('Gross Salary') }}</span>
                        <span class="text-base font-bold text-green-600 dark:text-green-400">₭{{ number_format($payroll->gross_salary, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deductions -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-dash-circle mr-2 text-red-600 dark:text-red-400"></i>
                    {{ t('Deductions') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Tax and other deductions') }}
                </p>
            </div>
            <div class="p-6 space-y-4">
                @if($payroll->tax_deduction > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Tax Deduction') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->tax_deduction, 2) }}</span>
                </div>
                @endif
                @if($payroll->social_security_deduction > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Social Security') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->social_security_deduction, 2) }}</span>
                </div>
                @endif
                @if($payroll->other_deductions > 0)
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ t('Other Deductions') }}</span>
                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">₭{{ number_format($payroll->other_deductions, 2) }}</span>
                </div>
                @endif
                @if($payroll->total_deductions == 0)
                <div class="text-center py-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ t('No deductions applied') }}</p>
                </div>
                @endif
                <div class="pt-4 border-t border-gray-200 dark:border-dark-700">
                    <div class="flex justify-between items-center">
                        <span class="text-base font-medium text-gray-900 dark:text-gray-100">{{ t('Total Deductions') }}</span>
                        <span class="text-base font-bold text-red-600 dark:text-red-400">₭{{ number_format($payroll->total_deductions, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Net Salary -->
    <div class="bg-gradient-to-r from-primary-50 to-indigo-50 dark:from-primary-900/20 dark:to-indigo-900/20 border border-primary-200 dark:border-primary-800 rounded-xl p-6">
        <div class="text-center">
            <h3 class="text-lg font-medium text-primary-900 dark:text-primary-100 mb-2">
                <i class="bi bi-wallet2 mr-2"></i>{{ t('Net Salary (Take Home)') }}
            </h3>
            <div class="text-4xl font-bold text-primary-900 dark:text-primary-100 mb-2">
                ₭{{ number_format($payroll->net_salary, 2) }}
            </div>
            <p class="text-sm text-primary-700 dark:text-primary-300">
                {{ t('Amount to be paid to employee') }}
            </p>
        </div>
    </div>

    <!-- Additional Information -->
    @if($payroll->notes || $payroll->processedBy || $payroll->approvedBy || $payroll->payment_date)
    <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-info-circle mr-2 text-purple-600 dark:text-purple-400"></i>
                {{ t('Additional Information') }}
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @if($payroll->processedBy)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Processed By') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $payroll->processedBy->name ?? 'Unknown' }}
                    </p>
                </div>
                @endif

                @if($payroll->approvedBy)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Approved By') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $payroll->approvedBy->name ?? 'Unknown' }}
                    </p>
                </div>
                @endif

                @if($payroll->payment_date)
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Payment Date') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $payroll->payment_date->format('M d, Y') }}
                    </p>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Created Date') }}
                    </label>
                    <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        {{ $payroll->created_at->format('M d, Y H:i A') }}
                    </p>
                </div>
            </div>

            @if($payroll->notes)
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ t('Notes') }}
                </label>
                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-dark-700 p-3 rounded-md">
                    {{ $payroll->notes }}
                </p>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

<script>
function markAsPaid(payrollId) {
    if (confirm('{{ t("Mark this payroll as paid? This action cannot be undone.") }}')) {
        fetch(`/payroll/${payrollId}/mark-paid`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('{{ t("Error marking as paid") }}: ' + (data.message || '{{ t("Unknown error") }}'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('{{ t("Error marking as paid") }}');
        });
    }
}

function downloadPayslip(payrollId) {
    window.open(`/payroll/${payrollId}/payslip`, '_blank');
}
</script>
@endsection