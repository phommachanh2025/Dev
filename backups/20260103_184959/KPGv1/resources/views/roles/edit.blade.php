@extends('layouts.app')

@section('title', t('Edit Role'))

@section('content')
    <div class="space-y-6">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square text-primary-600 mr-3"></i>
                    {{ t('Edit Role') }}: {{ $role->name }}
                </h2>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ t('Role Name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}"
                                class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                                required @if($role->name === 'admin') readonly @endif>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                             @if($role->name === 'admin')
                                <p class="mt-2 text-sm text-yellow-600">{{ t('The admin role name cannot be changed.') }}</p>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ t('Permissions') }}</h3>
                            <div class="mt-2 space-y-2">
                                @foreach ($permissions as $group => $permissionGroup)
                                    <fieldset class="border rounded-lg p-4">
                                        <legend class="text-base font-medium text-gray-900 dark:text-white">{{ ucfirst($group) }}</legend>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-2">
                                            @foreach ($permissionGroup as $permission)
                                                <div class="flex items-start">
                                                    <div class="flex items-center h-5">
                                                        <input id="permission-{{ $permission->id }}" name="permissions[]"
                                                            value="{{ $permission->id }}" type="checkbox"
                                                            class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded"
                                                            {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                    </div>
                                                    <div class="ml-3 text-sm">
                                                        <label for="permission-{{ $permission->id }}"
                                                            class="font-medium text-gray-700 dark:text-gray-300">{{ $permission->name }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </fieldset>
                                @endforeach
                            </div>
                             @error('permissions')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('roles.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                                {{ t('Cancel') }}
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                {{ t('Update Role') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
