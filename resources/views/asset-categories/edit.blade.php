@extends('layouts.app')

@section('title', t('Edit Asset Category') . ' - ' . t('Asset Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-2 text-primary-600"></i>
                    {{ t('Edit Asset Category') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Edit') }}: {{ $assetCategory->name }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('asset-categories.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="{{ route('asset-categories.update', $assetCategory) }}" method="POST" class="space-y-6 p-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2"></i>
                        {{ t('Basic Information') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Category Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $assetCategory->name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Code') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="code" id="code"
                                value="{{ old('code', $assetCategory->code) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('code') border-red-500 @enderror">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Description') }}
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('description', $assetCategory->description) }}</textarea>
                        </div>

                        <div>
                            <label for="parent_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Parent Category') }}
                            </label>
                            <select name="parent_id" id="parent_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- {{ t('None') }} --</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}"
                                        {{ old('parent_id', $assetCategory->parent_id) == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Icon') }} (Bootstrap Icons)
                            </label>
                            <input type="text" name="icon" id="icon"
                                value="{{ old('icon', $assetCategory->icon) }}" placeholder="bi-laptop"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500">{{ t('View icons at') }}: icons.getbootstrap.com</p>
                        </div>
                    </div>
                </div>

                <!-- Depreciation Settings -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-graph-down mr-2"></i>
                        {{ t('Depreciation Settings') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="depreciation_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Depreciation Rate') }} ({{ t('percentage per year') }})
                            </label>
                            <input type="number" name="depreciation_rate" id="depreciation_rate"
                                value="{{ old('depreciation_rate', $assetCategory->depreciation_rate) }}"
                                step="0.01" min="0" max="100"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500">{{ t('Example') }}: 20 = {{ t('Depreciation') }} 20% {{ t('per year') }}</p>
                        </div>

                        <div>
                            <label for="useful_life_years" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Useful Life') }} ({{ t('years') }})
                            </label>
                            <input type="number" name="useful_life_years" id="useful_life_years"
                                value="{{ old('useful_life_years', $assetCategory->useful_life_years) }}" min="1"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500">{{ t('Example') }}: 5 = {{ t('Usable for') }} 5 {{ t('years') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $assetCategory->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded dark:bg-dark-700 dark:border-dark-600">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            {{ t('Active') }}
                        </label>
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('asset-categories.index') }}"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            {{ t('Cancel') }}
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-save mr-2"></i>
                            {{ t('Save') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
