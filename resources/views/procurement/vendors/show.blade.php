@extends('layouts.app')
@section('title', $vendor->name)
@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('procurement.vendors.index') }}"
                                class="text-slate-500 hover:text-slate-700 dark:text-gray-400 dark:hover:text-gray-300">
                                <i class="bi bi-building"></i>
                                {{ t('Vendors') }}
                            </a>
                        </li>
                        <li>
                            <span class="text-slate-400 dark:text-gray-500">/</span>
                        </li>
                        <li class="text-slate-600 dark:text-gray-300">
                            {{ $vendor->vendor_code }}
                        </li>
                    </ol>
                </nav>

                <div class="flex items-center gap-3">
                    <h2
                        class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                        {{ $vendor->name }}
                    </h2>
                    @if ($vendor->is_verified)
                        <i class="bi bi-patch-check-fill text-blue-600 text-2xl" title="{{ t('Verified') }}"></i>
                    @endif
                </div>

                <div class="mt-2 flex items-center gap-3">
                    <span class="font-mono text-slate-500 dark:text-gray-400">{{ $vendor->vendor_code }}</span>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium
                        @if ($vendor->is_active) bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                        {{ $vendor->is_active ? t('Active') : t('Inactive') }}
                    </span>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium
                        @if ($vendor->vendor_type === 'goods') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                        @elseif($vendor->vendor_type === 'services') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                        @else bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200 @endif">
                        {{ t(ucfirst($vendor->vendor_type)) }}
                    </span>
                </div>
            </div>

            <div class="mt-4 flex gap-2 md:ml-4 md:mt-0">
                @can('verify', $vendor)
                    @if (!$vendor->is_verified)
                        <form action="{{ route('procurement.vendors.verify', $vendor) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">
                                <i class="bi bi-patch-check"></i>
                                {{ t('Verify Vendor') }}
                            </button>
                        </form>
                    @endif
                @endcan

                @can('update', $vendor)
                    <form action="{{ route('procurement.vendors.toggle-active', $vendor) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md {{ $vendor->is_active ? 'bg-yellow-600 hover:bg-yellow-500' : 'bg-green-600 hover:bg-green-500' }} px-4 py-2 text-sm font-semibold text-white shadow-sm">
                            <i class="bi bi-{{ $vendor->is_active ? 'pause' : 'play' }}-circle"></i>
                            {{ $vendor->is_active ? t('Deactivate') : t('Activate') }}
                        </button>
                    </form>

                    <a href="{{ route('procurement.vendors.edit', $vendor) }}"
                        class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-pencil"></i>
                        {{ t('Edit') }}
                    </a>
                @endcan

                @can('delete', $vendor)
                    <form action="{{ route('procurement.vendors.destroy', $vendor) }}" method="POST"
                        onsubmit="return confirm('{{ t('Are you sure you want to delete this vendor?') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                            <i class="bi bi-trash"></i>
                            {{ t('Delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Contacts -->
            <div
                class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-blue-600 p-3">
                        <i class="bi bi-people h-6 w-6 text-white"></i>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                        {{ t('Total Contacts') }}</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                        {{ number_format($stats['total_contacts']) }}</p>
                    <div class="absolute inset-x-0 bottom-0 bg-blue-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <span class="font-medium text-blue-600 dark:text-blue-400">
                                {{ number_format($stats['active_contacts']) }} {{ t('Active') }}
                            </span>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Products -->
            <div
                class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-purple-600 p-3">
                        <i class="bi bi-box-seam h-6 w-6 text-white"></i>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                        {{ t('Total Products') }}</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                        {{ number_format($stats['total_products']) }}</p>
                    <div class="absolute inset-x-0 bottom-0 bg-purple-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <span class="font-medium text-purple-600 dark:text-purple-400">
                                {{ number_format($stats['available_products']) }} {{ t('Available') }}
                            </span>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Total Orders -->
            <div
                class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-green-600 p-3">
                        <i class="bi bi-cart-check h-6 w-6 text-white"></i>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                        {{ t('Total Orders') }}</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                        {{ number_format($vendor->total_orders) }}</p>
                    <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <span
                                class="font-medium text-green-600 dark:text-green-400">{{ t('Purchase Orders') }}</span>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Total Spent -->
            <div
                class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-yellow-500 p-3">
                        <i class="bi bi-cash-stack h-6 w-6 text-white"></i>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                        {{ t('Total Spent') }}</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                        {{ number_format($vendor->total_spent) }}</p>
                    <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <span class="font-medium text-yellow-600 dark:text-yellow-400">{{ $vendor->currency }}</span>
                        </div>
                    </div>
                </dd>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Vendor Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2 text-primary-600"></i>{{ t('Basic Information') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Name') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->name }}</p>
                        </div>

                        @if ($vendor->name_lo)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Name (Lao)') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->name_lo }}</p>
                            </div>
                        @endif

                        @if ($vendor->contact_person)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Contact Person') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->contact_person }}</p>
                            </div>
                        @endif

                        @if ($vendor->phone)
                            <div>
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Phone') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">
                                    <a href="tel:{{ $vendor->phone }}"
                                        class="text-primary-600 hover:text-primary-700 dark:text-primary-400">{{ $vendor->phone }}</a>
                                </p>
                            </div>
                        @endif

                        @if ($vendor->email)
                            <div>
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Email') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">
                                    <a href="mailto:{{ $vendor->email }}"
                                        class="text-primary-600 hover:text-primary-700 dark:text-primary-400">{{ $vendor->email }}</a>
                                </p>
                            </div>
                        @endif

                        @if ($vendor->tax_id)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Tax ID') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->tax_id }}</p>
                            </div>
                        @endif

                        @if ($vendor->company_registration)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Company Registration') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->company_registration }}</p>
                            </div>
                        @endif

                        @if ($vendor->website)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Website') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">
                                    <a href="{{ $vendor->website }}" target="_blank"
                                        class="text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                        {{ $vendor->website }}
                                        <i class="bi bi-box-arrow-up-right text-xs ml-1"></i>
                                    </a>
                                </p>
                            </div>
                        @endif

                        @if ($vendor->address)
                            <div class="md:col-span-2">
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Address') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->address }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Performance & Rating -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-star mr-2 text-primary-600"></i>{{ t('Performance & Rating') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Rating') }}</label>
                            <div class="flex items-center gap-2 mt-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $vendor->rating ? '-fill' : '' }} text-yellow-500 text-lg"></i>
                                @endfor
                                <span class="text-slate-700 dark:text-gray-200 font-semibold ml-1">
                                    {{ number_format($vendor->rating, 1) }} / 5.0
                                </span>
                            </div>
                        </div>

                        @if ($vendor->performance_rating)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Performance Rating') }}</label>
                                <p class="mt-1">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if ($vendor->performance_rating === 'excellent') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @elseif($vendor->performance_rating === 'good') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($vendor->performance_rating === 'average') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                        {{ t(ucfirst($vendor->performance_rating)) }}
                                    </span>
                                </p>
                            </div>
                        @endif

                        @if ($vendor->payment_terms)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Payment Terms') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->payment_terms }}</p>
                            </div>
                        @endif

                        <div>
                            <label
                                class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Currency') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $vendor->currency }}</p>
                        </div>
                    </div>
                </div>

                <!-- Product Categories -->
                @if ($vendor->product_categories && count($vendor->product_categories) > 0)
                    <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                            <i class="bi bi-tags mr-2 text-primary-600"></i>{{ t('Product Categories') }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($vendor->product_categories as $category)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                    {{ $category }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Contacts -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                            <i class="bi bi-people mr-2 text-primary-600"></i>{{ t('Contacts') }}
                        </h3>
                        @can('update', $vendor)
                            <button
                                class="inline-flex items-center gap-1 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <i class="bi bi-plus-lg"></i>
                                {{ t('Add Contact') }}
                            </button>
                        @endcan
                    </div>

                    @if ($vendor->contacts->count() > 0)
                        <div class="space-y-4">
                            @foreach ($vendor->contacts as $contact)
                                <div
                                    class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-dark-700/50 transition-colors">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="font-semibold text-slate-700 dark:text-gray-200">
                                                    {{ $contact->name }}</h4>
                                                @if ($contact->is_primary)
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                                        {{ t('Primary') }}
                                                    </span>
                                                @endif
                                                @if (!$contact->is_active)
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200">
                                                        {{ t('Inactive') }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if ($contact->position)
                                                <p class="text-sm text-slate-600 dark:text-gray-400 mt-1">
                                                    {{ $contact->position }}</p>
                                            @endif
                                            <div class="mt-2 space-y-1">
                                                @if ($contact->email)
                                                    <p class="text-sm text-slate-600 dark:text-gray-400">
                                                        <i class="bi bi-envelope text-slate-400"></i>
                                                        <a href="mailto:{{ $contact->email }}"
                                                            class="text-primary-600 hover:text-primary-700 dark:text-primary-400 ml-1">{{ $contact->email }}</a>
                                                    </p>
                                                @endif
                                                @if ($contact->phone)
                                                    <p class="text-sm text-slate-600 dark:text-gray-400">
                                                        <i class="bi bi-telephone text-slate-400"></i>
                                                        <a href="tel:{{ $contact->phone }}"
                                                            class="text-primary-600 hover:text-primary-700 dark:text-primary-400 ml-1">{{ $contact->phone }}</a>
                                                    </p>
                                                @endif
                                                @if ($contact->mobile)
                                                    <p class="text-sm text-slate-600 dark:text-gray-400">
                                                        <i class="bi bi-phone text-slate-400"></i>
                                                        <a href="tel:{{ $contact->mobile }}"
                                                            class="text-primary-600 hover:text-primary-700 dark:text-primary-400 ml-1">{{ $contact->mobile }}</a>
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        @can('update', $vendor)
                                            <button
                                                class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-300">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-slate-600 dark:text-gray-400 py-4">{{ t('No contacts added yet') }}
                        </p>
                    @endif
                </div>

                <!-- Products -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                            <i class="bi bi-box-seam mr-2 text-primary-600"></i>{{ t('Products') }}
                        </h3>
                        @can('update', $vendor)
                            <button
                                class="inline-flex items-center gap-1 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <i class="bi bi-plus-lg"></i>
                                {{ t('Add Product') }}
                            </button>
                        @endcan
                    </div>

                    @if ($vendor->products->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th
                                            class="px-3 py-3 text-left text-xs font-medium text-slate-600 dark:text-gray-300 uppercase tracking-wider">
                                            {{ t('Product Name') }}</th>
                                        <th
                                            class="px-3 py-3 text-left text-xs font-medium text-slate-600 dark:text-gray-300 uppercase tracking-wider">
                                            {{ t('Code') }}</th>
                                        <th
                                            class="px-3 py-3 text-left text-xs font-medium text-slate-600 dark:text-gray-300 uppercase tracking-wider">
                                            {{ t('Category') }}</th>
                                        <th
                                            class="px-3 py-3 text-right text-xs font-medium text-slate-600 dark:text-gray-300 uppercase tracking-wider">
                                            {{ t('Unit Price') }}</th>
                                        <th
                                            class="px-3 py-3 text-center text-xs font-medium text-slate-600 dark:text-gray-300 uppercase tracking-wider">
                                            {{ t('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($vendor->products as $product)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50">
                                            <td class="px-3 py-4 text-sm text-slate-700 dark:text-gray-200">
                                                {{ $product->product_name }}
                                            </td>
                                            <td class="px-3 py-4 text-sm text-slate-600 dark:text-gray-400">
                                                {{ $product->product_code ?? '-' }}
                                            </td>
                                            <td class="px-3 py-4 text-sm text-slate-600 dark:text-gray-400">
                                                {{ $product->category ?? '-' }}
                                            </td>
                                            <td class="px-3 py-4 text-sm text-right text-slate-700 dark:text-gray-200">
                                                {{ number_format($product->unit_price, 2) }} {{ $product->currency }}
                                            </td>
                                            <td class="px-3 py-4 text-sm text-center">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                    {{ $product->is_available ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200' }}">
                                                    {{ $product->is_available ? t('Available') : t('Unavailable') }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-slate-600 dark:text-gray-400 py-4">{{ t('No products added yet') }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Right Column: Timeline & Notes -->
            <div class="space-y-6">
                <!-- Additional Information -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-square mr-2 text-primary-600"></i>{{ t('Additional Information') }}
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label
                                class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Created By') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">
                                {{ $vendor->creator ? $vendor->creator->name : '-' }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Created At') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">
                                {{ $vendor->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        @if ($vendor->verified_at)
                            <div>
                                <label
                                    class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Verified At') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">
                                    {{ $vendor->verified_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <label
                                class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Last Updated') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">
                                {{ $vendor->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if ($vendor->notes)
                    <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                            <i class="bi bi-file-text mr-2 text-primary-600"></i>{{ t('Notes') }}
                        </h3>
                        <p class="text-slate-700 dark:text-gray-200 whitespace-pre-line">{{ $vendor->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
