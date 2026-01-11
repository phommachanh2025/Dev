@extends('layouts.app')

@section('title', t('Suppliers') . ' - ' . t('Asset Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-shop mr-2 text-primary-600"></i>
                    {{ t('Suppliers') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage suppliers and vendors') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('suppliers.create') }}"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg mr-2"></i>
                    {{ t('Add New Supplier') }}
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" placeholder="{{ t('Search suppliers...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="is_active"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Statuses') }}</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>{{ t('Active') }}</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>{{ t('Inactive') }}</option>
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

        <!-- Suppliers table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Supplier List') }} ({{ $suppliers->total() }} {{ t('entries') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                {{ t('Company Name') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person mr-2"></i>
                                {{ t('Contact Person') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-telephone mr-2"></i>
                                {{ t('Contact Information') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-geo-alt mr-2"></i>
                                {{ t('Address') }}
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
                        @forelse($suppliers as $supplier)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        <i class="bi bi-shop-window text-primary-600 mr-2"></i>
                                        {{ $supplier->name }}
                                    </div>
                                    @if($supplier->tax_id)
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="bi bi-card-list mr-1"></i>{{ $supplier->tax_id }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($supplier->contact_person)
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ $supplier->contact_person }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($supplier->phone)
                                        <div class="text-sm text-gray-900 dark:text-gray-100">
                                            <i class="bi bi-telephone mr-1"></i>{{ $supplier->phone }}
                                        </div>
                                    @endif
                                    @if($supplier->email)
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="bi bi-envelope mr-1"></i>{{ $supplier->email }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($supplier->address)
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ Str::limit($supplier->address, 50) }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($supplier->is_active)
                                        <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-200">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            {{ t('Active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-300">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            {{ t('Inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                        class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300 mr-3">
                                        <i class="bi bi-pencil-square"></i>
                                        {{ t('Edit') }}
                                    </a>
                                    <button onclick="deleteSupplier({{ $supplier->id }})"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                        <i class="bi bi-trash"></i>
                                        {{ t('Delete') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="bi bi-inbox text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                        <p class="text-gray-500 dark:text-gray-400 text-lg">{{ t('No suppliers found') }}</p>
                                        <a href="{{ route('suppliers.create') }}"
                                            class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                                            <i class="bi bi-plus-lg mr-2"></i>
                                            {{ t('Add New Supplier') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($suppliers->hasPages())
                <div class="bg-white dark:bg-dark-800 px-4 py-3 border-t border-gray-200 dark:border-dark-700 sm:px-6">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteSupplier(id) {
            if (confirm('{{ t("Are you sure you want to delete this supplier?") }}')) {
                fetch(`/suppliers/${id}`, {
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
                        alert(data.message || '{{ t("Operation failed") }}');
                    }
                })
                .catch(error => {
                    alert('{{ t("Operation failed") }}');
                    console.error('Error:', error);
                });
            }
        }
    </script>
@endsection
