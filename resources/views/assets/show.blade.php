@extends('layouts.app')

@section('title', t('Asset Details') . ' - ' . t('Asset Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-box-seam-fill mr-2 text-primary-600"></i>
                    {{ $asset->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Asset Number') }}: {{ $asset->asset_number }}
                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <a href="{{ route('assets.edit', $asset) }}"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-700">
                    <i class="bi bi-pencil mr-2"></i>
                    {{ t('Edit') }}
                </a>
                <a href="{{ route('assets.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back') }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Asset Details Card -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-info-circle mr-2"></i>
                            {{ t('Asset Information') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Asset Number') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $asset->asset_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Category') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $asset->category->name ?? '-' }}
                                    </span>
                                </dd>
                            </div>
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Asset Name') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">{{ $asset->name }}</dd>
                            </div>
                            @if($asset->description)
                            <div class="md:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Description') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $asset->description }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Brand') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $asset->brand ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Model') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $asset->model ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Serial Number') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $asset->serial_number ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('QR Code') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $asset->qr_code ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Purchase Information Card -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-receipt mr-2"></i>
                            {{ t('Purchase Information') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Purchase Date') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->purchase_date ? $asset->purchase_date->format('d M Y') : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Supplier') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->supplier->name ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Purchase Price') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                    @if($asset->purchase_price)
                                        {{ number_format($asset->purchase_price, 2) }} {{ $asset->currency }}
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Current Value') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">
                                    @if($asset->current_value)
                                        {{ number_format($asset->current_value, 2) }} {{ $asset->currency }}
                                    @elseif($asset->depreciated_value)
                                        <span class="text-amber-600 dark:text-amber-400">
                                            {{ number_format($asset->depreciated_value, 2) }} {{ $asset->currency }}
                                            <span class="text-xs">({{ t('Calculated') }})</span>
                                        </span>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Warranty End Date') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    @if($asset->warranty_expiry)
                                        {{ $asset->warranty_expiry->format('d M Y') }}
                                        @if($asset->is_under_warranty)
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                <i class="bi bi-shield-check mr-1"></i>
                                                {{ t('Under Warranty') }}
                                            </span>
                                        @elseif($asset->warranty_expiring_soon)
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200">
                                                <i class="bi bi-exclamation-triangle mr-1"></i>
                                                {{ t('Expiring Soon') }}
                                            </span>
                                        @else
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                <i class="bi bi-x-circle mr-1"></i>
                                                {{ t('Expired') }}
                                            </span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Location & Status Card -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-geo-alt mr-2"></i>
                            {{ t('Location') }} {{ t('and') }} {{ t('Status') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Storage Locations') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->location->name ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Status') }}</dt>
                                <dd class="mt-1">
                                    @php
                                        $statusColors = [
                                            'available' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                            'in_use' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                            'maintenance' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                            'retired' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                            'disposed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ t(ucfirst($asset->status)) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Condition') }}</dt>
                                <dd class="mt-1">
                                    @php
                                        $conditionColors = [
                                            'excellent' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                            'good' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                            'fair' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                            'poor' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
                                            'damaged' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $conditionColors[$asset->condition] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ t(ucfirst($asset->condition)) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Created By') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->creator->name ?? '-' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Notes Card -->
                @if($asset->notes)
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-sticky mr-2"></i>
                            {{ t('Notes') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-sm text-gray-900 dark:text-gray-100 whitespace-pre-wrap">{{ $asset->notes }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Asset Photo -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-image mr-2"></i>
                            {{ t('Asset Photo') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        @if($asset->photo)
                            <img src="{{ asset('storage/' . $asset->photo) }}" alt="{{ $asset->name }}"
                                class="w-full h-auto rounded-lg shadow-sm">
                        @else
                            <div class="flex items-center justify-center h-48 bg-gray-100 dark:bg-dark-700 rounded-lg">
                                <div class="text-center">
                                    <i class="bi bi-image text-4xl text-gray-400 dark:text-gray-500"></i>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ t('No Photo') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-lightning mr-2"></i>
                            {{ t('Quick Actions') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4 space-y-2">
                        <a href="{{ route('assets.edit', $asset) }}"
                            class="block w-full text-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            <i class="bi bi-pencil mr-2"></i>
                            {{ t('Edit Asset') }}
                        </a>
                        <button onclick="if(confirm('{{ t('Are you sure?') }}')) document.getElementById('delete-form').submit();"
                            class="block w-full text-center px-4 py-2 border border-red-300 dark:border-red-700 rounded-md shadow-sm text-sm font-medium text-red-700 dark:text-red-400 bg-white dark:bg-dark-700 hover:bg-red-50 dark:hover:bg-red-900/20">
                            <i class="bi bi-trash mr-2"></i>
                            {{ t('Delete Asset') }}
                        </button>
                        <form id="delete-form" action="{{ route('assets.destroy', $asset) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>

                <!-- Asset Metadata -->
                <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <i class="bi bi-clock-history mr-2"></i>
                            {{ t('Metadata') }}
                        </h3>
                    </div>
                    <div class="px-6 py-4">
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ t('Created At') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->created_at->format('d M Y H:i') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ t('Last Updated') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $asset->updated_at->format('d M Y H:i') }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
