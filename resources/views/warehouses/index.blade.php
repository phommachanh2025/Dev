@extends('layouts.app')

@section('title', t('Warehouses'))

@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-3"></i>{{ t('Warehouses') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Manage all warehouses') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                @can('create', App\Models\Warehouse::class)
                    <a href="{{ route('warehouses.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-plus-lg mr-2"></i>
                        {{ t('Create Warehouse') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg border border-slate-200 dark:border-dark-700 p-4">
            <form method="GET" action="{{ route('warehouses.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Search') }}
                    </label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="ຊື່, ລະຫັດ, ທີ່ຢູ່..."
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Status') }}
                    </label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        <option value="">
                            {{ t('All') }}
                        </option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                            {{ t('Active') }}
                        </option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                            {{ t('Inactive') }}
                        </option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                            {{ t('Maintenance') }}
                        </option>
                    </select>
                </div>

                <!-- Type Filter -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Type') }}
                    </label>
                    <select name="type" id="type"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        <option value="">{{ t('All') }}</option>
                        <option value="main" {{ request('type') == 'main' ? 'selected' : '' }}>{{ t('Main') }}
                        </option>
                        <option value="branch" {{ request('type') == 'branch' ? 'selected' : '' }}>{{ t('Branch') }}
                        </option>
                        <option value="transit" {{ request('type') == 'transit' ? 'selected' : '' }}>{{ t('Transit') }}
                        </option>
                        <option value="returns" {{ request('type') == 'returns' ? 'selected' : '' }}>{{ t('Returns') }}
                        </option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white text-sm font-medium rounded-md">
                        <i class="bi bi-search mr-1"></i> {{ t('Search') }}
                    </button>
                    <a href="{{ route('warehouses.index') }}"
                        class="px-4 py-2 bg-gray-200 dark:bg-dark-700 hover:bg-gray-300 dark:hover:bg-dark-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-md">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Warehouses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($warehouses as $warehouse)
                <div
                    class="bg-white dark:bg-dark-800 shadow-md rounded-lg border border-slate-200 dark:border-dark-700 overflow-hidden hover:shadow-lg transition-shadow">
                    <!-- Header -->
                    <div class="p-5 border-b border-slate-200 dark:border-dark-700">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{ $warehouse->name }}
                                    </h3>
                                    @if ($warehouse->is_main)
                                        <span
                                            class="px-2 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded">
                                            {{ t('Main') }}
                                        </span>
                                    @endif
                                </div>
                                @if ($warehouse->name_lo)
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $warehouse->name_lo }}</p>
                                @endif
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                    <i class="bi bi-tag mr-1"></i>{{ $warehouse->code }}
                                </p>
                            </div>
                            <!-- Status Badge -->
                            <span
                                class="px-2.5 py-1 text-xs font-medium rounded-full
                                @if ($warehouse->status === 'active') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                @elseif($warehouse->status === 'inactive') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 @endif">
                                @if ($warehouse->status === 'active')
                                    {{ t('Active') }}
                                @elseif($warehouse->status === 'inactive')
                                    {{ t('Inactive') }}
                                @else
                                    {{ t('Maintenance') }}
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-5 space-y-3">
                        <!-- Type -->
                        <div class="flex items-center text-sm">
                            <i class="bi bi-building text-gray-400 mr-2"></i>
                            <span class="text-gray-600 dark:text-gray-400">
                                @if ($warehouse->type === 'main')
                                    {{ t('Main Warehouse') }}
                                @elseif($warehouse->type === 'branch')
                                    {{ t('Branch Warehouse') }}
                                @elseif($warehouse->type === 'transit')
                                    {{ t('Transit Warehouse') }}
                                @else
                                    {{ t('Returns Warehouse') }}
                                @endif
                            </span>
                        </div>

                        <!-- Address -->
                        <div class="flex items-start text-sm">
                            <i class="bi bi-geo-alt text-gray-400 mr-2 mt-0.5"></i>
                            <span class="text-gray-600 dark:text-gray-400 line-clamp-2">{{ $warehouse->address }}</span>
                        </div>

                        <!-- Manager -->
                        @if ($warehouse->manager)
                            <div class="flex items-center text-sm">
                                <i class="bi bi-person-badge text-gray-400 mr-2"></i>
                                <span class="text-gray-600 dark:text-gray-400">{{ $warehouse->manager->name }}</span>
                            </div>
                        @endif

                        <!-- Capacity -->
                        @if ($warehouse->total_capacity)
                            <div class="mt-3 pt-3 border-t border-slate-200 dark:border-dark-700">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    <span>
                                        {{ t('Capacity Usage') }}
                                    </span>
                                    <span>{{ number_format($warehouse->getCapacityPercentage(), 1) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all
                                        @if ($warehouse->getCapacityPercentage() >= 90) bg-red-500
                                        @elseif($warehouse->getCapacityPercentage() >= 75) bg-yellow-500
                                        @else bg-green-500 @endif"
                                        style="width: {{ min($warehouse->getCapacityPercentage(), 100) }}%">
                                    </div>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <span>{{ number_format($warehouse->used_capacity, 0) }} m²</span>
                                    <span>{{ number_format($warehouse->total_capacity, 0) }} m²</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Footer -->
                    <div
                        class="px-5 py-3 bg-gray-50 dark:bg-dark-700 border-t border-slate-200 dark:border-dark-600 flex justify-between items-center">
                        <div class="flex gap-2">
                            @can('view', $warehouse)
                                <a href="{{ route('warehouses.show', $warehouse) }}"
                                    class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                    <i class="bi bi-eye mr-1"></i>
                                    {{ t('View') }}
                                </a>
                            @endcan
                            @can('update', $warehouse)
                                <a href="{{ route('warehouses.edit', $warehouse) }}"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    <i class="bi bi-pencil mr-1"></i>
                                    {{ t('Edit') }}
                                </a>
                            @endcan
                        </div>
                        @can('delete', $warehouse)
                            <form method="POST" action="{{ route('warehouses.destroy', $warehouse) }}"
                                onsubmit="return confirm('ແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບສາງນີ້? / Are you sure you want to delete this warehouse?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                    <i class="bi bi-trash mr-1"></i>
                                    {{ t('Delete') }}
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div
                        class="text-center py-12 bg-white dark:bg-dark-800 rounded-lg border border-slate-200 dark:border-dark-700">
                        <i class="bi bi-building text-gray-400 text-5xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                            {{ t('No warehouses found') }}
                        </h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">
                            {{ t('There are no warehouses to display. Please create a new warehouse to get started.') }}
                        </p>
                        @can('create', App\Models\Warehouse::class)
                            <a href="{{ route('warehouses.create') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500">
                                <i class="bi bi-plus-lg mr-2"></i>
                                {{ t('Create Warehouse') }}
                            </a>
                        @endcan
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($warehouses->hasPages())
            <div class="mt-6">
                {{ $warehouses->links() }}
            </div>
        @endif
    </div>
@endsection
