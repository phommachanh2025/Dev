@extends('layouts.app')

@section('title', $warehouse->name . ' - ' . t('Warehouse Details'))

@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100">
                        <i class="bi bi-building mr-2"></i>{{ $warehouse->name }}
                    </h2>
                    @if($warehouse->is_main)
                        <span class="px-3 py-1 text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded-full">
                            <i class="bi bi-star-fill mr-1"></i>{{ t('Main') }}
                        </span>
                    @endif
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        @if($warehouse->status === 'active') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @elseif($warehouse->status === 'inactive') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                        @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                        @endif">
                        @if($warehouse->status === 'active') <i class="bi bi-check-circle-fill mr-1"></i>{{ t('Active') }}
                        @elseif($warehouse->status === 'inactive') <i class="bi bi-x-circle-fill mr-1"></i>{{ t('Inactive') }}
                        @else <i class="bi bi-tools mr-1"></i>{{ t('Maintenance') }}
                        @endif
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <i class="bi bi-tag mr-1"></i>{{ $warehouse->code }}
                    @if($warehouse->name_lo)
                        <span class="mx-2">•</span>{{ $warehouse->name_lo }}
                    @endif
                </p>
            </div>
            <div class="mt-4 flex gap-3 md:ml-4 md:mt-0">
                <a href="{{ route('warehouses.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>{{ t('Back') }}
                </a>
                @can('update', $warehouse)
                    <a href="{{ route('warehouses.edit', $warehouse) }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500">
                        <i class="bi bi-pencil mr-2"></i>{{ t('Edit') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Locations -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Locations') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_locations'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ $stats['active_locations'] }} {{ t('Active') }}
                        </p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                        <i class="bi bi-pin-map text-2xl text-blue-600 dark:text-blue-300"></i>
                    </div>
                </div>
            </div>

            <!-- Inventory Items -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Items') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_inventory_items'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ t('Total inventory') }}
                        </p>
                    </div>
                    <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                        <i class="bi bi-box-seam text-2xl text-green-600 dark:text-green-300"></i>
                    </div>
                </div>
            </div>

            <!-- Inventory Value -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Value') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            ₭{{ number_format($stats['total_inventory_value'], 0) }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            LAK
                        </p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                        <i class="bi bi-currency-dollar text-2xl text-purple-600 dark:text-purple-300"></i>
                    </div>
                </div>
            </div>

            <!-- Low Stock -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Alerts') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['low_stock_items'] + $stats['expiring_soon'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ $stats['low_stock_items'] }} {{ t('Low Stock Items') }}, {{ $stats['expiring_soon'] }} {{ t('Expiring Soon') }}
                        </p>
                    </div>
                    <div class="p-3 bg-red-100 dark:bg-red-900 rounded-full">
                        <i class="bi bi-exclamation-triangle text-2xl text-red-600 dark:text-red-300"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Warehouse Details -->
                <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            <i class="bi bi-info-circle mr-2"></i>{{ t('Warehouse Information') }}
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Type') }}</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    @if($warehouse->type === 'main') {{ t('Main Warehouse') }}
                                    @elseif($warehouse->type === 'branch') {{ t('Branch Warehouse') }}
                                    @elseif($warehouse->type === 'transit') {{ t('Transit Warehouse') }}
                                    @else {{ t('Returns Warehouse') }}
                                    @endif
                                </p>
                            </div>
                            @if($warehouse->manager)
                                <div>
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Manager') }}</p>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $warehouse->manager->name }}</p>
                                </div>
                            @endif
                        </div>

                        @if($warehouse->description)
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Description') }}</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $warehouse->description }}</p>
                            </div>
                        @endif

                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ t('Address') }}</p>
                            <p class="text-sm text-gray-900 dark:text-white">
                                <i class="bi bi-geo-alt mr-1 text-gray-400"></i>{{ $warehouse->address }}
                            </p>
                            @if($warehouse->district || $warehouse->province)
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 ml-5">
                                    @if($warehouse->district){{ $warehouse->district }}@endif
                                    @if($warehouse->province), {{ $warehouse->province }}@endif
                                </p>
                            @endif
                        </div>

                        @if($warehouse->phone || $warehouse->email)
                            <div class="grid grid-cols-2 gap-4">
                                @if($warehouse->phone)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Phone') }}</p>
                                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                            <i class="bi bi-telephone mr-1"></i>{{ $warehouse->phone }}
                                        </p>
                                    </div>
                                @endif
                                @if($warehouse->email)
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Email') }}</p>
                                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                            <i class="bi bi-envelope mr-1"></i>{{ $warehouse->email }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Locations -->
                <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            <i class="bi bi-pin-map mr-2"></i>{{ t('Warehouse Locations') }}
                        </h3>
                        <a href="{{ route('warehouses.locations.create', $warehouse) }}"
                            class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                            <i class="bi bi-plus-lg mr-1"></i>{{ t('Add Location') }}
                        </a>
                    </div>
                    <div class="p-6">
                        @if($warehouse->locations->count() > 0)
                            <div class="space-y-3">
                                @foreach($warehouse->locations as $location)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $location->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $location->code }} • {{ $location->inventories_count }} {{ t('items') }}
                                            </p>
                                        </div>
                                        <span class="px-2 py-1 text-xs font-medium rounded
                                            @if($location->status === 'active') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                            @endif">
                                            {{ ucfirst($location->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="bi bi-pin-map text-gray-400 text-4xl"></i>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ t('No locations yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Inventory -->
                <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            <i class="bi bi-box-seam mr-2"></i>{{ t('Recent Inventory') }}
                        </h3>
                        <a href="{{ route('inventory.by-warehouse', $warehouse) }}"
                            class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                            {{ t('View All') }} <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="p-6">
                        @if($warehouse->inventories->count() > 0)
                            <div class="space-y-3">
                                @foreach($warehouse->inventories as $inventory)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900 dark:text-white">
                                                {{ $inventory->asset->name ?? 'N/A' }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $inventory->sku ?? 'N/A' }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ number_format($inventory->quantity, 0) }} {{ $inventory->unit }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ number_format($inventory->available_quantity, 0) }} {{ t('available') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="bi bi-box-seam text-gray-400 text-4xl"></i>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ t('No inventory yet') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Capacity -->
                @if($warehouse->total_capacity)
                    <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-6">
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">
                            <i class="bi bi-rulers mr-1"></i>{{ t('Warehouse Capacity') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">{{ t('Used') }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($warehouse->used_capacity, 0) }} m²</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">{{ t('Available') }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($warehouse->getAvailableCapacity(), 0) }} m²</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400">{{ t('Total') }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($warehouse->total_capacity, 0) }} m²</span>
                            </div>

                            <div class="pt-3">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    <span>{{ t('Usage') }}</span>
                                    <span>{{ number_format($warehouse->getCapacityPercentage(), 1) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-3">
                                    <div class="h-3 rounded-full transition-all
                                        @if($warehouse->getCapacityPercentage() >= 90) bg-red-500
                                        @elseif($warehouse->getCapacityPercentage() >= 75) bg-yellow-500
                                        @else bg-green-500
                                        @endif"
                                        style="width: {{ min($warehouse->getCapacityPercentage(), 100) }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">
                        <i class="bi bi-lightning mr-1"></i>{{ t('Quick Actions') }}
                    </h3>
                    <div class="space-y-2">
                        <a href="{{ route('stock-movements.create') }}?warehouse={{ $warehouse->id }}"
                            class="flex items-center p-3 bg-gray-50 dark:bg-dark-700 hover:bg-gray-100 dark:hover:bg-dark-600 rounded-lg text-sm text-gray-700 dark:text-gray-300">
                            <i class="bi bi-arrow-left-right mr-3 text-lg"></i>
                            {{ t('Move Stock') }}
                        </a>
                        <a href="{{ route('stock-adjustments.create') }}?warehouse={{ $warehouse->id }}"
                            class="flex items-center p-3 bg-gray-50 dark:bg-dark-700 hover:bg-gray-100 dark:hover:bg-dark-600 rounded-lg text-sm text-gray-700 dark:text-gray-300">
                            <i class="bi bi-clipboard-check mr-3 text-lg"></i>
                            {{ t('Adjust Stock') }}
                        </a>
                        <a href="{{ route('inventory.by-warehouse', $warehouse) }}"
                            class="flex items-center p-3 bg-gray-50 dark:bg-dark-700 hover:bg-gray-100 dark:hover:bg-dark-600 rounded-lg text-sm text-gray-700 dark:text-gray-300">
                            <i class="bi bi-list-ul mr-3 text-lg"></i>
                            {{ t('View Inventory') }}
                        </a>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="bg-white dark:bg-dark-800 shadow rounded-lg border border-slate-200 dark:border-dark-700 p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">
                        <i class="bi bi-clock-history mr-1"></i>{{ t('Timestamps') }}
                    </h3>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-400">
                        <p>{{ t('Created') }}: {{ $warehouse->created_at->format('d/m/Y H:i') }}</p>
                        <p>{{ t('Updated') }}: {{ $warehouse->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
