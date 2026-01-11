@extends('layouts.app')

@section('title', t('system_settings'))

@section('content')
    <div class="space-y-6">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-gear mr-3 text-primary-600"></i>{{ t('system_settings') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('manage_system_wide_settings_company_information_and_appearance') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <form method="POST" action="{{ route('settings.initialize') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-slate-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900 transition-colors duration-200"
                        onclick="return confirm('{{ t('are_you_sure_you_want_to_reset_all_settings_to_default') }}')">
                        <i class="bi bi-arrow-clockwise mr-2 text-red-500"></i>
                        {{ t('initialize_defaults') }}
                    </button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-building mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('company_information') }}
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        {{ t('basic_company_details_and_branding') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">
                            {{ t('company_logo') }}
                        </label>
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                @php
                                    $logoValue = $settings->get('general')?->get('company_logo')?->value ?? null;
                                    $faviconValue = $settings->get('general')?->get('company_favicon')?->value ?? null;
                                @endphp
                                @if ($logoValue)
                                    <img class="h-20 w-20 object-cover rounded-lg shadow-lg"
                                        src="{{ asset('storage/' . $logoValue) }}" alt="{{ t('company_logo') }}"
                                        id="logo-preview-img">
                                @else
                                    <div class="h-20 w-20 rounded-lg bg-primary-100 dark:bg-primary-900 flex items-center justify-center shadow-lg"
                                        id="logo-preview-box">
                                        <i class="bi bi-building text-primary-500 dark:text-primary-400 text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_logo" id="company_logo" accept="image/*"
                                    class="block w-full text-sm text-slate-600 dark:text-gray-400
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-medium
                                          file:bg-primary-50 dark:file:bg-primary-900 file:text-primary-700 dark:file:text-primary-300
                                          hover:file:bg-primary-100 dark:hover:file:bg-primary-800
                                          file:transition-colors file:duration-200">
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    {{ t('png_jpg_gif_up_to_2mb') }}
                                </p>
                                @error('company_logo')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">
                            {{ t('company_favicon') }}
                        </label>
                        <div class="flex items-center space-x-4">
                            <div class="shrink-0">
                                @if ($faviconValue)
                                    <img class="h-10 w-10 object-contain rounded shadow-sm"
                                        src="{{ asset('storage/' . $faviconValue) }}" alt="{{ t('company_favicon') }}"
                                        id="favicon-preview-img">
                                @else
                                    <div class="h-10 w-10 rounded bg-primary-100 dark:bg-primary-900 flex items-center justify-center shadow-sm"
                                        id="favicon-preview-box">
                                        <i class="bi bi-image text-primary-600 dark:text-primary-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_favicon" id="company_favicon" accept="image/*"
                                    class="block w-full text-sm text-slate-600 dark:text-gray-400
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-medium
                                          file:bg-primary-50 dark:file:bg-primary-900 file:text-primary-700 dark:file:text-primary-300
                                          hover:file:bg-primary-100 dark:hover:file:bg-primary-800
                                          file:transition-colors file:duration-200">
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    {{ t('favicon_note', ['size' => '32x32']) }}
                                </p>
                                @error('company_favicon')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        @php
                            // Helper to safely retrieve setting values or use default
                            $getSetting = fn($group, $key, $default) => $settings->get($group)?->get($key)?->value ?? $default;
                        @endphp

                        <div>
                            <label for="company_name" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('company_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="company_name" id="company_name" required
                                value="{{ old('company_name', $getSetting('general', 'company_name', 'CRM Laos AutoSales')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('company_name') border-red-500 @enderror">
                            @error('company_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="company_email" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('company_email') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="company_email" id="company_email" required
                                value="{{ old('company_email', $getSetting('general', 'company_email', 'info@laosautosales.com')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('company_email') border-red-500 @enderror">
                            @error('company_email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="company_phone" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('company_phone') }}
                            </label>
                            <input type="text" name="company_phone" id="company_phone"
                                value="{{ old('company_phone', $getSetting('general', 'company_phone', '+856 20 1234 5678')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('company_phone') border-red-500 @enderror">
                            @error('company_phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('currency') }} <span class="text-red-500">*</span>
                            </label>
                            @php $currentCurrency = old('currency', $getSetting('system', 'currency', 'LAK')); @endphp
                            <select name="currency" id="currency" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100">
                                <option value="LAK" {{ $currentCurrency == 'LAK' ? 'selected' : '' }}>LAK -
                                    {{ t('lao_kip') }}</option>
                                <option value="USD" {{ $currentCurrency == 'USD' ? 'selected' : '' }}>USD -
                                    {{ t('us_dollar') }}</option>
                                <option value="THB" {{ $currentCurrency == 'THB' ? 'selected' : '' }}>THB -
                                    {{ t('thai_baht') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="company_address" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                            {{ t('company_address') }}
                        </label>
                        <textarea name="company_address" id="company_address" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('company_address') border-red-500 @enderror">{{ old('company_address', $getSetting('general', 'company_address', 'Vientiane, Laos')) }}</textarea>
                        @error('company_address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-palette mr-2 text-purple-600 dark:text-purple-400"></i>
                        {{ t('appearance') }}
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        {{ t('customize_the_look_and_feel_of_your_system') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="primary_color"
                                class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('primary_color') }}
                            </label>
                            @php $primaryColor = old('primary_color', $getSetting('appearance', 'primary_color', '#3b82f6')); @endphp
                            <div class="flex items-center space-x-3 mt-1">
                                <input type="color" name="primary_color" id="primary_color"
                                    value="{{ $primaryColor }}"
                                    class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600">
                                <input type="text" name="primary_color_text_input" {{-- ໃຊ້ຊື່ຕ່າງກັນເພື່ອຮັບຄ່າ text ໄດ້ຢ່າງຊັດເຈນ --}}
                                    class="block flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    id="primary_color_text" value="{{ $primaryColor }}">
                            </div>
                            @error('primary_color')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="secondary_color"
                                class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('secondary_color') }}
                            </label>
                            @php $secondaryColor = old('secondary_color', $getSetting('appearance', 'secondary_color', '#64748b')); @endphp
                            <div class="flex items-center space-x-3 mt-1">
                                <input type="color" name="secondary_color" id="secondary_color"
                                    value="{{ $secondaryColor }}"
                                    class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600">
                                <input type="text" name="secondary_color_text_input"
                                    class="block flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    id="secondary_color_text" value="{{ $secondaryColor }}">
                            </div>
                            @error('secondary_color')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-cpu mr-2 text-green-600 dark:text-green-400"></i>
                        {{ t('system_configuration') }}
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        {{ t('configure_system_wide_preferences_and_formats') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="timezone" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('timezone') }} <span class="text-red-500">*</span>
                            </label>
                            @php $currentTimezone = old('timezone', $getSetting('system', 'timezone', 'Asia/Vientiane')); @endphp
                            <select name="timezone" id="timezone" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('timezone') border-red-500 @enderror">
                                <option value="Asia/Vientiane"
                                    {{ $currentTimezone == 'Asia/Vientiane' ? 'selected' : '' }}>Asia/Vientiane</option>
                                <option value="Asia/Bangkok" {{ $currentTimezone == 'Asia/Bangkok' ? 'selected' : '' }}>
                                    Asia/Bangkok</option>
                                <option value="UTC" {{ $currentTimezone == 'UTC' ? 'selected' : '' }}>UTC</option>
                                {{-- Consider loading a full list of PHP timezones here for enterprise use --}}
                            </select>
                            @error('timezone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_format" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('date_format') }} <span class="text-red-500">*</span>
                            </label>
                            @php $currentDateFormat = old('date_format', $getSetting('system', 'date_format', 'Y-m-d')); @endphp
                            <select name="date_format" id="date_format" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('date_format') border-red-500 @enderror">
                                <option value="Y-m-d" {{ $currentDateFormat == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD
                                    ({{ \Carbon\Carbon::now()->format('Y-m-d') }})</option>
                                <option value="d/m/Y" {{ $currentDateFormat == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY
                                    ({{ \Carbon\Carbon::now()->format('d/m/Y') }})</option>
                                <option value="m/d/Y" {{ $currentDateFormat == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY
                                    ({{ \Carbon\Carbon::now()->format('m/d/Y') }})</option>
                            </select>
                            @error('date_format')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="time_format" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                {{ t('time_format') }} <span class="text-red-500">*</span>
                            </label>
                            @php $currentTimeFormat = old('time_format', $getSetting('system', 'time_format', 'H:i')); @endphp
                            <select name="time_format" id="time_format" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 @error('time_format') border-red-500 @enderror">
                                <option value="H:i" {{ $currentTimeFormat == 'H:i' ? 'selected' : '' }}>24-hour
                                    ({{ \Carbon\Carbon::now()->format('H:i') }})</option>
                                <option value="g:i A" {{ $currentTimeFormat == 'g:i A' ? 'selected' : '' }}>12-hour
                                    ({{ \Carbon\Carbon::now()->format('g:i A') }})</option>
                            </select>
                            @error('time_format')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200">
                    <i class="bi bi-check-lg mr-2"></i>
                    {{ t('save_settings') }}
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logo preview
            const logoInput = document.getElementById('company_logo');
            const logoPreviewBox = document.getElementById('logo-preview-box') || document.getElementById(
                'logo-preview-img').parentNode;

            logoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing content or image
                        logoPreviewBox.innerHTML = '';
                        logoPreviewBox.classList.remove('bg-primary-100', 'dark:bg-primary-900', 'flex',
                            'items-center', 'justify-center');

                        // Create new image element
                        const img = document.createElement('img');
                        img.classList.add('h-20', 'w-20', 'object-cover', 'rounded-lg', 'shadow-lg');
                        img.src = e.target.result;
                        img.alt = "{{ t('logo_preview') }}";

                        logoPreviewBox.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Color input sync: Color Picker <-> Text Input (Hex Value)
            const primaryColor = document.getElementById('primary_color');
            const primaryColorText = document.getElementById('primary_color_text');
            const secondaryColor = document.getElementById('secondary_color');
            const secondaryColorText = document.getElementById('secondary_color_text');

            primaryColor.addEventListener('input', function() {
                primaryColorText.value = primaryColor.value.toUpperCase();
            });
            primaryColorText.addEventListener('input', function() {
                // Simple validation for hex format (e.g., #FFFFFF)
                if (/^#([0-9A-F]{3}){1,2}$/i.test(primaryColorText.value)) {
                    primaryColor.value = primaryColorText.value;
                }
            });

            secondaryColor.addEventListener('input', function() {
                secondaryColorText.value = secondaryColor.value.toUpperCase();
            });
            secondaryColorText.addEventListener('input', function() {
                if (/^#([0-9A-F]{3}){1,2}$/i.test(secondaryColorText.value)) {
                    secondaryColor.value = secondaryColorText.value;
                }
            });

            // Favicon preview
            const faviconInput = document.getElementById('company_favicon');
            if (faviconInput) {
                const faviconPreviewBox = document.getElementById('favicon-preview-box') || (document
                    .getElementById('favicon-preview-img') ? document.getElementById('favicon-preview-img')
                    .parentNode : null);
                faviconInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file && faviconPreviewBox) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            faviconPreviewBox.innerHTML = '';
                            faviconPreviewBox.classList.remove('bg-primary-100', 'dark:bg-primary-900',
                                'flex', 'items-center', 'justify-center');

                            const img = document.createElement('img');
                            img.classList.add('h-10', 'w-10', 'object-contain', 'rounded', 'shadow-sm');
                            img.src = e.target.result;
                            img.alt = "{{ t('company_favicon') }}";

                            faviconPreviewBox.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
@endsection
