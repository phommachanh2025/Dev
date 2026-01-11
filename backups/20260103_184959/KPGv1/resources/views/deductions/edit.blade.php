@extends('layouts.app')

@section('title', 'Edit Deduction - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-pencil-square mr-3"></i>{{ t('Edit Deduction') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Update the details for the deduction:') }} {{ $deduction->name }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('deductions.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Deductions') }}
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('deductions.update', $deduction) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-file-earmark-text mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Deduction Details') }}
                </h3>
            </div>
            <div class="p-6 space-y-6">
            
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Deduction Name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               required
                               value="{{ old('name', $deduction->name) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Type') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="type" 
                                id="type" 
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="fixed" {{ old('type', $deduction->type) == 'fixed' ? 'selected' : '' }}>{{ t('Fixed') }}</option>
                            <option value="percentage" {{ old('type', $deduction->type) == 'percentage' ? 'selected' : '' }}>{{ t('Percentage') }}</option>
                            <option value="progressive" {{ old('type', $deduction->type) == 'progressive' ? 'selected' : '' }}>{{ t('Progressive') }}</option>
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Amount') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="amount" 
                               id="amount" 
                               required
                               step="0.01"
                               value="{{ old('amount', $deduction->amount) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('amount') border-red-500 @enderror">
                        @error('amount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="frequency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Frequency') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="frequency" 
                                id="frequency" 
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="monthly" {{ old('frequency', $deduction->frequency) == 'monthly' ? 'selected' : '' }}>{{ t('Monthly') }}</option>
                            <option value="yearly" {{ old('frequency', $deduction->frequency) == 'yearly' ? 'selected' : '' }}>{{ t('Yearly') }}</option>
                        </select>
                        @error('frequency')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                     <div>
                        <label for="effective_from" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Effective Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="effective_from" 
                               id="effective_from" 
                               required
                               value="{{ old('effective_from', $deduction->effective_from->format('Y-m-d')) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('effective_from') border-red-500 @enderror">
                        @error('effective_from')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Description') }}
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4" 
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('description') border-red-500 @enderror">{{ old('description', $deduction->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                 <div>
                    <label for="calculation_rule" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Calculation Rule') }}
                    </label>
                    <textarea name="calculation_rule" 
                              id="calculation_rule" 
                              rows="2" 
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('calculation_rule') border-red-500 @enderror">{{ old('calculation_rule', $deduction->calculation_rule) }}</textarea>
                    @error('calculation_rule')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                 <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_mandatory" 
                           name="is_mandatory" 
                           value="1" 
                           {{ old('is_mandatory', $deduction->is_mandatory) ? 'checked' : '' }}
                           class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-dark-600 rounded">
                    <label for="is_mandatory" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">
                        {{ t('This deduction is mandatory for all eligible employees') }}
                    </label>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-check-circle mr-2"></i>
                {{ t('Update Deduction') }}
            </button>
        </div>
    </form>
</div>
@endsection