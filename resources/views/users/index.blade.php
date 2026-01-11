@extends('layouts.app')

@section('title', t('User Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-people-fill text-primary-600 mr-3"></i>
                    {{ t('User Management') }}
                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                @can('create_users')
                    <a href="{{ route('users.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-person-plus mr-2"></i>
                        {{ t('Add New User') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Search Users') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" id="search"
                            placeholder="{{ t('Search by name, email, or employee code...') }}"
                            value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Role') }}
                    </label>
                    <select name="role" id="role"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                        <option value="">{{ t('All Roles') }}</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        {{ t('Status') }}
                    </label>
                    <select name="status" id="status"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                        <option value="">{{ t('All Status') }}</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ t('Active') }}
                        </option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                            {{ t('Inactive') }}</option>
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="flex-1 inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-1"></i>
                        {{ t('Search') }}
                    </button>
                    @if (request()->hasAny(['search', 'role', 'status']))
                        <a href="{{ route('users.index') }}"
                            class="inline-flex justify-center items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                            <i class="bi bi-x-lg mr-1"></i>
                            {{ t('Clear') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Users table -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <!-- Results header -->
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ t('Users') }}
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                ({{ $users->total() }} {{ t('total') }}
                                @if (request()->hasAny(['search', 'role', 'status']))
                                    , {{ $users->count() }} {{ t('shown') }}
                                @endif
                                )
                            </span>
                        </h3>
                        @if (request('search'))
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                {{ t('Search results for') }}: "<strong>{{ request('search') }}</strong>"
                            </p>
                        @endif
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-person mr-1"></i>
                                    {{ t('User') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-shield-check mr-1"></i>
                                    {{ t('Role') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-card-text mr-1"></i>
                                    {{ t('Employee ID') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-toggle-on mr-1"></i>
                                    {{ t('Status') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-calendar-event mr-1"></i>
                                    {{ t('Hire Date') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-gear mr-1"></i>
                                    {{ t('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($users as $user)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full"
                                                    src="https://ui-avatars.com/api/?name={{ urlencode($user->full_name) }}&background=ea580c&color=fff"
                                                    alt="{{ $user->full_name }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $user->full_name }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">
                                            @if (!empty($user->getRoleNames()))
                                                @foreach ($user->getRoleNames() as $v)
                                                    <label class="badge badge-success">{{ $v }}</label>
                                                @endforeach
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $user->employee ? $user->employee->employee_code : t('N/A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($user->is_active)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                {{ t('Active') }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">
                                                {{ t('Inactive') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $user->employee && $user->employee->hire_date ? $user->employee->hire_date->format('M d, Y') : t('N/A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex space-x-1">
                                            @can('view_users')
                                                <a href="{{ route('users.show', $user) }}"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="View User">
                                                    <i class="bi bi-eye mr-1"></i>
                                                    {{ t('View') }}
                                                </a>
                                            @endcan
                                            @can('edit_users')
                                                <a href="{{ route('users.edit', $user) }}"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="Edit User">
                                                    <i class="bi bi-pencil mr-1"></i>
                                                    {{ t('Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete_users')
                                                @if ($user->id !== auth()->id())
                                                    <form method="POST" action="{{ route('users.toggle-status', $user) }}"
                                                        class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md {{ $user->is_active ? 'text-yellow-700 bg-yellow-100 hover:bg-yellow-200 dark:text-yellow-400 dark:bg-yellow-900 dark:hover:bg-yellow-800' : 'text-green-700 bg-green-100 hover:bg-green-200 dark:text-green-400 dark:bg-green-900 dark:hover:bg-green-800' }}"
                                                            title="{{ $user->is_active ? 'Deactivate' : 'Activate' }} User">
                                                            <i
                                                                class="bi bi-toggle-{{ $user->is_active ? 'on' : 'off' }} mr-1"></i>
                                                            {{ $user->is_active ? t('Disable') : t('Enable') }}
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                        class="inline"
                                                        onsubmit="return confirm('{{ t('confirm_delete_user') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 dark:text-red-400 dark:bg-red-900 dark:hover:bg-red-800"
                                                            title="Delete User">
                                                            <i class="bi bi-trash mr-1"></i>
                                                            {{ t('Delete') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-4 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                        {{ t('No users found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Focus on search input when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');

            // Focus search input on Ctrl+F or Cmd+F
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.select();
                }

                // Clear search on Escape when input is focused
                if (e.key === 'Escape' && document.activeElement === searchInput) {
                    searchInput.value = '';
                }
            });

            // Auto-submit form after typing stops (debounced search)
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const form = this.closest('form');

                searchTimeout = setTimeout(function() {
                    form.submit();
                }, 800); // Wait 800ms after user stops typing
            });

            // Highlight search terms in results
            const searchTerm = '{{ request('search') }}';
            if (searchTerm) {
                highlightSearchTerms(searchTerm);
            }
        });

        function highlightSearchTerms(term) {
            if (!term || term.length < 2) return;

            const tableRows = document.querySelectorAll('tbody tr');
            const regex = new RegExp(`(${term})`, 'gi');

            tableRows.forEach(row => {
                const textNodes = [];
                const walker = document.createTreeWalker(
                    row,
                    NodeFilter.SHOW_TEXT,
                    null,
                    false
                );

                let node;
                while (node = walker.nextNode()) {
                    if (node.parentElement.tagName !== 'SCRIPT' &&
                        node.parentElement.tagName !== 'STYLE') {
                        textNodes.push(node);
                    }
                }

                textNodes.forEach(textNode => {
                    if (regex.test(textNode.textContent)) {
                        const highlightedHTML = textNode.textContent.replace(regex,
                            '<span class="bg-yellow-200 dark:bg-yellow-900 text-yellow-900 dark:text-yellow-200 px-1 rounded font-medium">$1</span>'
                        );
                        const wrapper = document.createElement('span');
                        wrapper.innerHTML = highlightedHTML;
                        textNode.parentNode.replaceChild(wrapper, textNode);
                    }
                });
            });
        }
    </script>
@endsection
