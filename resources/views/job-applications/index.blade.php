@extends('layouts.app')

@section('title', 'Job Applications - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-file-earmark-person-fill mr-2 text-primary-600"></i>
                    {{ t('Job Applications') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage job applications and candidate submissions') }}
                </p>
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
                    <input type="text" name="search" placeholder="{{ t('Search applications...') }}"
                        value="{{ request('search') }}"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ t('Pending') }}</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>{{ t('Under Review') }}</option>
                        <option value="interview_scheduled" {{ request('status') == 'interview_scheduled' ? 'selected' : '' }}>{{ t('Interview Scheduled') }}</option>
                        <option value="interviewed" {{ request('status') == 'interviewed' ? 'selected' : '' }}>{{ t('Interviewed') }}</option>
                        <option value="offered" {{ request('status') == 'offered' ? 'selected' : '' }}>{{ t('Offered') }}</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>{{ t('Accepted') }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ t('Rejected') }}</option>
                        <option value="withdrawn" {{ request('status') == 'withdrawn' ? 'selected' : '' }}>{{ t('Withdrawn') }}</option>
                    </select>
                </div>
                <div>
                    <select name="department"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value="">{{ t('All Departments') }}</option>
                        <option value="IT" {{ request('department') == 'IT' ? 'selected' : '' }}>{{ t('IT') }}</option>
                        <option value="Human Resources" {{ request('department') == 'Human Resources' ? 'selected' : '' }}>{{ t('Human Resources') }}</option>
                        <option value="Sales" {{ request('department') == 'Sales' ? 'selected' : '' }}>{{ t('Sales') }}</option>
                        <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>{{ t('Marketing') }}</option>
                        <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>{{ t('Operations') }}</option>
                        <option value="Finance" {{ request('department') == 'Finance' ? 'selected' : '' }}>{{ t('Finance') }}</option>
                        <option value="Business" {{ request('department') == 'Business' ? 'selected' : '' }}>{{ t('Business') }}</option>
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

        <!-- Job Applications table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ t('Application List') }} ({{ $applications->total() }} {{ t('total') }})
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
                                {{ t('Job Position') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                {{ t('Department') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-info-circle mr-2"></i>
                                {{ t('Status') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-event mr-2"></i>
                                {{ t('Applied Date') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-check mr-2"></i>
                                {{ t('Interview Date') }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear-fill mr-2"></i>
                                {{ t('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        @forelse($applications as $application)
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name={{ urlencode($application->candidate->first_name . ' ' . $application->candidate->last_name) }}&background=6366f1&color=fff"
                                                alt="{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $application->candidate->first_name }} {{ $application->candidate->last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $application->candidate->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $application->jobPosting->title }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $application->jobPosting->department }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($application->status === 'pending') bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300
                                    @elseif($application->status === 'under_review') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                                    @elseif($application->status === 'interview_scheduled') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    @elseif($application->status === 'interviewed') bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300
                                    @elseif($application->status === 'offered') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300
                                    @elseif($application->status === 'accepted') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    @elseif($application->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    @else bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $application->applied_date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    @if($application->interview_date)
                                        {{ $application->interview_date->format('M d, Y') }}
                                    @else
                                        <em class="text-gray-500 dark:text-gray-400">-</em>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('job-applications.show', $application) }}"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                            title="{{ t('View') }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $application)
                                            <a href="{{ route('job-applications.edit', $application) }}"
                                                class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                                title="{{ t('Edit') }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $application)
                                            <button onclick="deleteApplication({{ $application->id }})"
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
                                    <i class="bi bi-file-earmark-person text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    {{ t('No job applications found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($applications->hasPages())
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        function deleteApplication(id) {
            if (confirm('{{ t("Are you sure you want to delete this job application?") }}')) {
                fetch(`/job-applications/${id}`, {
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
                            alert(data.message || '{{ t("Failed to delete job application") }}');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('{{ t("An error occurred while deleting the job application") }}');
                    });
            }
        }
    </script>
@endsection
