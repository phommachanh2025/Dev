@extends('layouts.app')

@section('title', 'Final Settlements - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-cash-coin mr-2 text-primary-600"></i>
                    {{ t('Final Settlements') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage final settlement and severance payments for resigning employees') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                @if($pendingResignations && count($pendingResignations) > 0)
                    <div class="relative group">
                        <button class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                            <i class="bi bi-plus-lg mr-2"></i>
                            {{ t('Add Final Settlement') }}
                            <i class="bi bi-chevron-down ml-1"></i>
                        </button>
                        <div class="hidden group-hover:block absolute right-0 mt-0 w-48 bg-white dark:bg-dark-800 rounded-md shadow-lg z-10 border border-gray-200 dark:border-dark-600">
                            @foreach($pendingResignations as $resignation)
                                <a href="{{ route('final-settlements.create', $resignation->id) }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 first:rounded-t-md last:rounded-b-md">
                                    {{ $resignation->employee->first_name }} {{ $resignation->employee->last_name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" placeholder="{{ t('Search employee...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="department"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Departments') }}</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ t('Pending') }}</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ t('Approved') }}</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ t('Paid') }}</option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        {{ t('Filter') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Final Settlements table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Final Settlement List') }} ({{ $finalSettlements->total() }} {{ t('total') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Employee') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Department') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Total Amount') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Status') }}
                            </th>
                            <th scope="col" 
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ t('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($finalSettlements as $settlement)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name={{ urlencode($settlement->resignation?->employee?->first_name . ' ' . $settlement->resignation?->employee?->last_name) }}&background=ea580c&color=fff"
                                                alt="{{ $settlement->resignation?->employee?->first_name }} {{ $settlement->resignation?->employee?->last_name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $settlement->resignation?->employee?->first_name }} {{ $settlement->resignation?->employee?->last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $settlement->resignation?->employee?->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $settlement->resignation?->employee?->department?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ number_format($settlement->total_amount, 2) }} LAK
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($settlement->status === 'paid') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($settlement->status === 'approved') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300 @endif">
                                        {{ ucfirst($settlement->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('final-settlements.show', $settlement) }}"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('final-settlements.edit', $settlement) }}"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-question-circle text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    {{ t('No exit interviews found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($finalSettlements->hasPages())
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    {{ $finalSettlements->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteExitInterview(id) {
            if (confirm('Are you sure you want to delete this exit interview?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/exit-interviews/${id}`;
                
                const hiddenMethod = document.createElement('input');
                hiddenMethod.type = 'hidden';
                hiddenMethod.name = '_method';
                hiddenMethod.value = 'DELETE';
                form.appendChild(hiddenMethod);

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
