@extends('layouts.app')
@section('title', t('Role Management'))
@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-shield-fill-check text-primary-600 mr-3"></i>
                    {{ t('Role Management') }}
                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-2">
                @can('create_roles')
                    <a href="{{ route('roles.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-shield-plus mr-2"></i>
                        {{ t('Create Role') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Roles table -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-shield-fill-check mr-1"></i>
                                    {{ t('Role Name') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-key-fill mr-1"></i>
                                    {{ t('Permissions') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-people-fill mr-1"></i>
                                    {{ t('Users Count') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-calendar-fill mr-1"></i>
                                    {{ t('Created') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-gear-fill mr-1"></i>
                                    {{ t('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($roles as $role)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="ml-4">
                                                <div
                                                    class="text-sm font-medium text-gray-900 dark:text-white flex items-center">
                                                    {{ $role->name }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $role->permissions_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $role->users_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $role->created_at ? $role->created_at->format('M d, Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex space-x-1">
                                            @can('view_roles')
                                                <a href="{{ route('roles.show', $role->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="View Role">
                                                    <i class="bi bi-eye mr-1"></i>
                                                    {{ t('View') }}
                                                </a>
                                            @endcan
                                            @can('edit_roles')
                                                <a href="{{ route('roles.edit', $role->id) }}"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="Edit Role">
                                                    <i class="bi bi-pencil mr-1"></i>
                                                    {{ t('Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete_roles')
                                                @if ($role->name !== 'admin')
                                                    <form method="POST" action="{{ route('roles.destroy', $role->id) }}"
                                                        class="inline"
                                                        onsubmit="return confirm('{{ t('confirm_delete_role') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 dark:text-red-400 dark:bg-red-900 dark:hover:bg-red-800"
                                                            title="Delete Role">
                                                            <i class="bi bi-trash mr-1"></i>
                                                            {{ t('Delete') }}
                                                        </button>
                                                    </form>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-gray-500 bg-gray-100 dark:text-gray-400 dark:bg-gray-800"
                                                        title="System Role - Cannot Delete">
                                                        <i class="bi bi-shield-lock mr-1"></i>
                                                        {{ t('Protected') }}
                                                    </span>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="px-6 py-4 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                        {{ t('No roles found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $roles->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
