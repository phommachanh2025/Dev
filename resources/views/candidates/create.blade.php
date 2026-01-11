@extends('layouts.app')

@section('title', 'Add Candidate - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-person-plus mr-3"></i>{{ t('Add New Candidate') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                {{ t('Create a new candidate record for recruitment') }}
            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('candidates.index') }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                {{ t('Back to Candidates') }}
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="bi bi-exclamation-triangle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-300">
                        {{ t('There were errors with your submission') }}
                    </h3>
                    <ul class="mt-2 text-sm text-red-700 dark:text-red-400 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('candidates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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
                            {{ t('Email') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               required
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
                        <input type="tel"
                               name="phone"
                               id="phone"
                               required
                               value="{{ old('phone') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Location') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="location"
                           id="location"
                           required
                           value="{{ old('location') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('location') border-red-500 @enderror">
                    @error('location')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Professional Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-briefcase mr-2 text-purple-600 dark:text-purple-400"></i>
                    {{ t('Professional Information') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Work experience and qualifications') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="current_position" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Current Position') }}
                        </label>
                        <input type="text"
                               name="current_position"
                               id="current_position"
                               value="{{ old('current_position') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <div>
                        <label for="experience_years" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Experience (Years)') }}
                        </label>
                        <input type="number"
                               name="experience_years"
                               id="experience_years"
                               min="0"
                               step="1"
                               value="{{ old('experience_years') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <div>
                        <label for="qualification_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Qualification Level') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="qualification_level"
                                id="qualification_level"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('qualification_level') border-red-500 @enderror">
                            <option value="">{{ t('Select Qualification') }}</option>
                            <option value="High School" {{ old('qualification_level') === 'High School' ? 'selected' : '' }}>{{ t('High School') }}</option>
                            <option value="Bachelor" {{ old('qualification_level') === 'Bachelor' ? 'selected' : '' }}>{{ t('Bachelor') }}</option>
                            <option value="Master" {{ old('qualification_level') === 'Master' ? 'selected' : '' }}>{{ t('Master') }}</option>
                            <option value="PhD" {{ old('qualification_level') === 'PhD' ? 'selected' : '' }}>{{ t('PhD') }}</option>
                        </select>
                        @error('qualification_level')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="source" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Source') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="source"
                                id="source"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('source') border-red-500 @enderror">
                            <option value="">{{ t('Select Source') }}</option>
                            <option value="website" {{ old('source') === 'website' ? 'selected' : '' }}>{{ t('Website') }}</option>
                            <option value="job_board" {{ old('source') === 'job_board' ? 'selected' : '' }}>{{ t('Job Board') }}</option>
                            <option value="referral" {{ old('source') === 'referral' ? 'selected' : '' }}>{{ t('Referral') }}</option>
                            <option value="linkedin" {{ old('source') === 'linkedin' ? 'selected' : '' }}>{{ t('LinkedIn') }}</option>
                            <option value="other" {{ old('source') === 'other' ? 'selected' : '' }}>{{ t('Other') }}</option>
                        </select>
                        @error('source')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="summary" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Professional Summary') }}
                    </label>
                    <textarea name="summary"
                              id="summary"
                              rows="3"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">{{ old('summary') }}</textarea>
                </div>

                <div>
                    <label for="skills" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ t('Skills') }}
                    </label>
                    <textarea name="skills"
                              id="skills"
                              rows="3"
                              placeholder="{{ t('Separate skills with comma') }}"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">{{ old('skills') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-file-earmark-text mr-2 text-blue-600 dark:text-blue-400"></i>
                    {{ t('Documents & Portfolio') }}
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Resume and portfolio information') }}
                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="resume_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Resume') }}
                        </label>
                        <input type="file"
                               name="resume_path"
                               id="resume_path"
                               accept=".pdf,.doc,.docx"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ t('PDF, DOC, or DOCX files only') }}</p>
                    </div>

                    <div>
                        <label for="portfolio_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Portfolio URL') }}
                        </label>
                        <input type="url"
                               name="portfolio_url"
                               id="portfolio_url"
                               value="{{ old('portfolio_url') }}"
                               placeholder="https://example.com"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('candidates.index') }}"
               class="inline-flex justify-center py-3 px-6 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                {{ t('Cancel') }}
            </a>
            <button type="submit"
                    class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-plus-lg mr-2"></i>
                {{ t('Add Candidate') }}
            </button>
        </div>
    </form>
</div>
@endsection
