{{-- Theme Presets Component --}}
<div class="mt-6">
    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
        {{ t('Color Presets') }}
    </h4>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
            $presets = App\Services\ThemeService::getThemePresets();
        @endphp

        @foreach ($presets as $key => $preset)
            <div class="theme-preset cursor-pointer group" data-primary="{{ $preset['primary_color'] }}"
                data-secondary="{{ $preset['secondary_color'] }}" onclick="applyThemePreset('{{ $key }}')">
                <div
                    class="border-2 border-gray-200 dark:border-gray-600 rounded-lg p-3 hover:border-gray-300 dark:hover:border-gray-500 transition-colors group-hover:shadow-md">
                    <div class="flex space-x-2 mb-2">
                        <div class="w-6 h-6 rounded-full border border-gray-300 dark:border-gray-600"
                            style="background-color: {{ $preset['primary_color'] }}"></div>
                        <div class="w-6 h-6 rounded-full border border-gray-300 dark:border-gray-600"
                            style="background-color: {{ $preset['secondary_color'] }}"></div>
                    </div>
                    <div class="text-xs font-medium text-gray-700 dark:text-gray-300">
                        {{ $preset['name'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    function applyThemePreset(presetKey) {
        const preset = document.querySelector(`[onclick="applyThemePreset('${presetKey}')"]`);
        const primaryColor = preset.dataset.primary;
        const secondaryColor = preset.dataset.secondary;

        // Update color inputs
        const primaryColorPicker = document.getElementById('primary_color');
        const primaryColorText = document.getElementById('primary_color_text');
        const secondaryColorPicker = document.getElementById('secondary_color');
        const secondaryColorText = document.getElementById('secondary_color_text');

        if (primaryColorPicker) primaryColorPicker.value = primaryColor;
        if (primaryColorText) primaryColorText.value = primaryColor;
        if (secondaryColorPicker) secondaryColorPicker.value = secondaryColor;
        if (secondaryColorText) secondaryColorText.value = secondaryColor;

        // Update CSS variables immediately for preview
        updateCSSVariable('--primary-color', primaryColor);
        updateCSSVariable('--secondary-color', secondaryColor);

        // Update RGB values for transparency effects
        const primaryRgb = hexToRgb(primaryColor);
        const secondaryRgb = hexToRgb(secondaryColor);
        updateCSSVariable('--primary-rgb', primaryRgb);
        updateCSSVariable('--secondary-rgb', secondaryRgb);

        // Auto-save both colors to database
        saveBulkThemeSettings({
            primary_color: primaryColor,
            secondary_color: secondaryColor
        });

        // Show success message
        showNotification('Theme preset applied and saved!', 'success');
    }

    // Function to save multiple theme settings at once
    function saveBulkThemeSettings(data) {
        fetch('/settings/api/theme', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    console.log('Theme settings saved successfully');
                } else {
                    showNotification('Failed to save theme preset', 'error');
                }
            })
            .catch(error => {
                console.error('Error saving theme preset:', error);
                showNotification('Error saving theme preset', 'error');
            });
    }

    function hexToRgb(hex) {
        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        if (result) {
            const r = parseInt(result[1], 16);
            const g = parseInt(result[2], 16);
            const b = parseInt(result[3], 16);
            return `${r}, ${g}, ${b}`;
        }
        return '0, 0, 0';
    }

    function showNotification(message, type = 'success') {
        // Simple notification system
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-4 py-2 rounded-md text-white z-50 ${
        type === 'success' ? 'bg-green-500' : 
        type === 'info' ? 'bg-primary-500' : 
        'bg-red-500'
    }`;
        notification.textContent = message;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Update color text inputs when color pickers change
    document.addEventListener('DOMContentLoaded', function() {
        const primaryColorPicker = document.getElementById('primary_color');
        const primaryColorText = document.getElementById('primary_color_text');
        const secondaryColorPicker = document.getElementById('secondary_color');
        const secondaryColorText = document.getElementById('secondary_color_text');

        if (primaryColorPicker) {
            primaryColorPicker.addEventListener('input', function(e) {
                const color = e.target.value;
                if (primaryColorText) {
                    primaryColorText.value = color;
                }
                updateCSSVariable('--primary-color', color);
                updateCSSVariable('--primary-rgb', hexToRgb(color));

                // Auto-save theme setting via API
                saveThemeColorSetting('primary_color', color);
            });
        }

        if (secondaryColorPicker) {
            secondaryColorPicker.addEventListener('input', function(e) {
                const color = e.target.value;
                if (secondaryColorText) {
                    secondaryColorText.value = color;
                }
                updateCSSVariable('--secondary-color', color);
                updateCSSVariable('--secondary-rgb', hexToRgb(color));

                // Auto-save theme setting via API
                saveThemeColorSetting('secondary_color', color);
            });
        }
    });

    // Function to update CSS variables safely
    function updateCSSVariable(property, value) {
        try {
            document.documentElement.style.setProperty(property, value);
        } catch (error) {
            console.warn('Failed to update CSS variable:', property, error);
        }
    }

    // Function to auto-save theme settings
    function saveThemeColorSetting(key, value) {
        const data = {};
        data[key] = value;

        fetch('/settings/api/theme', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showNotification('Theme updated automatically!', 'success');
                } else {
                    showNotification('Failed to save theme changes', 'error');
                }
            })
            .catch(error => {
                console.error('Error saving theme:', error);
                showNotification('Error saving theme changes', 'error');
            });
    }
</script>
