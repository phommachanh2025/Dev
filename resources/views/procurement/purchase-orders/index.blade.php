@extends('layouts.app')
@section('title', t('Purchase Orders'))
@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-cart mr-2 text-primary-600"></i>
                    {{ t('Purchase Orders') }}
                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-gray-300">
                    {{ t('Manage purchase orders and track deliveries') }}
                </p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-graph-up mr-2 text-primary-300"></i>{{ t('PO Statistics') }}
            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-600 p-3">
                            <i class="bi bi-cart h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Total POs') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">{{ number_format($purchaseOrders->total()) }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-primary-600 dark:text-primary-400">{{ t('All Orders') }}</span>
                            </div>
                        </div>
                    </dd>
                </div>

                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-blue-600 p-3">
                            <i class="bi bi-send h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Sent/Confirmed') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($purchaseOrders->whereIn('status', ['sent', 'confirmed'])->count()) }}
                        </p>
                        <div class="absolute inset-x-0 bottom-0 bg-blue-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="{{ route('procurement.purchase-orders.index', ['status' => 'confirmed']) }}"
                                    class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400">{{ t('View All') }}</a>
                            </div>
                        </div>
                    </dd>
                </div>

                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-600 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Received') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($purchaseOrders->where('status', 'received')->count()) }}
                        </p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="{{ route('procurement.purchase-orders.index', ['status' => 'received']) }}"
                                    class="font-medium text-green-600 hover:text-green-500 dark:text-green-400">{{ t('View All') }}</a>
                            </div>
                        </div>
                    </dd>
                </div>

                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-clock-history h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Partial') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            {{ number_format($purchaseOrders->where('status', 'partial')->count()) }}
                        </p>
                        <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="{{ route('procurement.purchase-orders.index', ['status' => 'partial']) }}"
                                    class="font-medium text-yellow-600 hover:text-yellow-500 dark:text-yellow-400">{{ t('View All') }}</a>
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
                    <i class="bi bi-funnel mr-2 text-primary-600"></i>{{ t('Filter Purchase Orders') }}
                </h4>
                <form method="GET" action="{{ route('procurement.purchase-orders.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">{{ t('Search') }}</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="{{ t('PO number, reference...') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">{{ t('Status') }}</label>
                        <select name="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ t(ucfirst($status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">{{ t('Vendor') }}</label>
                        <select name="vendor_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            @foreach ($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">{{ t('Payment Status') }}</label>
                        <select name="payment_status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('All') }}</option>
                            @foreach ($paymentStatuses as $paymentStatus)
                                <option value="{{ $paymentStatus }}" {{ request('payment_status') == $paymentStatus ? 'selected' : '' }}>
                                    {{ t(ucfirst($paymentStatus)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            <i class="bi bi-search"></i>{{ t('Search') }}
                        </button>
                        <a href="{{ route('procurement.purchase-orders.index') }}"
                            class="inline-flex items-center gap-2 rounded-md bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 text-sm font-semibold shadow-sm">
                            <i class="bi bi-x-lg"></i>{{ t('Clear') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- PO List -->
        @if ($purchaseOrders->count() > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                    <i class="bi bi-grid mr-2 text-primary-300"></i>{{ t('All Purchase Orders') }}
                </h3>
                <div class="grid grid-cols-1 gap-6">
                    @foreach ($purchaseOrders as $po)
                        <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl hover:shadow-xl transition-shadow overflow-hidden">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                                                <a href="{{ route('procurement.purchase-orders.show', $po) }}"
                                                    class="hover:text-primary-600 dark:hover:text-primary-400">
                                                    {{ $po->title }}
                                                </a>
                                            </h3>
                                        </div>
                                        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400 mb-2">
                                            <span class="font-mono">{{ $po->po_number }}</span>
                                            <span>•</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                @if ($po->status === 'draft') bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                @elseif($po->status === 'sent') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                @elseif($po->status === 'confirmed') bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200
                                                @elseif($po->status === 'partial') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                @elseif($po->status === 'received') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                @elseif($po->status === 'completed') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                                {{ t(ucfirst($po->status)) }}
                                            </span>
                                            <span>•</span>
                                            <span><i class="bi bi-building"></i> {{ $po->vendor->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                @if ($po->payment_status === 'unpaid') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                @elseif($po->payment_status === 'partially_paid') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                                @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 @endif">
                                                {{ t(ucfirst($po->payment_status)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                            {{ number_format($po->total_amount) }}
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ $po->currency }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 p-4 bg-gray-50 dark:bg-dark-700/50 rounded-lg">
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ t('Items') }}</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">{{ $po->items->count() }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ t('Order Date') }}</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">{{ $po->order_date->format('d/m/Y') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ t('Expected Delivery') }}</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            {{ $po->expected_delivery_date ? $po->expected_delivery_date->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ t('Payment') }}</div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            {{ $po->total_amount > 0 ? number_format(($po->amount_paid / $po->total_amount) * 100, 0) : 0 }}%
                                        </div>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('procurement.purchase-orders.show', $po) }}"
                                        class="flex-1 text-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                        {{ t('View Details') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">{{ $purchaseOrders->links() }}</div>
            </div>
        @else
            <div class="rounded-lg bg-white dark:bg-dark-800 p-12 text-center shadow-lg dark:shadow-2xl">
                <i class="bi bi-cart text-6xl text-gray-400 dark:text-gray-500 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-2">{{ t('No purchase orders found') }}</h3>
                <p class="text-slate-600 dark:text-gray-400">{{ t('Purchase orders will appear here once created') }}</p>
            </div>
        @endif
    </div>
@endsection
