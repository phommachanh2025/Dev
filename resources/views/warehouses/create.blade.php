@extends('layouts.app')

@section('title', t('Create Warehouse'))
@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-3"></i>
                    {{ t('Create Warehouse') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Add a new warehouse to the system.') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('warehouses.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Warehouses') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-lg border border-slate-200 dark:border-dark-700">
            <form method="POST" action="{{ route('warehouses.store') }}">
                @csrf

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                            <i class="bi bi-info-circle mr-2"></i>
                            {{ t('Basic Information') }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Code -->
                            <div>
                                <label for="code"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Warehouse Code') }}
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="code" id="code" value="{{ old('code') }}" required
                                    placeholder="WH0001"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('code') border-red-500 @enderror">
                                @error('code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Name (English) -->
                            <div>
                                <label for="name"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Warehouse Name English') }}
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Name (Lao) -->
                            <div>
                                <label for="name_lo"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Warehouse Name (Lao)') }}
                                </label>
                                <input type="text" name="name_lo" id="name_lo" value="{{ old('name_lo') }}"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>

                            <!-- Type -->
                            <div>
                                <label for="type"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Warehouse Type') }}
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="type" id="type" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                    <option value="">-- {{ t('Select') }} --</option>
                                    <option value="main" {{ old('type') == 'main' ? 'selected' : '' }}>
                                        {{ t('Main Warehouse') }}
                                    </option>
                                    <option value="branch" {{ old('type') == 'branch' ? 'selected' : '' }}>
                                        {{ t('Branch Warehouse') }}
                                    </option>
                                    <option value="transit" {{ old('type') == 'transit' ? 'selected' : '' }}>
                                        {{ t('Transit Warehouse') }}
                                    </option>
                                    <option value="returns" {{ old('type') == 'returns' ? 'selected' : '' }}>
                                        {{ t('Returns Warehouse') }}
                                    </option>
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Status') }} <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                        {{ t('Active') }}</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                        {{ t('Inactive') }}</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>
                                        {{ t('Maintenance') }}</option>
                                </select>
                            </div>

                            <!-- Manager -->
                            <div>
                                <label for="manager_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Warehouse Manager') }}
                                </label>
                                <select name="manager_id" id="manager_id"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                    <option value="">-- {{ t('None') }} --</option>
                                    @foreach ($managers as $manager)
                                        <option value="{{ $manager->id }}"
                                            {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                            {{ $manager->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Is Main Warehouse -->
                            <div class="md:col-span-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_main" id="is_main" value="1"
                                        {{ old('is_main') ? 'checked' : '' }}
                                        class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="is_main" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                        {{ t('Main company warehouse') }}
                                    </label>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Description') }}
                                </label>
                                <textarea name="description" id="description" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="pt-6 border-t border-slate-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                            <i class="bi bi-geo-alt mr-2"></i>{{ t('Location') }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label for="address"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Address') }} <span class="text-red-500">*</span>
                                </label>
                                <textarea name="address" id="address" rows="2" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Province -->
                            <div>
                                <label for="province"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Province') }}
                                </label>
                                <input type="text" name="province" id="province" value="{{ old('province') }}"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>

                            <!-- District -->
                            <div>
                                <label for="district"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('District') }}
                                    <input type="text" name="district" id="district" value="{{ old('district') }}"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="pt-6 border-t border-slate-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                            <i class="bi bi-telephone mr-2"></i>ຂໍ້ມູນຕິດຕໍ່ / Contact Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Phone -->
                            <div>
                                <label for="phone"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    ເບີໂທລະສັບ / Phone
                                </label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    ອີເມວ / Email
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>
                        </div>
                    </div>

                    <!-- Capacity -->
                    <div class="pt-6 border-t border-slate-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                            <i class="bi bi-rulers mr-2"></i>ຄວາມຈຸ / Capacity
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Total Capacity -->
                            <div>
                                <label for="total_capacity"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    ຄວາມຈຸທັງໝົດ / Total Capacity (m²)
                                </label>
                                <input type="number" name="total_capacity" id="total_capacity"
                                    value="{{ old('total_capacity') }}" step="0.01" min="0"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div
                    class="px-6 py-4 bg-gray-50 dark:bg-dark-700 border-t border-slate-200 dark:border-dark-600 flex justify-end gap-3">
                    <a href="{{ route('warehouses.index') }}"
                        class="px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                        ຍົກເລີກ / Cancel
                    </a>
                    <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-check-lg mr-2"></i>ບັນທຶກ / Save
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
