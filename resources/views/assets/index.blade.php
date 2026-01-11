@extends('layouts.app')

@section('title', 'Assets - Asset Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-box-seam-fill mr-2 text-primary-600"></i>
                    {{ t('Assets') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage company assets, equipment, and tools') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('assets.create') }}"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg mr-2"></i>
                    {{ t('Add New Asset') }}
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <input type="text" name="search" placeholder="{{ t('Search assets...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="category_id"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="location_id"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Locations') }}</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>{{ t('Available') }}</option>
                        <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>{{ t('In Use') }}</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>{{ t('Maintenance') }}</option>
                        <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>{{ t('Retired') }}</option>
                        <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>{{ t('Disposed') }}</option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        {{ t('Search') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Assets table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Assets') }} ({{ $assets->total() }} {{ t('entries') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-hash mr-2"></i>
                                {{ t('Asset Number') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-box mr-2"></i>
                                {{ t('Asset Name') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-tag mr-2"></i>
                                {{ t('Category') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-geo-alt mr-2"></i>
                                {{ t('Location') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-cash mr-2"></i>
                                {{ t('Current Value') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-toggle-on mr-2"></i>
                                {{ t('Status') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear mr-2"></i>
                                {{ t('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($assets as $asset)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        <i class="bi bi-qr-code text-primary-600 mr-2"></i>
                                        {{ $asset->asset_number }}
                                    </div>
                                    @if($asset->serial_number)
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            SN: {{ $asset->serial_number }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($asset->photo)
                                            <div class="h-10 w-10 flex-shrink-0 mr-3">
                                                <img class="h-10 w-10 rounded object-cover"
                                                    src="{{ asset('storage/' . $asset->photo) }}"
                                                    alt="{{ $asset->name }}">
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $asset->name }}
                                            </div>
                                            @if($asset->brand || $asset->model)
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $asset->brand }} {{ $asset->model }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->category)
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            @if($asset->category->icon)
                                                <i class="{{ $asset->category->icon }} mr-1"></i>
                                            @endif
                                            {{ $asset->category->name }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->location)
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ $asset->location->name }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->purchase_price)
                                        <div class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ number_format($asset->purchase_price, 0) }} {{ $asset->currency }}
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->status === 'available')
                                        <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-200">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            {{ t('Available') }}
                                        </span>
                                    @elseif($asset->status === 'in_use')
                                        <span class="inline-flex items-center rounded-full bg-blue-100 dark:bg-blue-900 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:text-blue-200">
                                            <i class="bi bi-arrow-repeat mr-1"></i>
                                            {{ t('In Use') }}
                                        </span>
                                    @elseif($asset->status === 'maintenance')
                                        <span class="inline-flex items-center rounded-full bg-yellow-100 dark:bg-yellow-900 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:text-yellow-200">
                                            <i class="bi bi-tools mr-1"></i>
                                            {{ t('Maintenance') }}
                                        </span>
                                    @elseif($asset->status === 'retired')
                                        <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-300">
                                            <i class="bi bi-archive mr-1"></i>
                                            {{ t('Retired') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-100 dark:bg-red-900 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:text-red-200">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            {{ t('Disposed') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('assets.edit', $asset) }}"
                                        class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300 mr-3">
                                        <i class="bi bi-pencil-square"></i>
                                        {{ t('Edit') }}
                                    </a>
                                    <button onclick="deleteAsset({{ $asset->id }})"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                        <i class="bi bi-trash"></i>
                                        {{ t('Delete') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="bi bi-inbox text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                        <p class="text-gray-500 dark:text-gray-400 text-lg">{{ t('No assets found') }}</p>
                                        <a href="{{ route('assets.create') }}"
                                            class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                                            <i class="bi bi-plus-lg mr-2"></i>
                                            {{ t('Add New Asset') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($assets->hasPages())
                <div class="bg-white dark:bg-dark-800 px-4 py-3 border-t border-gray-200 dark:border-dark-700 sm:px-6">
                    {{ $assets->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteAsset(id) {
            if (confirm('{{ t('Are you sure you want to delete this asset?') }}')) {
                fetch(`/assets/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || '{{ t('Failed to delete') }}');
                    }
                })
                .catch(error => {
                    alert('{{ t('Failed to delete') }}');
                    console.error('Error:', error);
                });
            }
        }
    </script>
@endsection
