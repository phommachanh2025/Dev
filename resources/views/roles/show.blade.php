@extends('layouts.app')
@section('title', t('Role Details'))
@section('content')
    <div class="space-y-6">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-shield-check text-primary-600 mr-3"></i>
                    {{ t('Role Details') }}: {{ $role->name }}
                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-2">
                @can('edit_roles')
                    <a href="{{ route('roles.edit', $role->id) }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        {{ t('Edit Role') }}
                    </a>
                @endcan
                <a href="{{ route('roles.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Roles') }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Role Info -->
            <div class="lg:col-span-1 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ t('Role Information') }}</h3>
                <div class="mt-4 space-y-2">
                    <p><strong class="text-gray-700 dark:text-gray-300">{{ t('Name') }}:</strong> {{ $role->name }}
                    </p>
                    <p><strong class="text-gray-700 dark:text-gray-300">{{ t('Users') }}:</strong>
                        {{ $role->users->count() }}</p>
                    <p><strong class="text-gray-700 dark:text-gray-300">{{ t('Permissions') }}:</strong>
                        {{ $role->permissions->count() }}</p>
                    <p><strong class="text-gray-700 dark:text-gray-300">{{ t('Created At') }}:</strong>
                        {{ $role->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <!-- Permissions -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ t('Assigned Permissions') }}</h3>
                <div class="mt-2 space-y-2">
                    @forelse ($permissions as $group => $permissionGroup)
                        <fieldset class="border rounded-lg p-4">
                            <legend class="text-base font-medium text-gray-900 dark:text-white">{{ ucfirst($group) }}
                            </legend>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-2">
                                @foreach ($permissionGroup as $permission)
                                    <div class="flex items-start">
                                        <div class="ml-3 text-sm">
                                            <span
                                                class="font-medium text-gray-700 dark:text-gray-300">{{ $permission->name }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">{{ t('No permissions assigned to this role.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Users in this role -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ t('Users with this Role') }}</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ t('Name') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ t('Email') }}
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ t('Joined') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($users as $user)
                                <tr>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $user->first_name }} {{ $user->last_name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-4 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                        {{ t('No users found in this role.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
