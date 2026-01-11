@extends('layouts.app')

@section('title', 'Candidates - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-person-badge-fill mr-2 text-primary-600"></i>
                    {{ t('Candidates') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage job candidates and applicants') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                @can('create', App\Models\Candidate::class)
                    <a href="{{ route('candidates.create') }}"
                        class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        <i class="bi bi-plus-lg mr-2"></i>
                        {{ t('New Candidate') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 dark:text-green-300">{{ $message }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" placeholder="{{ t('Search candidates...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>{{ t('New') }}</option>
                        <option value="screening" {{ request('status') == 'screening' ? 'selected' : '' }}>{{ t('Screening') }}</option>
                        <option value="interview" {{ request('status') == 'interview' ? 'selected' : '' }}>{{ t('Interview') }}</option>
                        <option value="offer" {{ request('status') == 'offer' ? 'selected' : '' }}>{{ t('Offer') }}</option>
                        <option value="hired" {{ request('status') == 'hired' ? 'selected' : '' }}>{{ t('Hired') }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ t('Rejected') }}</option>
                    </select>
                </div>
                <div>
                    <select name="source"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Sources') }}</option>
                        <option value="website" {{ request('source') == 'website' ? 'selected' : '' }}>{{ t('Website') }}</option>
                        <option value="referral" {{ request('source') == 'referral' ? 'selected' : '' }}>{{ t('Referral') }}</option>
                        <option value="linkedin" {{ request('source') == 'linkedin' ? 'selected' : '' }}>{{ t('LinkedIn') }}</option>
                        <option value="job_board" {{ request('source') == 'job_board' ? 'selected' : '' }}>{{ t('Job Board') }}</option>
                        <option value="other" {{ request('source') == 'other' ? 'selected' : '' }}>{{ t('Other') }}</option>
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

        <!-- Candidates table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Candidate List') }} ({{ $candidates->total() }} {{ t('total') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person mr-2"></i>
                                {{ t('Candidate') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-briefcase mr-2"></i>
                                {{ t('Position') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-clock-history mr-2"></i>
                                {{ t('Experience') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-info-circle mr-2"></i>
                                {{ t('Status') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-link-45deg mr-2"></i>
                                {{ t('Source') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear-fill mr-2"></i>
                                {{ t('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($candidates as $candidate)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name={{ urlencode($candidate->first_name . ' ' . $candidate->last_name) }}&background=3b82f6&color=fff"
                                                alt="{{ $candidate->first_name }} {{ $candidate->last_name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $candidate->first_name }} {{ $candidate->last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $candidate->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $candidate->current_position ?? t('Not specified') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $candidate->experience_years ? $candidate->experience_years . ' ' . t('years') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($candidate->status === 'new') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                                    @elseif($candidate->status === 'screening') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    @elseif($candidate->status === 'interview') bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300
                                    @elseif($candidate->status === 'offer') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300
                                    @elseif($candidate->status === 'hired') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                                        {{ ucfirst($candidate->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ ucfirst($candidate->source) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('candidates.show', $candidate) }}"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                            title="{{ t('View') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $candidate)
                                            <a href="{{ route('candidates.edit', $candidate) }}"
                                                class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                                title="{{ t('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $candidate)
                                            <button onclick="deleteCandidate({{ $candidate->id }})"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                                title="{{ t('Delete') }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-person-badge text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    {{ t('No candidates found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($candidates->hasPages())
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    {{ $candidates->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteCandidate(id) {
            if (confirm('{{ t("Are you sure you want to delete this candidate?") }}')) {
                fetch(`/candidates/${id}`, {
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
                            alert(data.message || '{{ t("Failed to delete candidate") }}');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('{{ t("An error occurred while deleting the candidate") }}');
                    });
            }
        }
    </script>
@endsection
