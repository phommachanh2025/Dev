@extends('layouts.app')
@section('title', t('Vendors'))
@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-2 text-primary-600"></i>
                    {{ t('Vendor Management') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-gray-300">
                    {{ t('Manage suppliers and service providers') }}
                </p>
            </div>
            @can('create', App\Models\Vendor::class)
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ route('procurement.vendors.create') }}"
                        class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        <i class="bi bi-plus-lg"></i>
                        {{ t('Add New Vendor') }}
                    </a>
                </div>
            @endcan
        </div>

        <!-- Stats Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-graph-up mr-2 text-primary-300"></i>{{ t('Vendor Statistics') }}
            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Vendors -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-600 p-3">
                            <i class="bi bi-building h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Total Vendors') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($vendors->total()) }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-primary-600 dark:text-primary-400">{{ t('All Vendors') }}</span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Active Vendors -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-600 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Active Vendors') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($vendors->where('is_active', true)->count()) }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="{{ route('procurement.vendors.index', ['is_active' => '1']) }}"
                                    class="font-medium text-green-600 hover:text-green-500 dark:text-green-400 dark:hover:text-green-300">{{ t('View All') }}</a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Verified Vendors -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-blue-600 p-3">
                            <i class="bi bi-patch-check h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Verified Vendors') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($vendors->where('is_verified', true)->count()) }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-blue-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="{{ route('procurement.vendors.index', ['is_verified' => '1']) }}"
                                    class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">{{ t('View All') }}</a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Top Rated -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-star-fill h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Top Rated') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($vendors->where('rating', '>=', 4.0)->count()) }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-yellow-600 dark:text-yellow-400">{{ t('4+ Rating') }}</span>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="mb-8">
            <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                    <i class="bi bi-funnel mr-2 text-primary-600"></i>{{ t('Filter Vendors') }}
                </h4>
                <form method="GET" action="{{ route('procurement.vendors.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            {{ t('Search') }}
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="{{ t('Name, code, contact, email...') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <!-- Vendor Type -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            {{ t('Vendor Type') }}
                        </label>
                        <select name="vendor_type"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            @foreach ($vendorTypes as $type)
                                <option value="{{ $type }}" {{ request('vendor_type') == $type ? 'selected' : '' }}>
                                    {{ t(ucfirst($type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Active Status -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            {{ t('Status') }}
                        </label>
                        <select name="is_active"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>
                                {{ t('Active') }}
                            </option>
                            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>
                                {{ t('Inactive') }}
                            </option>
                        </select>
                    </div>

                    <!-- Verified Status -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            {{ t('Verification') }}
                        </label>
                        <select name="is_verified"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            <option value="1" {{ request('is_verified') === '1' ? 'selected' : '' }}>
                                {{ t('Verified') }}
                            </option>
                            <option value="0" {{ request('is_verified') === '0' ? 'selected' : '' }}>
                                {{ t('Not Verified') }}
                            </option>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                            <i class="bi bi-search"></i>
                            {{ t('Search') }}
                        </button>
                        <a href="{{ route('procurement.vendors.index') }}"
                            class="inline-flex items-center gap-2 rounded-md bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 text-sm font-semibold shadow-sm">
                            <i class="bi bi-x-lg"></i>
                            {{ t('Clear') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Vendors List -->
        @if ($vendors->count() > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                    <i class="bi bi-grid mr-2 text-primary-300"></i>{{ t('All Vendors') }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($vendors as $vendor)
                        <div
                            class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl hover:shadow-xl transition-shadow overflow-hidden">
                            <!-- Vendor Header -->
                            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                                        <a href="{{ route('procurement.vendors.show', $vendor) }}"
                                            class="hover:text-primary-600 dark:hover:text-primary-400">
                                            {{ $vendor->name }}
                                        </a>
                                    </h3>
                                    @if ($vendor->is_verified)
                                        <i class="bi bi-patch-check-fill text-blue-600 text-xl"
                                            title="{{ t('Verified') }}"></i>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400 mb-2">
                                    <span class="font-mono">{{ $vendor->vendor_code }}</span>
                                    <span>•</span>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        @if ($vendor->is_active) bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                        {{ $vendor->is_active ? t('Active') : t('Inactive') }}
                                    </span>
                                </div>

                                <!-- Rating -->
                                @if ($vendor->rating > 0)
                                    <div class="flex items-center gap-1 mb-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="bi bi-star{{ $i <= $vendor->rating ? '-fill' : '' }} text-yellow-500 text-sm"></i>
                                        @endfor
                                        <span class="text-xs text-slate-600 dark:text-gray-400 ml-1">
                                            ({{ number_format($vendor->rating, 1) }})
                                        </span>
                                    </div>
                                @endif

                                <!-- Vendor Type Badge -->
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    @if ($vendor->vendor_type === 'goods') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                    @elseif($vendor->vendor_type === 'services') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                                    @else bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200 @endif">
                                    {{ t(ucfirst($vendor->vendor_type)) }}
                                </span>
                            </div>

                            <!-- Vendor Details -->
                            <div class="p-5 space-y-3">
                                <!-- Contact Person -->
                                @if ($vendor->contact_person)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="bi bi-person text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            {{ $vendor->contact_person }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Email -->
                                @if ($vendor->email)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="bi bi-envelope text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400 truncate">
                                            {{ $vendor->email }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Phone -->
                                @if ($vendor->phone)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="bi bi-telephone text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            {{ $vendor->phone }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Stats -->
                                <div
                                    class="flex items-center justify-between text-sm pt-2 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-people text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            {{ $vendor->contacts->count() }} {{ t('contacts') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-box-seam text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            {{ $vendor->products->count() }} {{ t('products') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Performance & Orders -->
                                @if ($vendor->total_orders > 0)
                                    <div class="text-sm pt-2 border-t border-gray-200 dark:border-gray-700">
                                        <div class="flex justify-between mb-1">
                                            <span class="text-slate-600 dark:text-gray-400">
                                                {{ t('Total Orders') }}:
                                            </span>
                                            <span class="font-semibold text-slate-600 dark:text-gray-300">
                                                {{ number_format($vendor->total_orders) }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-600 dark:text-gray-400">
                                                {{ t('Total Spent') }}:
                                            </span>
                                            <span class="font-semibold text-slate-600 dark:text-gray-300">
                                                {{ number_format($vendor->total_spent) }} {{ $vendor->currency }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div
                                class="px-5 py-3 bg-gray-50 dark:bg-dark-700/50 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex gap-2">
                                    <a href="{{ route('procurement.vendors.show', $vendor) }}"
                                        class="flex-1 text-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                        {{ t('View Details') }}
                                    </a>
                                    @can('update', $vendor)
                                        <a href="{{ route('procurement.vendors.edit', $vendor) }}"
                                            class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-slate-700 dark:text-gray-300 px-4 py-2 rounded text-sm font-medium transition-colors">
                                            {{ t('Edit') }}
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $vendors->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-lg bg-white dark:bg-dark-800 p-12 text-center shadow-lg dark:shadow-2xl">
                <i class="bi bi-building text-6xl text-gray-400 dark:text-gray-500 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-2">{{ t('No vendors found') }}</h3>
                <p class="text-slate-600 dark:text-gray-400 mb-4">
                    {{ t('Get started by adding your first vendor') }}
                </p>
                @can('create', App\Models\Vendor::class)
                    <a href="{{ route('procurement.vendors.create') }}"
                        class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        <i class="bi bi-plus-lg"></i>
                        {{ t('Add New Vendor') }}
                    </a>
                @endcan
            </div>
        @endif
    </div>
@endsection
