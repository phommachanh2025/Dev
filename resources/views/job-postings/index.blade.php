@extends('layouts.app')

@section('title', 'Job Postings - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-briefcase-fill mr-2 text-primary-600"></i>
                    {{ t('Job Postings') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage job postings and recruitment opportunities') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                @can('create', App\Models\JobPosting::class)
                    <a href="{{ route('job-postings.create') }}"
                        class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                        <i class="bi bi-plus-lg mr-2"></i>
                        {{ t('New Job Posting') }}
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
                    <input type="text" name="search" placeholder="{{ t('Search job postings...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ t('Active') }}</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>{{ t('Closed') }}</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>{{ t('Archived') }}</option>
                    </select>
                </div>
                <div>
                    <select name="position_type"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Position Types') }}</option>
                        <option value="full_time" {{ request('position_type') == 'full_time' ? 'selected' : '' }}>{{ t('Full Time') }}</option>
                        <option value="part_time" {{ request('position_type') == 'part_time' ? 'selected' : '' }}>{{ t('Part Time') }}</option>
                        <option value="contract" {{ request('position_type') == 'contract' ? 'selected' : '' }}>{{ t('Contract') }}</option>
                        <option value="temporary" {{ request('position_type') == 'temporary' ? 'selected' : '' }}>{{ t('Temporary') }}</option>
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

        <!-- Job Postings table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Job Posting List') }} ({{ $jobPostings->total() }} {{ t('total') }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-briefcase mr-2"></i>
                                {{ t('Title') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                {{ t('Department') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-check mr-2"></i>
                                {{ t('Position Type') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-cash-stack mr-2"></i>
                                {{ t('Salary Range') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-people mr-2"></i>
                                {{ t('Vacancy') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-info-circle mr-2"></i>
                                {{ t('Status') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear-fill mr-2"></i>
                                {{ t('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($jobPostings as $job)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $job->title }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ t('Posted') }}: {{ $job->posted_date->format('M d, Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $job->department ?? t('Not specified') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">
                                        {{ ucfirst(str_replace('_', ' ', $job->position_type)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    @if($job->salary_min && $job->salary_max)
                                        {{ $job->currency }} {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                                    @else
                                        <em class="text-gray-500 dark:text-gray-400">{{ t('Not specified') }}</em>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $job->vacancy_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($job->status === 'active') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($job->status === 'closed') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 @endif">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('job-postings.show', $job) }}"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                            title="{{ t('View') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $job)
                                            <a href="{{ route('job-postings.edit', $job) }}"
                                                class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                                title="{{ t('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $job)
                                            <button onclick="deleteJobPosting({{ $job->id }})"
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
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-briefcase text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    {{ t('No job postings found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($jobPostings->hasPages())
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    {{ $jobPostings->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteJobPosting(id) {
            if (confirm('{{ t("Are you sure you want to delete this job posting?") }}')) {
                fetch(`/job-postings/${id}`, {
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
                            alert(data.message || '{{ t("Failed to delete job posting") }}');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('{{ t("An error occurred while deleting the job posting") }}');
                    });
            }
        }
    </script>
@endsection
