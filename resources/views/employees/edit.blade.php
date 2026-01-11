@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ t('Edit Employee') }}
                        </h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ t('Update employee information') }}
                        </p>
                    </div>
                    <a href="{{ route('employees.show', $employee) }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600">
                        <i class="bi bi-arrow-left mr-2"></i>
                        {{ t('Back') }}
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('employees.update', $employee) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        {{ t('Personal Information') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('First Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $employee->first_name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('first_name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Last Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $employee->last_name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('last_name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Email') }}
                            </label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email', $employee->email) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Phone') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="phone" name="phone"
                                value="{{ old('phone', $employee->phone) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Date of Birth') }}
                            </label>
                            <input type="date" id="date_of_birth" name="date_of_birth"
                                value="{{ old('date_of_birth', $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('date_of_birth')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Gender') }}
                            </label>
                            <select id="gender" name="gender"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Gender') }}</option>
                                <option value="male" {{ old('gender', $employee->gender) === 'male' ? 'selected' : '' }}>
                                    {{ t('Male') }}</option>
                                <option value="female"
                                    {{ old('gender', $employee->gender) === 'female' ? 'selected' : '' }}>
                                    {{ t('Female') }}</option>
                                <option value="other"
                                    {{ old('gender', $employee->gender) === 'other' ? 'selected' : '' }}>
                                    {{ t('Other') }}</option>
                            </select>
                            @error('gender')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Address') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea id="address" name="address" rows="3" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">{{ old('address', $employee->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location Fields -->
                        <div>
                            <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Country') }}
                            </label>
                            <select name="country_id" id="country_id" onchange="loadProvinces(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Country') }}</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ old('country_id', $employee->country_id) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="province_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Province') }}
                            </label>
                            <select name="province_id" id="province_id" onchange="loadDistricts(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Province') }}</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}"
                                        {{ old('province_id', $employee->province_id) == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="district_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('District') }}
                            </label>
                            <select name="district_id" id="district_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select District') }}</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}"
                                        {{ old('district_id', $employee->district_id) == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="national_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('National ID') }}
                            </label>
                            <input type="text" id="national_id" name="national_id"
                                value="{{ old('national_id', $employee->national_id) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('national_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="passport_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Passport Number') }}
                            </label>
                            <input type="text" id="passport_number" name="passport_number"
                                value="{{ old('passport_number', $employee->passport_number) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('passport_number')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="marital_status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Marital Status') }}
                            </label>
                            <select id="marital_status" name="marital_status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Status') }}</option>
                                <option value="single"
                                    {{ old('marital_status', $employee->marital_status) === 'single' ? 'selected' : '' }}>
                                    {{ t('Single') }}</option>
                                <option value="married"
                                    {{ old('marital_status', $employee->marital_status) === 'married' ? 'selected' : '' }}>
                                    {{ t('Married') }}</option>
                                <option value="divorced"
                                    {{ old('marital_status', $employee->marital_status) === 'divorced' ? 'selected' : '' }}>
                                    {{ t('Divorced') }}</option>
                                <option value="widowed"
                                    {{ old('marital_status', $employee->marital_status) === 'widowed' ? 'selected' : '' }}>
                                    {{ t('Widowed') }}</option>
                            </select>
                            @error('marital_status')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        {{ t('Emergency Contact') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="emergency_contact_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Contact Name') }}
                            </label>
                            <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                                value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('emergency_contact_name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="emergency_contact_phone"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Contact Phone') }}
                            </label>
                            <input type="text" id="emergency_contact_phone" name="emergency_contact_phone"
                                value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('emergency_contact_phone')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="emergency_contact_relationship"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Relationship') }}
                            </label>
                            <input type="text" id="emergency_contact_relationship"
                                name="emergency_contact_relationship"
                                value="{{ old('emergency_contact_relationship', $employee->emergency_contact_relationship) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('emergency_contact_relationship')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Employment Information Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        {{ t('Employment Information') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="job_title_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Job Title') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="job_title_id" id="job_title_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('job_title_id') border-red-500 @enderror">
                                <option value="">{{ t('Select Job Title') }}</option>
                                @foreach ($jobTitles as $jobTitle)
                                    <option value="{{ $jobTitle->id }}"
                                        {{ old('job_title_id', $employee->job_title_id) == $jobTitle->id ? 'selected' : '' }}>
                                        {{ $jobTitle->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_title_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Department') }}
                            </label>
                            <select id="department_id" name="department_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Department') }}</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Manager') }}
                            </label>
                            <select id="manager_id" name="manager_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Manager') }}</option>
                                @foreach ($managers as $manager)
                                    <option value="{{ $manager->id }}"
                                        {{ old('manager_id', $employee->manager_id) == $manager->id ? 'selected' : '' }}>
                                        {{ $manager->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="employment_type"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Employment Type') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="employment_type" name="employment_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="">{{ t('Select Type') }}</option>
                                <option value="permanent"
                                    {{ old('employment_type', $employee->employment_type) === 'permanent' ? 'selected' : '' }}>
                                    {{ t('Permanent') }}</option>
                                <option value="contract"
                                    {{ old('employment_type', $employee->employment_type) === 'contract' ? 'selected' : '' }}>
                                    {{ t('Contract') }}</option>
                                <option value="part_time"
                                    {{ old('employment_type', $employee->employment_type) === 'part_time' ? 'selected' : '' }}>
                                    {{ t('Part Time') }}</option>
                                <option value="intern"
                                    {{ old('employment_type', $employee->employment_type) === 'intern' ? 'selected' : '' }}>
                                    {{ t('Intern') }}</option>
                                <option value="consultant"
                                    {{ old('employment_type', $employee->employment_type) === 'consultant' ? 'selected' : '' }}>
                                    {{ t('Consultant') }}</option>
                            </select>
                            @error('employment_type')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Hire Date') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="hire_date" name="hire_date"
                                value="{{ old('hire_date', $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '') }}"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('hire_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="probation_end_date"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Probation End Date') }}
                            </label>
                            <input type="date" id="probation_end_date" name="probation_end_date"
                                value="{{ old('probation_end_date', $employee->probation_end_date ? \Carbon\Carbon::parse($employee->probation_end_date)->format('Y-m-d') : '') }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('probation_end_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Status') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="active"
                                    {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>
                                    {{ t('Active') }}</option>
                                <option value="inactive"
                                    {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>
                                    {{ t('Inactive') }}</option>
                                <option value="terminated"
                                    {{ old('status', $employee->status) === 'terminated' ? 'selected' : '' }}>
                                    {{ t('Terminated') }}</option>
                                <option value="resigned"
                                    {{ old('status', $employee->status) === 'resigned' ? 'selected' : '' }}>
                                    {{ t('Resigned') }}</option>
                                <option value="on_leave"
                                    {{ old('status', $employee->status) === 'on_leave' ? 'selected' : '' }}>
                                    {{ t('On Leave') }}</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Termination fields (show only if status is terminated/resigned) -->
                    <div id="termination-fields" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6"
                        style="display: none;">
                        <div>
                            <label for="termination_date"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Termination Date') }}
                            </label>
                            <input type="date" id="termination_date" name="termination_date"
                                value="{{ old('termination_date', $employee->termination_date) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('termination_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="termination_reason"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Termination Reason') }}
                            </label>
                            <textarea id="termination_reason" name="termination_reason" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">{{ old('termination_reason', $employee->termination_reason) }}</textarea>
                            @error('termination_reason')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Salary Information Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        {{ t('Salary Information') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="salary_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Salary Amount') }}
                            </label>
                            <input type="number" id="salary_amount" name="salary_amount"
                                value="{{ old('salary_amount', $employee->salary_amount) }}" step="0.01"
                                min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('salary_amount')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="salary_currency"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Currency') }}
                            </label>
                            <select id="salary_currency" name="salary_currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="LAK"
                                    {{ old('salary_currency', $employee->salary_currency) === 'LAK' ? 'selected' : '' }}>
                                    LAK (ກີບ)</option>
                                <option value="USD"
                                    {{ old('salary_currency', $employee->salary_currency) === 'USD' ? 'selected' : '' }}>
                                    USD ($)</option>
                                <option value="THB"
                                    {{ old('salary_currency', $employee->salary_currency) === 'THB' ? 'selected' : '' }}>
                                    THB (฿)</option>
                            </select>
                            @error('salary_currency')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bank_account_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Bank Account Number') }}
                            </label>
                            <input type="text" id="bank_account_number" name="bank_account_number"
                                value="{{ old('bank_account_number', $employee->bank_account_number) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('bank_account_number')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bank_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Bank Name') }}
                            </label>
                            <select name="bank_name" id="bank_name"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('bank_name') border-red-500 @enderror">
                                <option value="">{{ t('Select Bank') }}</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->name }}"
                                        {{ old('bank_name', $employee->bank_name) == $bank->name ? 'selected' : '' }}>
                                        {{ $bank->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tax_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Tax ID') }}
                            </label>
                            <input type="text" id="tax_id" name="tax_id"
                                value="{{ old('tax_id', $employee->tax_id) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('tax_id')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="social_security_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Social Security Number') }}
                            </label>
                            <input type="text" id="social_security_number" name="social_security_number"
                                value="{{ old('social_security_number', $employee->social_security_number) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            @error('social_security_number')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">

                        {{ t('Additional Notes') }}
                    </h3>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Notes') }}
                        </label>
                        <textarea id="notes" name="notes" rows="4"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">{{ old('notes', $employee->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ route('employees.show', $employee) }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">

                            {{ t('Cancel') }}
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-check-lg mr-2"></i>
                            {{ t('Update Employee') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const terminationFields = document.getElementById('termination-fields');

            function toggleTerminationFields() {
                const status = statusSelect.value;
                if (status === 'terminated' || status === 'resigned') {
                    terminationFields.style.display = 'grid';
                } else {
                    terminationFields.style.display = 'none';
                }
            }

            statusSelect.addEventListener('change', toggleTerminationFields);
            toggleTerminationFields(); // Check on page load
        });

        // Cascading dropdowns for location
        async function loadProvinces(countryId) {
            const provinceSelect = document.getElementById('province_id');
            const districtSelect = document.getElementById('district_id');

            provinceSelect.innerHTML = '<option value="">{{ t('Select Province') }}</option>';
            districtSelect.innerHTML = '<option value="">{{ t('Select District') }}</option>';

            if (!countryId) return;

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

            districtSelect.innerHTML = '<option value="">{{ t('Select District') }}</option>';

            if (!provinceId) return;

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
