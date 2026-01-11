@extends('layouts.app')

@section('title', t('My Profile') . ' - HRM System')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1 flex items-center">
                <div
                    class="h-16 w-16 rounded-full bg-gradient-to-r from-primary-500 to-purple-600 flex items-center justify-center mr-4 shadow-lg">
                    <span
                        class="text-2xl font-bold text-white">{{ strtoupper(substr($user->first_name, 0, 1)) . strtoupper(substr($user->last_name, 0, 1)) }}</span>
                </div>
                <div>
                    <h2
                        class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                        {{ t('My Profile') }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        {{ str_replace(':name', $user->first_name, t('Welcome back, :name!')) }} -
                        {{ t('Manage your profile and account settings') }}
                    </p>
                </div>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                <button type="button"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                    <i class="bi bi-download mr-2"></i>
                    {{ t('Export Data') }}
                </button>
                <a href="#edit-profile"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                    <i class="bi bi-pencil mr-2"></i>
                    {{ t('Edit Profile') }}
                </a>
            </div>
        </div>

        <!-- Profile Statistics - Similar to Dashboard KPIs -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-gray-100 mb-4">
                <i class="bi bi-speedometer2 mr-2 text-primary-600"></i>{{ t('Profile Overview') }}
            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Profile Completion -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-500 p-3">
                            <i class="bi bi-person-check text-white text-xl"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Profile Completion') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-900 dark:text-gray-100">
                            {{ $stats['profile_completion'] }}%</p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-900 px-4 py-4 sm:px-6">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full"
                                    style="width: {{ $stats['profile_completion'] }}%"></div>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Years of Service -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-purple-500 p-3">
                            <i class="bi bi-award text-white text-xl"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Years of Service') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-900 dark:text-gray-100">
                            {{ $stats['years_of_service'] }}</p>
                        <div class="absolute inset-x-0 bottom-0 bg-purple-50 dark:bg-dark-900 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-purple-600 dark:text-purple-400">{{ $stats['days_since_hire'] }}
                                    {{ t('days total') }}</span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Active Roles -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-500 p-3">
                            <i class="bi bi-shield-check text-white text-xl"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Active Roles') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-900 dark:text-gray-100">{{ $roles->count() }}</p>

                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-900 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-primary-600 dark:text-primary-400">{{ $permissions->count() }} {{ t('permissions') }}</span>

                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Account Status -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-{{ $user->is_active ? 'emerald' : 'red' }}-500 p-3">
                            <i class="bi bi-{{ $user->is_active ? 'check-circle' : 'x-circle' }} text-white text-xl"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            {{ t('Account Status') }}</p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-900 dark:text-gray-100">
                            {{ $user->is_active ? t('Active') : t('Inactive') }}</p>
                        <div
                            class="absolute inset-x-0 bottom-0 bg-{{ $user->is_active ? 'emerald' : 'red' }}-50 dark:bg-dark-900 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-{{ $user->is_active ? 'emerald' : 'red' }}-600 dark:text-{{ $user->is_active ? 'emerald' : 'red' }}-400">{{ t('Since') }}
                                    {{ $user->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- Personal Information & Security -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-gray-100 mb-4">
                <i class="bi bi-person-gear mr-2 text-green-600"></i>{{ t('Personal Information & Security') }}
            </h3>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Personal Information -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-person-vcard mr-2 text-primary-600"></i>{{ t('Personal Details') }}
                    </h4>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Full Name') }}</p>
                                <p class="text-slate-900 dark:text-gray-100">{{ $user->first_name }}
                                    {{ $user->last_name }}</p>
                            </div>
                            <i class="bi bi-person text-slate-400"></i>
                        </div>

                        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Email Address') }}
                                </p>
                                <p class="text-slate-900 dark:text-gray-100">{{ $user->email }}</p>
                            </div>
                            <i class="bi bi-envelope text-slate-400"></i>
                        </div>

                        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Employee ID') }}</p>
                                <p class="text-slate-900 dark:text-gray-100">{{ $user->employee_id ?? t('Not Set') }}</p>
                            </div>
                            <i class="bi bi-hash text-slate-400"></i>
                        </div>

                        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-slate-600 dark:text-gray-300">{{ t('Hire Date') }}</p>
                                <p class="text-slate-900 dark:text-gray-100">
                                    {{ $user->hire_date ? $user->hire_date->format('F d, Y') : t('Not Set') }}</p>
                            </div>
                            <i class="bi bi-calendar-event text-slate-400"></i>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="#edit-profile"
                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                            <i class="bi bi-pencil mr-2"></i>{{ t('Update Information') }}
                        </a>
                    </div>
                </div>

                <!-- Roles & Permissions -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-shield-lock mr-2 text-purple-600"></i>{{ t('Roles & Permissions') }}
                    </h4>

                    <!-- Roles -->
                    <div class="mb-6">
                        <h5 class="text-sm font-semibold text-slate-700 dark:text-gray-200 mb-3 flex items-center">
                            <i class="bi bi-person-badge mr-2 text-purple-500"></i>{{ t('Assigned Roles') }}
                        </h5>
                        <div class="space-y-2">
                            @forelse($roles as $role)
                                <div
                                    class="flex items-center justify-between p-2 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                                    <span
                                        class="text-sm font-medium text-slate-900 dark:text-gray-100">{{ $role->name }}</span>
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-purple-100 dark:bg-purple-800 text-purple-800 dark:text-purple-200">
                                        {{ $role->permissions->count() }} {{ t('permissions') }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 dark:text-gray-400">{{ t('No roles assigned') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Key Permissions -->
                    <div>
                        <h5 class="text-sm font-semibold text-slate-700 dark:text-gray-200 mb-3 flex items-center">
    <i class="bi bi-key mr-2 text-primary-500"></i>{{ t('Key Permissions') }}
    ({{ $permissions->count() }})
</h5>
                        <div class="max-h-40 overflow-y-auto space-y-1">
    @forelse($permissions->take(8) as $permission)
        <div class="flex items-center p-2 bg-primary-50 dark:bg-primary-900/20 rounded">
            <i class="bi bi-check2 text-primary-500 mr-2"></i>
            <span class="text-xs text-slate-700 dark:text-gray-300">{{ $permission->name }}</span>
        </div>
    @empty
        <p class="text-sm text-slate-500 dark:text-gray-400">{{ t('No permissions assigned') }}</p>
    @endforelse
</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Section -->
        <div class="mb-8" id="edit-profile">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-gray-100 mb-4">
                <i class="bi bi-pencil-square mr-2 text-orange-600"></i>{{ t('Update Profile') }}
            </h3>

            <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('First Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="first_name" id="first_name" required
                                value="{{ old('first_name', $user->first_name) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('first_name') border-red-500 @enderror">
                            @error('first_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Last Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="last_name" id="last_name" required
                                value="{{ old('last_name', $user->last_name) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('last_name') border-red-500 @enderror">
                            @error('last_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Email Address') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" required
                                value="{{ old('email', $user->email) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                        <h4 class="text-md font-medium text-slate-900 dark:text-gray-100 mb-4">{{ t('Change Password') }}
                            ({{ t('Optional') }})</h4>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ t('Current Password') }}
                                </label>
                                <input type="password" name="current_password" id="current_password"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('current_password') border-red-500 @enderror">
                                @error('current_password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ t('New Password') }}
                                </label>
                                <input type="password" name="password" id="password"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ t('Confirm New Password') }}
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3 pt-6">
                        <button type="button"
                            class="px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors">
                            {{ t('Cancel') }}
                        </button>
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                            <i class="bi bi-check-lg mr-2"></i>
                            {{ t('Update Profile') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Smooth scrolling for anchor links
                const editButton = document.querySelector('a[href="#edit-profile"]');
                if (editButton) {
                    editButton.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.getElementById('edit-profile').scrollIntoView({
                            behavior: 'smooth'
                        });
                    });
                }

                // Show/hide password fields based on current password input
                const currentPasswordInput = document.getElementById('current_password');
                const passwordFields = document.querySelectorAll('#password, #password_confirmation');

                currentPasswordInput.addEventListener('input', function() {
                    const hasCurrentPassword = this.value.length > 0;
                    passwordFields.forEach(field => {
                        if (hasCurrentPassword) {
                            field.setAttribute('required', 'required');
                            field.parentElement.querySelector('label').innerHTML = field.parentElement
                                .querySelector('label').innerHTML.replace('{{ t('New Password') }}',
                                    '{{ t('New Password') }} <span class="text-red-500">*</span>');
                        } else {
                            field.removeAttribute('required');
                            field.parentElement.querySelector('label').innerHTML = field.parentElement
                                .querySelector('label').replace(' <span class="text-red-500">*</span>',
                                    '');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
