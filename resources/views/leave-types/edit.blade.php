@extends('layouts.app')

@section('title', t('Edit Leave Type') . ' - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-3"></i>{{ t('Edit Leave Type') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Update leave type information') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('leave-types.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Leave Types') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('leave-types.update', $leaveType) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-calendar-check mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Leave Type Information') }}
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Leave Type Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" required value="{{ old('name', $leaveType->name) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="days_per_year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Days Per Year') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="days_per_year" id="days_per_year" required min="0" value="{{ old('days_per_year', $leaveType->days_per_year) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('days_per_year') border-red-500 @enderror">
                            @error('days_per_year')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Description') }}
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('description') border-red-500 @enderror">{{ old('description', $leaveType->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_paid" id="is_paid" value="1" {{ old('is_paid', $leaveType->is_paid) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="is_paid" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ t('Is Paid Leave') }}
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="requires_approval" id="requires_approval" value="1" {{ old('requires_approval', $leaveType->requires_approval) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="requires_approval" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ t('Requires Approval') }}
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="carry_forward" id="carry_forward" value="1" {{ old('carry_forward', $leaveType->carry_forward) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="carry_forward" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ t('Carry Forward to Next Year') }}
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $leaveType->is_active) ? 'checked' : '' }}
                                class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                {{ t('Active') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('leave-types.index') }}"
                    class="inline-flex justify-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    {{ t('Cancel') }}
                </a>
                <button type="submit"
                    class="inline-flex justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    {{ t('Update Leave Type') }}
                </button>
            </div>
        </form>
    </div>
@endsection
