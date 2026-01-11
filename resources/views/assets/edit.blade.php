@extends('layouts.app')

@section('title', t('Edit Asset') . ' - ' . t('Asset Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-2 text-primary-600"></i>
                    {{ t('Edit Asset') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Edit') }}: {{ $asset->name }} ({{ $asset->asset_number }})
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('assets.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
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
                            <label for="asset_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Asset Number') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="asset_number" id="asset_number"
                                value="{{ old('asset_number', $asset->asset_number) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Asset Category') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- {{ t('Select Category') }} --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $asset->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Asset Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $asset->name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Description') }}
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('description', $asset->description) }}</textarea>
                        </div>

                        <div>
                            <label for="brand" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Brand') }}
                            </label>
                            <input type="text" name="brand" id="brand"
                                value="{{ old('brand', $asset->brand) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="model" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Model') }}
                            </label>
                            <input type="text" name="model" id="model"
                                value="{{ old('model', $asset->model) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="serial_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Serial Number
                            </label>
                            <input type="text" name="serial_number" id="serial_number"
                                value="{{ old('serial_number', $asset->serial_number) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Purchase Information -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-receipt mr-2"></i>
                        {{ t('Purchase Information') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="purchase_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Purchase Date') }}
                            </label>
                            <input type="date" name="purchase_date" id="purchase_date"
                                value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Supplier') }}
                            </label>
                            <select name="supplier_id" id="supplier_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- {{ t('Select Supplier') }} --</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}"
                                        {{ old('supplier_id', $asset->supplier_id) == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="purchase_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Purchase Price') }}
                            </label>
                            <input type="number" name="purchase_price" id="purchase_price"
                                value="{{ old('purchase_price', $asset->purchase_price) }}" step="0.01" min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Currency') }}
                            </label>
                            <select name="currency" id="currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="LAK" {{ old('currency', $asset->currency) == 'LAK' ? 'selected' : '' }}>LAK (ກີບ)</option>
                                <option value="USD" {{ old('currency', $asset->currency) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                <option value="THB" {{ old('currency', $asset->currency) == 'THB' ? 'selected' : '' }}>THB (฿)</option>
                            </select>
                        </div>

                        <div>
                            <label for="warranty_expiry" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Warranty End Date') }}
                            </label>
                            <input type="date" name="warranty_expiry" id="warranty_expiry"
                                value="{{ old('warranty_expiry', $asset->warranty_expiry?->format('Y-m-d')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Location & Status -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-geo-alt mr-2"></i>
                        {{ t('Location') }} {{ t('and') }} {{ t('Status') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="location_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Asset Location') }}
                            </label>
                            <select name="location_id" id="location_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- {{ t('Select Location') }} --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}"
                                        {{ old('location_id', $asset->location_id) == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Status') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="available" {{ old('status', $asset->status) == 'available' ? 'selected' : '' }}>{{ t('Available') }}</option>
                                <option value="in_use" {{ old('status', $asset->status) == 'in_use' ? 'selected' : '' }}>{{ t('In Use') }}</option>
                                <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>{{ t('Maintenance') }}</option>
                                <option value="retired" {{ old('status', $asset->status) == 'retired' ? 'selected' : '' }}>{{ t('Retired') }}</option>
                                <option value="disposed" {{ old('status', $asset->status) == 'disposed' ? 'selected' : '' }}>{{ t('Disposed') }}</option>
                            </select>
                        </div>

                        <div>
                            <label for="condition" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Condition') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="condition" id="condition" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="excellent" {{ old('condition', $asset->condition) == 'excellent' ? 'selected' : '' }}>{{ t('Excellent') }}</option>
                                <option value="good" {{ old('condition', $asset->condition) == 'good' ? 'selected' : '' }}>{{ t('Good') }}</option>
                                <option value="fair" {{ old('condition', $asset->condition) == 'fair' ? 'selected' : '' }}>{{ t('Fair') }}</option>
                                <option value="poor" {{ old('condition', $asset->condition) == 'poor' ? 'selected' : '' }}>{{ t('Poor') }}</option>
                                <option value="damaged" {{ old('condition', $asset->condition) == 'damaged' ? 'selected' : '' }}>{{ t('Damaged') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Photo & Notes -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-image mr-2"></i>
                        {{ t('Photo') }} {{ t('and') }} {{ t('Notes') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Asset Photo') }}
                            </label>
                            @if($asset->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $asset->photo) }}" alt="{{ $asset->name }}"
                                        class="h-32 w-32 object-cover rounded">
                                    <p class="text-xs text-gray-500 mt-1">{{ t('Current Photo') }}</p>
                                </div>
                            @endif
                            <input type="file" name="photo" id="photo" accept="image/*"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG, JPEG ({{ t('max') }} 2{{ t('MB') }})</p>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Notes') }}
                            </label>
                            <textarea name="notes" id="notes" rows="5"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('notes', $asset->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('assets.index') }}"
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
