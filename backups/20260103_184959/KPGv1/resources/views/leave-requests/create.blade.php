@extends('layouts.app')

@section('title', 'Request Leave - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Error Messages -->
    @if($errors->any())
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="bi bi-exclamation-triangle text-red-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                    {{ t('There were errors with your submission:') }}
                </h3>
                <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="bi bi-exclamation-circle text-red-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar-plus mr-3"></i>{{ t('Request Leave') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Submit a new leave request for approval') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('leave-requests.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Leave Requests') }}
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('leave-requests.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Leave Request Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-calendar-event mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Leave Request Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Basic leave request details and dates') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @if($employees->isNotEmpty())
                    <div class="sm:col-span-2">
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Employee') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="employee_id" 
                                id="employee_id"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('employee_id') border-red-500 @enderror">
                            <option value="">{{ t('Select Employee') }}</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }} - {{ $employee->job_title }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <div>
                        <label for="leave_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Leave Type') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="leave_type_id" 
                                id="leave_type_id"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('leave_type_id') border-red-500 @enderror">
                            <option value="">{{ t('Select Leave Type') }}</option>
                            @foreach($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->id }}" {{ old('leave_type_id') == $leaveType->id ? 'selected' : '' }}>
                                    {{ $leaveType->name }} ({{ $leaveType->is_paid ? t('Paid') : t('Unpaid') }})
                                </option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Start Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="start_date" 
                               id="start_date" 
                               required
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('start_date') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('start_date') border-red-500 @enderror">
                        @error('start_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('End Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="end_date" 
                               id="end_date" 
                               required
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('end_date') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('end_date') border-red-500 @enderror">
                        @error('end_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Reason -->
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Reason') }}
                    </label>
                    <textarea name="reason" 
                              id="reason" 
                              rows="4"
                              placeholder="{{ t('Please provide the reason for your leave request...') }}"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Leave Policy Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-info-circle mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Leave Policy Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Important information about leave policies') }}
                </p>
            </div>
            <div class="p-6">
                <div class="bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="bi bi-info-circle text-primary-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-primary-800 dark:text-primary-200">
                                {{ t('Leave Request Guidelines') }}
                            </h3>
                            <div class="mt-2 text-sm text-primary-700 dark:text-primary-300">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>{{ t('Submit leave requests at least 3 days in advance') }}</li>
                                    <li>{{ t('Emergency leave can be submitted after the fact with proper documentation') }}</li>
                                    <li>{{ t('Annual leave requires manager approval') }}</li>
                                    <li>{{ t('Medical leave may require medical certificate') }}</li>
                                    <li>{{ t('Check your leave balance before submitting requests') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('leave-requests.index') }}" 
               class="inline-flex justify-center py-3 px-6 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors duration-200">
                {{ t('Cancel') }}
            </a>
            <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-calendar-plus mr-2"></i>
                {{ t('Submit Request') }}
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    // Update end date minimum when start date changes
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });

    // Validate end date is not before start date
    endDateInput.addEventListener('change', function() {
        if (startDateInput.value && this.value < startDateInput.value) {
            alert('{{ t("End date cannot be before start date") }}');
            this.value = startDateInput.value;
        }
    });
});
</script>
@endsection