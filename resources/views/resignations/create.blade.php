@extends('layouts.app')

@section('title', 'Add Resignation - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-box-arrow-left mr-3"></i>{{ t('Add New Resignation') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Create a new resignation record') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('resignations.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Resignations') }}
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('resignations.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-file-earmark-text mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Resignation Details') }}
                </h3>
            </div>
            <div class="p-6 space-y-6">
            
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Employee') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="employee_id" 
                                id="employee_id" 
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('employee_id') border-red-500 @enderror">
                            <option value="">-- {{ t('Select Employee') }} --</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                    {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="notice_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Notice Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="notice_date" 
                               id="notice_date" 
                               required
                               value="{{ old('notice_date') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('notice_date') border-red-500 @enderror">
                        @error('notice_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_working_day" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Last Working Day') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="last_working_day" 
                               id="last_working_day" 
                               required
                               value="{{ old('last_working_day') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('last_working_day') border-red-500 @enderror">
                        @error('last_working_day')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Reason for Resignation') }}
                    </label>
                    <textarea name="reason" 
                              id="reason" 
                              rows="4" 
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Additional Notes') }}
                    </label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="3" 
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-check-circle mr-2"></i>
                {{ t('Submit Resignation') }}
            </button>
        </div>
    </form>
</div>
@endsection