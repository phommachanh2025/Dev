@extends('layouts.app')

@section('title', 'Edit Department - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building-gear mr-3"></i>{{ t('Edit Department') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Update department information and organizational structure') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('departments.show', $department) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Back to Department') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('departments.update', $department) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Department Information -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-building mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Department Information') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Basic department details and identification') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Department Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" required
                                value="{{ old('name', $department->name) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Location') }}
                            </label>
                            <input type="text" name="location" id="location"
                                value="{{ old('location', $department->location) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('location') border-red-500 @enderror">
                            @error('location')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Description') }}
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('description') border-red-500 @enderror">{{ old('description', $department->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Organizational Structure -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-diagram-3 mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Organizational Structure') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Department hierarchy and management structure') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="parent_department_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Parent Department') }}
                            </label>
                            <select name="parent_department_id" id="parent_department_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Parent Department') }}</option>
                                @foreach ($parentDepartments as $parentDept)
                                    <option value="{{ $parentDept->id }}"
                                        {{ old('parent_department_id', $department->parent_department_id) == $parentDept->id ? 'selected' : '' }}>
                                        {{ $parentDept->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_department_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Department Manager') }}
                            </label>
                            <select name="manager_id" id="manager_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Manager') }}</option>
                                @foreach ($managers as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('manager_id', $department->manager_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->first_name }} {{ $employee->last_name }} -
                                        {{ $employee->job_title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($department->subDepartments->count() > 0)
                        <div
                            class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                        {{ t('Sub-departments Warning') }}
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                                        <p>{{ t('This department has') }} {{ $department->subDepartments->count() }}
                                            {{ t('sub-department(s)') }}:</p>
                                        <ul class="list-disc list-inside mt-1">
                                            @foreach ($department->subDepartments as $subDept)
                                                <li>{{ $subDept->name }}</li>
                                            @endforeach
                                        </ul>
                                        <p class="mt-2">
                                            {{ t('Changing the parent department will affect the organizational structure.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Financial Information -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-currency-dollar mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Financial Information') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Budget and financial planning for the department') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="budget" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Annual Budget') }}
                            </label>
                            <input type="number" name="budget" id="budget" step="0.01" min="0"
                                value="{{ old('budget', $department->budget) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('budget') border-red-500 @enderror">
                            @error('budget')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="is_active" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Status') }}
                            </label>
                            <select name="is_active" id="is_active"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="1"
                                    {{ old('is_active', $department->is_active) == '1' ? 'selected' : '' }}>
                                    {{ t('Active') }}</option>
                                <option value="0"
                                    {{ old('is_active', $department->is_active) == '0' ? 'selected' : '' }}>
                                    {{ t('Inactive') }}</option>
                            </select>
                            @error('is_active')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($department->employees->count() > 0 && old('is_active', $department->is_active) == '0')
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-exclamation-triangle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                        {{ t('Deactivation Warning') }}
                                    </h3>
                                    <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                        <p>{{ t('This department has') }} {{ $department->employees->count() }}
                                            {{ t('active employee(s)') }}.
                                            {{ t('Deactivating this department may affect employee assignments.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('departments.show', $department) }}"
                    class="inline-flex justify-center py-3 px-6 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors duration-200">
                    {{ t('Cancel') }}
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                    <i class="bi bi-check-lg mr-2"></i>
                    {{ t('Update Department') }}
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('is_active');
            const warningDiv = document.querySelector('.bg-red-50');

            if (statusSelect && warningDiv) {
                statusSelect.addEventListener('change', function() {
                    if (this.value === '0') {
                        warningDiv.style.display = 'block';
                    } else {
                        warningDiv.style.display = 'none';
                    }
                });
            }
        });
    </script>
@endsection
