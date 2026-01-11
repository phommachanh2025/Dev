@extends('layouts.app')

@section('title', 'Departments - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Departments') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Manage organizational departments and structure') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('departments.create') }}"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg mr-2"></i>
                    {{ t('Add Department') }}
                </a>
            </div>
        </div>

        <!-- Stats cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-building text-gray-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    {{ t('Total Departments') }}
                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ $stats['total_departments'] ?? 0 }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-people text-gray-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    {{ t('Total Employees') }}
                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ $stats['total_employees'] ?? 0 }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-person-badge text-gray-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    {{ t('Department Heads') }}
                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ $stats['department_heads'] ?? 0 }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-diagram-3 text-gray-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    {{ t('Avg. Dept. Size') }}
                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    {{ $stats['avg_department_size'] ?? 0 }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Departments grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($departments as $department)
                <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-building text-primary-500 text-2xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ $department->name }}
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $department->description ?? t('No description') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <button @click="open = !open"
                                        class="inline-flex items-center p-2 border border-transparent rounded-full shadow-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 focus:outline-none">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div x-show="open" @click.away="open = false"
                                        class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-dark-800 ring-1 ring-black ring-opacity-5 z-10">
                                        <div class="py-1">
                                            <a href="{{ route('departments.show', $department) }}"
                                                class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                                <i class="bi bi-eye mr-2"></i>{{ t('View Department') }}
                                            </a>
                                            <a href="{{ route('departments.edit', $department) }}"
                                                class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                                <i class="bi bi-pencil mr-2"></i>{{ t('Edit Department') }}
                                            </a>
                                            <button onclick="deleteDepartment({{ $department->id }})"
                                                class="block w-full text-left px-4 py-2 text-sm text-red-700 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-dark-700">
                                                <i class="bi bi-trash mr-2"></i>{{ t('Delete Department') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        {{ t('Head of Department') }}
                                    </dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">
                                        @if ($department->manager)
                                            {{ $department->manager->first_name }} {{ $department->manager->last_name }}
                                        @else
                                            <span class="text-gray-400">{{ t('not_assigned') }}</span>
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        {{ t('Employees') }}
                                    </dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">
                                        {{ $department->employees_count ?? 0 }} {{ t('employees') }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        {{ t('Created Date') }}
                                    </dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">
                                        {{ $department->created_at->format('M d, Y') }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        {{ t('Status') }}
                                    </dt>
                                    <dd class="text-sm">
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300">
                                            {{ t('Active') }}
                                        </span>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        @if ($department->employees_count > 0)
                            <div class="mt-4">
                                <div class="flex -space-x-2 overflow-hidden">
                                    @foreach ($department->employees->take(5) as $employee)
                                        <img class="inline-block h-8 w-8 rounded-full ring-2 ring-white dark:ring-dark-800"
                                            src="https://ui-avatars.com/api/?name={{ urlencode($employee->first_name . ' ' . $employee->last_name) }}&background=c2410c&color=fff"
                                            alt="{{ $employee->first_name }} {{ $employee->last_name }}"
                                            title="{{ $employee->first_name }} {{ $employee->last_name }}">
                                    @endforeach
                                    @if ($department->employees_count > 5)
                                        <span
                                            class="flex items-center justify-center h-8 w-8 rounded-full ring-2 ring-white dark:ring-dark-800 bg-gray-100 dark:bg-dark-700 text-xs font-medium text-gray-500 dark:text-gray-400">
                                            +{{ $department->employees_count - 5 }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <i class="bi bi-building text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
                            {{ t('No departments found.') }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">
                            {{ t('Get started by creating your first department.') }}</p>
                        <a href="{{ route('departments.create') }}"
                            class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            <i class="bi bi-plus-lg mr-2"></i>
                            {{ t('Add Department') }}
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($departments->hasPages())
            <div class="flex justify-center">
                {{ $departments->links() }}
            </div>
        @endif
    </div>

    <script>
        function deleteDepartment(id) {
            if (confirm('Are you sure you want to delete this department? This action cannot be undone.')) {
                fetch(`/departments/${id}`, {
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
                            alert('Error deleting department: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting department');
                    });
            }
        }
    </script>
@endsection
