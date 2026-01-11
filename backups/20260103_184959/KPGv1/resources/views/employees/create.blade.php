@extends('layouts.app')

@section('title', 'Add Employee - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-person-plus mr-3"></i>{{ t('Add New Employee') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Create a new employee record with complete information') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('employees.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Employees') }}
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('employees.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Personal Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-person mr-2 text-primary-600 dark:text-primary-400"></i>
                    {{ t('Personal Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Basic personal details and contact information') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
            
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('First Name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="first_name" 
                               id="first_name" 
                               required
                               value="{{ old('first_name') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('first_name') border-red-500 @enderror">
                        @error('first_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Last Name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="last_name" 
                               id="last_name" 
                               required
                               value="{{ old('last_name') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('last_name') border-red-500 @enderror">
                        @error('last_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Email') }}
                        </label>
                        <input type="email" 
                               name="email" 
                               id="email"
                               value="{{ old('email') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Phone') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               required
                               value="{{ old('phone') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Date of Birth') }}
                        </label>
                        <input type="date" 
                               name="date_of_birth" 
                               id="date_of_birth"
                               value="{{ old('date_of_birth') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('date_of_birth') border-red-500 @enderror">
                        @error('date_of_birth')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Gender') }}
                        </label>
                        <select name="gender" 
                                id="gender"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('Select Gender') }}</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>{{ t('Male') }}</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>{{ t('Female') }}</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>{{ t('Other') }}</option>
                        </select>
                        @error('gender')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Address') }} <span class="text-red-500">*</span>
                    </label>
                    <textarea name="address" 
                              id="address" 
                              rows="3" 
                              required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location Fields -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Country') }}
                        </label>
                        <select name="country_id"
                                id="country_id"
                                onchange="loadProvinces(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('country_id') border-red-500 @enderror">
                            <option value="">{{ t('Select Country') }}</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="province_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Province') }}
                        </label>
                        <select name="province_id"
                                id="province_id"
                                onchange="loadDistricts(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('province_id') border-red-500 @enderror">
                            <option value="">{{ t('Select Province') }}</option>
                        </select>
                        @error('province_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="district_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('District') }}
                        </label>
                        <select name="district_id"
                                id="district_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('district_id') border-red-500 @enderror">
                            <option value="">{{ t('Select District') }}</option>
                        </select>
                        @error('district_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="national_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('National ID') }}
                        </label>
                        <input type="text" 
                               name="national_id" 
                               id="national_id"
                               value="{{ old('national_id') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('national_id') border-red-500 @enderror">
                        @error('national_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="marital_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Marital Status') }}
                        </label>
                        <select name="marital_status" 
                                id="marital_status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('Select Status') }}</option>
                            <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>{{ t('Single') }}</option>
                            <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>{{ t('Married') }}</option>
                            <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>{{ t('Divorced') }}</option>
                            <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>{{ t('Widowed') }}</option>
                        </select>
                        @error('marital_status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Contact Section -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-telephone mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Emergency Contact') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Emergency contact information for the employee') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Contact Name') }}
                        </label>
                        <input type="text" 
                               name="emergency_contact_name" 
                               id="emergency_contact_name"
                               value="{{ old('emergency_contact_name') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('emergency_contact_name') border-red-500 @enderror">
                        @error('emergency_contact_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Contact Phone') }}
                        </label>
                        <input type="text" 
                               name="emergency_contact_phone" 
                               id="emergency_contact_phone"
                               value="{{ old('emergency_contact_phone') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('emergency_contact_phone') border-red-500 @enderror">
                        @error('emergency_contact_phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_contact_relationship" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Relationship') }}
                        </label>
                        <input type="text" 
                               name="emergency_contact_relationship" 
                               id="emergency_contact_relationship"
                               value="{{ old('emergency_contact_relationship') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('emergency_contact_relationship') border-red-500 @enderror">
                        @error('emergency_contact_relationship')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-briefcase mr-2 text-purple-600 dark:text-purple-400"></i>
                    {{ t('Employment Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Job details, department assignment, and employment terms') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="job_title_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Job Title') }} <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="job_title_id"
                                    id="job_title_id"
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('job_title_id') border-red-500 @enderror">
                                <option value="">{{ t('Select Job Title') }}</option>
                                @foreach($jobTitles as $jobTitle)
                                    <option value="{{ $jobTitle->id }}" {{ old('job_title_id') == $jobTitle->id ? 'selected' : '' }}>
                                        {{ $jobTitle->title }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    onclick="openJobTitleModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> {{ t('New') }}
                            </button>
                        </div>
                        @error('job_title_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Department') }}
                        </label>
                        <div class="flex gap-2">
                            <select name="department_id"
                                    id="department_id"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('department_id') border-red-500 @enderror">
                                <option value="">{{ t('Select Department') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    onclick="openDepartmentModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> {{ t('New') }}
                            </button>
                        </div>
                        @error('department_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Manager') }}
                        </label>
                        <select name="manager_id" 
                                id="manager_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('Select Manager') }}</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('manager_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="employment_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Employment Type') }} <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="employment_type_id"
                                    id="employment_type_id"
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('employment_type_id') border-red-500 @enderror">
                                <option value="">{{ t('Select Type') }}</option>
                                @foreach($employmentTypes as $employmentType)
                                    <option value="{{ $employmentType->id }}" {{ old('employment_type_id') == $employmentType->id ? 'selected' : '' }}>
                                        {{ $employmentType->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    onclick="openEmploymentTypeModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> {{ t('New') }}
                            </button>
                        </div>
                        @error('employment_type_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Hire Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="hire_date" 
                               id="hire_date" 
                               required
                               value="{{ old('hire_date', date('Y-m-d')) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('hire_date') border-red-500 @enderror">
                        @error('hire_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="probation_end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Probation End Date') }}
                        </label>
                        <input type="date" 
                               name="probation_end_date" 
                               id="probation_end_date"
                               value="{{ old('probation_end_date') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('probation_end_date') border-red-500 @enderror">
                        @error('probation_end_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Salary Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-currency-dollar mr-2 text-green-600 dark:text-green-400"></i>
                    {{ t('Salary Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Compensation and banking details') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="salary_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Salary Amount') }}
                        </label>
                        <input type="number" 
                               name="salary_amount" 
                               id="salary_amount" 
                               step="0.01" 
                               min="0"
                               value="{{ old('salary_amount') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('salary_amount') border-red-500 @enderror">
                        @error('salary_amount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="salary_currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Currency') }}
                        </label>
                        <select name="salary_currency" 
                                id="salary_currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="LAK" {{ old('salary_currency', 'LAK') == 'LAK' ? 'selected' : '' }}>LAK (ກີບ)</option>
                            <option value="USD" {{ old('salary_currency') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                            <option value="THB" {{ old('salary_currency') == 'THB' ? 'selected' : '' }}>THB (฿)</option>
                        </select>
                        @error('salary_currency')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bank_account_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Bank Account Number') }}
                        </label>
                        <input type="text" 
                               name="bank_account_number" 
                               id="bank_account_number"
                               value="{{ old('bank_account_number') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('bank_account_number') border-red-500 @enderror">
                        @error('bank_account_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bank_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Bank Name') }}
                        </label>
                        <select name="bank_name"
                                id="bank_name"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('bank_name') border-red-500 @enderror">
                            <option value="">{{ t('Select Bank') }}</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->name }}" {{ old('bank_name') == $bank->name ? 'selected' : '' }}>
                                    {{ $bank->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('bank_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- User Account Creation -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-person-check mr-2 text-indigo-600 dark:text-indigo-400"></i>
                    {{ t('User Account') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Create a user account for system access') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="create_user_account" 
                           name="create_user_account" 
                           value="1" 
                           {{ old('create_user_account') ? 'checked' : '' }}
                           class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-dark-600 rounded">
                    <label for="create_user_account" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">
                        {{ t('Create user account for this employee') }}
                    </label>
                </div>

                <div id="user-account-fields" class="grid grid-cols-1 gap-6 sm:grid-cols-2" style="display: none;">
                    <div>
                        <label for="user_role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('User Role') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="user_role" 
                                id="user_role"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ t('Select Role') }}</option>
                            <option value="admin" {{ old('user_role') == 'admin' ? 'selected' : '' }}>{{ t('Admin') }}</option>
                            <option value="hr_manager" {{ old('user_role') == 'hr_manager' ? 'selected' : '' }}>{{ t('HR Manager') }}</option>
                            <option value="hr_staff" {{ old('user_role') == 'hr_staff' ? 'selected' : '' }}>{{ t('HR Staff') }}</option>
                            <option value="manager" {{ old('user_role') == 'manager' ? 'selected' : '' }}>{{ t('Manager') }}</option>
                            <option value="employee" {{ old('user_role', 'employee') == 'employee' ? 'selected' : '' }}>{{ t('Employee') }}</option>
                            <option value="viewer" {{ old('user_role') == 'viewer' ? 'selected' : '' }}>{{ t('Viewer') }}</option>
                        </select>
                        @error('user_role')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Password') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-plus-lg mr-2"></i>
                {{ t('Create Employee') }}
            </button>
        </div>
    </form>
</div>

<!-- Job Title Modal -->
<div id="jobTitleModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                {{ t('Add New Job Title') }}
            </h3>
            <form id="jobTitleForm" onsubmit="saveJobTitle(event)">
                <div class="mb-4">
                    <label for="new_job_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Job Title Name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_job_title" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="job_title_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Description') }}
                    </label>
                    <textarea id="job_title_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeJobTitleModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        {{ t('Cancel') }}
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        {{ t('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Employment Type Modal -->
<div id="employmentTypeModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                {{ t('Add New Employment Type') }}
            </h3>
            <form id="employmentTypeForm" onsubmit="saveEmploymentType(event)">
                <div class="mb-4">
                    <label for="new_employment_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Employment Type Name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_employment_type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="employment_type_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Description') }}
                    </label>
                    <textarea id="employment_type_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeEmploymentTypeModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        {{ t('Cancel') }}
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        {{ t('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Department Modal -->
<div id="departmentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                {{ t('Add New Department') }}
            </h3>
            <form id="departmentForm" onsubmit="saveDepartment(event)">
                <div class="mb-4">
                    <label for="new_department_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Department Name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_department_name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="department_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Description') }}
                    </label>
                    <textarea id="department_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeDepartmentModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        {{ t('Cancel') }}
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        {{ t('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const createUserCheckbox = document.getElementById('create_user_account');
    const userAccountFields = document.getElementById('user-account-fields');

    function toggleUserAccountFields() {
        if (createUserCheckbox.checked) {
            userAccountFields.style.display = 'grid';
        } else {
            userAccountFields.style.display = 'none';
        }
    }

    createUserCheckbox.addEventListener('change', toggleUserAccountFields);
    toggleUserAccountFields(); // Check on page load
});

// Job Title Modal Functions
function openJobTitleModal() {
    document.getElementById('jobTitleModal').classList.remove('hidden');
}

function closeJobTitleModal() {
    document.getElementById('jobTitleModal').classList.add('hidden');
    document.getElementById('jobTitleForm').reset();
}

async function saveJobTitle(event) {
    event.preventDefault();

    const title = document.getElementById('new_job_title').value;
    const description = document.getElementById('job_title_description').value;

    try {
        const response = await fetch('/api/job-titles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ title, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('job_title_id');
            const option = new Option(data.title, data.id, true, true);
            select.add(option);

            closeJobTitleModal();

            // Show success message
            alert('{{ t("Job title created successfully") }}');
        } else {
            alert(data.message || '{{ t("Error creating job title") }}');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('{{ t("Error creating job title") }}');
    }
}

// Employment Type Modal Functions
function openEmploymentTypeModal() {
    document.getElementById('employmentTypeModal').classList.remove('hidden');
}

function closeEmploymentTypeModal() {
    document.getElementById('employmentTypeModal').classList.add('hidden');
    document.getElementById('employmentTypeForm').reset();
}

async function saveEmploymentType(event) {
    event.preventDefault();

    const name = document.getElementById('new_employment_type').value;
    const description = document.getElementById('employment_type_description').value;

    try {
        const response = await fetch('/api/employment-types', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('employment_type_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);

            closeEmploymentTypeModal();

            // Show success message
            alert('{{ t("Employment type created successfully") }}');
        } else {
            alert(data.message || '{{ t("Error creating employment type") }}');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('{{ t("Error creating employment type") }}');
    }
}

// Department Modal Functions
function openDepartmentModal() {
    document.getElementById('departmentModal').classList.remove('hidden');
}

function closeDepartmentModal() {
    document.getElementById('departmentModal').classList.add('hidden');
    document.getElementById('departmentForm').reset();
}

async function saveDepartment(event) {
    event.preventDefault();

    const name = document.getElementById('new_department_name').value;
    const description = document.getElementById('department_description').value;

    try {
        const response = await fetch('/api/departments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('department_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);

            closeDepartmentModal();

            // Show success message
            alert('{{ t("Department created successfully") }}');
        } else {
            alert(data.message || '{{ t("Error creating department") }}');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('{{ t("Error creating department") }}');
    }
}

// Location Cascading Dropdowns
async function loadProvinces(countryId) {
    const provinceSelect = document.getElementById('province_id');
    const districtSelect = document.getElementById('district_id');

    // Clear province and district dropdowns
    provinceSelect.innerHTML = '<option value="">{{ t("Select Province") }}</option>';
    districtSelect.innerHTML = '<option value="">{{ t("Select District") }}</option>';

    if (!countryId) {
        return;
    }

    try {
        const response = await fetch(`/api/provinces?country_id=${countryId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const provinces = await response.json();

        if (response.ok) {
            provinces.forEach(province => {
                const option = new Option(province.name, province.id);
                provinceSelect.add(option);
            });
        }
    } catch (error) {
        console.error('Error loading provinces:', error);
    }
}

async function loadDistricts(provinceId) {
    const districtSelect = document.getElementById('district_id');

    // Clear district dropdown
    districtSelect.innerHTML = '<option value="">{{ t("Select District") }}</option>';

    if (!provinceId) {
        return;
    }

    try {
        const response = await fetch(`/api/districts?province_id=${provinceId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const districts = await response.json();

        if (response.ok) {
            districts.forEach(district => {
                const option = new Option(district.name, district.id);
                districtSelect.add(option);
            });
        }
    } catch (error) {
        console.error('Error loading districts:', error);
    }
}
</script>
@endsection