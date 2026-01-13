@extends('layouts.app')
@section('title', $requisition->pr_number)
@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('procurement.requisitions.index') }}"
                                class="text-slate-500 hover:text-slate-700 dark:text-gray-400 dark:hover:text-gray-300">
                                <i class="bi bi-file-text"></i>
                                {{ t('Purchase Requisitions') }}
                            </a>
                        </li>
                        <li><span class="text-slate-400 dark:text-gray-500">/</span></li>
                        <li class="text-slate-600 dark:text-gray-300">{{ $requisition->pr_number }}</li>
                    </ol>
                </nav>

                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100">
                        {{ $requisition->title }}
                    </h2>
                    @if ($requisition->priority === 'urgent')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            <i class="bi bi-exclamation-triangle mr-1"></i>{{ t('URGENT') }}
                        </span>
                    @elseif($requisition->priority === 'high')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                            {{ t('HIGH') }}
                        </span>
                    @endif
                </div>

                <div class="mt-2 flex items-center gap-3">
                    <span class="font-mono text-slate-500 dark:text-gray-400">{{ $requisition->pr_number }}</span>
                    <span class="inline-flex items-center px-3 py-1 rounded text-sm font-medium
                        @if ($requisition->status === 'draft') bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                        @elseif($requisition->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                        @elseif($requisition->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @elseif($requisition->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                        @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                        {{ t(ucfirst($requisition->status)) }}
                    </span>
                </div>
            </div>

            <div class="mt-4 flex gap-2 md:ml-4 md:mt-0">
                @can('update', $requisition)
                    @if ($requisition->canBeSubmitted() && $requisition->status === 'draft')
                        <form action="{{ route('procurement.requisitions.submit', $requisition) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                                <i class="bi bi-send"></i>{{ t('Submit for Approval') }}
                            </button>
                        </form>
                    @endif

                    @if ($requisition->canBeCancelled())
                        <form action="{{ route('procurement.requisitions.cancel', $requisition) }}" method="POST" class="inline"
                            onsubmit="return confirm('{{ t('Are you sure you want to cancel this requisition?') }}');">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-yellow-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500">
                                <i class="bi bi-x-circle"></i>{{ t('Cancel') }}
                            </button>
                        </form>
                    @endif

                    @if ($requisition->canBeEdited())
                        <a href="{{ route('procurement.requisitions.edit', $requisition) }}"
                            class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            <i class="bi bi-pencil"></i>{{ t('Edit') }}
                        </a>
                    @endif
                @endcan

                @can('approve', $requisition)
                    @if ($requisition->canBeApproved())
                        <form action="{{ route('procurement.requisitions.approve', $requisition) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                                <i class="bi bi-check-circle"></i>{{ t('Approve') }}
                            </button>
                        </form>

                        <button onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                            class="inline-flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                            <i class="bi bi-x-circle"></i>{{ t('Reject') }}
                        </button>
                    @endif
                @endcan
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-primary-100 dark:bg-primary-900 rounded-md p-3">
                        <i class="bi bi-list-ul text-2xl text-primary-600 dark:text-primary-400"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <div class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Total Items') }}</div>
                        <div class="text-2xl font-semibold text-slate-700 dark:text-gray-200">{{ $requisition->items->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 dark:bg-green-900 rounded-md p-3">
                        <i class="bi bi-cash-stack text-2xl text-green-600 dark:text-green-400"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <div class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Estimated Total') }}</div>
                        <div class="text-2xl font-semibold text-slate-700 dark:text-gray-200">{{ number_format($requisition->estimated_total) }}</div>
                        <div class="text-xs text-slate-500 dark:text-gray-400">{{ $requisition->currency }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-900 rounded-md p-3">
                        <i class="bi bi-calendar text-2xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <div class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Required Date') }}</div>
                        <div class="text-lg font-semibold text-slate-700 dark:text-gray-200">
                            {{ $requisition->required_date ? $requisition->required_date->format('d/m/Y') : '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 dark:bg-purple-900 rounded-md p-3">
                        <i class="bi bi-flag text-2xl text-purple-600 dark:text-purple-400"></i>
                    </div>
                    <div class="ml-4 flex-1">
                        <div class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Priority') }}</div>
                        <div class="text-lg font-semibold text-slate-700 dark:text-gray-200">{{ t(ucfirst($requisition->priority)) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Requisition Details -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2 text-primary-600"></i>{{ t('Requisition Details') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($requisition->description)
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Description') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->description }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Requester') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->requester->name }}</p>
                        </div>

                        @if ($requisition->department)
                            <div>
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Department') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->department->name }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Requisition Type') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ t(ucfirst($requisition->requisition_type)) }}</p>
                        </div>

                        @if ($requisition->budget_code)
                            <div>
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Budget Code') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->budget_code }}</p>
                            </div>
                        @endif

                        @if ($requisition->justification)
                            <div class="md:col-span-2">
                                <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Justification') }}</label>
                                <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->justification }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Requisition Items -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-box-seam mr-2 text-primary-600"></i>{{ t('Requisition Items') }}
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-600 dark:text-gray-300 uppercase">{{ t('Item Name') }}</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-slate-600 dark:text-gray-300 uppercase">{{ t('Quantity') }}</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-slate-600 dark:text-gray-300 uppercase">{{ t('Unit') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 dark:text-gray-300 uppercase">{{ t('Unit Price') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-600 dark:text-gray-300 uppercase">{{ t('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($requisition->items as $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50">
                                        <td class="px-4 py-4">
                                            <div class="text-sm font-medium text-slate-700 dark:text-gray-200">{{ $item->item_name }}</div>
                                            @if ($item->description)
                                                <div class="text-xs text-slate-500 dark:text-gray-400">{{ $item->description }}</div>
                                            @endif
                                            @if ($item->preferredVendor)
                                                <div class="text-xs text-primary-600 dark:text-primary-400 mt-1">
                                                    <i class="bi bi-building"></i> {{ $item->preferredVendor->name }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-center text-sm text-slate-700 dark:text-gray-200">
                                            {{ number_format($item->quantity, 2) }}
                                        </td>
                                        <td class="px-4 py-4 text-center text-sm text-slate-700 dark:text-gray-200">
                                            {{ $item->unit_of_measure }}
                                        </td>
                                        <td class="px-4 py-4 text-right text-sm text-slate-700 dark:text-gray-200">
                                            {{ number_format($item->estimated_unit_price, 2) }}
                                        </td>
                                        <td class="px-4 py-4 text-right text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            {{ number_format($item->estimated_total_price, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-50 dark:bg-dark-700/50">
                                    <td colspan="4" class="px-4 py-4 text-right text-sm font-bold text-slate-700 dark:text-gray-200">
                                        {{ t('Estimated Total') }}:
                                    </td>
                                    <td class="px-4 py-4 text-right text-lg font-bold text-primary-600 dark:text-primary-400">
                                        {{ number_format($requisition->estimated_total, 2) }} {{ $requisition->currency }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Approval/Rejection Information -->
                @if ($requisition->status === 'approved' || $requisition->status === 'rejected')
                    <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                            <i class="bi bi-{{ $requisition->status === 'approved' ? 'check-circle' : 'x-circle' }} mr-2 text-{{ $requisition->status === 'approved' ? 'green' : 'red' }}-600"></i>
                            {{ t('Approval Information') }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if ($requisition->status === 'approved')
                                <div>
                                    <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Approved By') }}</label>
                                    <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->approver ? $requisition->approver->name : '-' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Approved At') }}</label>
                                    <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->approved_at ? $requisition->approved_at->format('d/m/Y H:i') : '-' }}</p>
                                </div>
                                @if ($requisition->approval_notes)
                                    <div class="md:col-span-2">
                                        <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Approval Notes') }}</label>
                                        <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->approval_notes }}</p>
                                    </div>
                                @endif
                            @else
                                <div>
                                    <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Rejected By') }}</label>
                                    <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->rejector ? $requisition->rejector->name : '-' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Rejected At') }}</label>
                                    <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->rejected_at ? $requisition->rejected_at->format('d/m/Y H:i') : '-' }}</p>
                                </div>
                                @if ($requisition->rejection_reason)
                                    <div class="md:col-span-2">
                                        <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Rejection Reason') }}</label>
                                        <p class="text-red-600 dark:text-red-400 mt-1">{{ $requisition->rejection_reason }}</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Additional Information -->
                <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-square mr-2 text-primary-600"></i>{{ t('Additional Information') }}
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Created At') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-600 dark:text-gray-400">{{ t('Last Updated') }}</label>
                            <p class="text-slate-700 dark:text-gray-200 mt-1">{{ $requisition->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                @if ($requisition->notes)
                    <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl p-6">
                        <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                            <i class="bi bi-file-text mr-2 text-primary-600"></i>{{ t('Notes') }}
                        </h3>
                        <p class="text-slate-700 dark:text-gray-200 whitespace-pre-line">{{ $requisition->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
            <form action="{{ route('procurement.requisitions.reject', $requisition) }}" method="POST">
                @csrf
                <h3 class="text-lg font-medium text-slate-900 dark:text-gray-100 mb-4">{{ t('Reject Requisition') }}</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">{{ t('Rejection Reason') }}</label>
                    <textarea name="rejection_reason" required rows="4"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        {{ t('Reject') }}
                    </button>
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                        {{ t('Cancel') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
