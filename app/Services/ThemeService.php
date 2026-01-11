<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class ThemeService
{
    const CACHE_KEY = 'system_theme';
    const CACHE_TTL = 3600; // 1 hour

    /**
     * Get current theme configuration
     */
    public static function getTheme(): array
    {
        // For theme colors, always get fresh data for real-time updates
        // Cache only static settings that don't change frequently
        $staticSettings = Cache::remember(self::CACHE_KEY . '_static', self::CACHE_TTL, function () {
            return [
                'company_name' => Setting::get('company_name', 'HRM System'),
                'company_logo' => Setting::get('company_logo'),
                'company_email' => Setting::get('company_email'),
                'company_phone' => Setting::get('company_phone'),
                'company_address' => Setting::get('company_address'),
                'currency' => Setting::get('currency', 'LAK'),
                'timezone' => Setting::get('timezone', 'Asia/Vientiane'),
                'date_format' => Setting::get('date_format', 'Y-m-d'),
                'time_format' => Setting::get('time_format', 'H:i'),
            ];
        });

        // Always get fresh theme colors for real-time updates
        $themeColors = [
            'primary_color' => Setting::get('primary_color', '#3b82f6'),
            'secondary_color' => Setting::get('secondary_color', '#64748b'),
        ];

        return array_merge($staticSettings, $themeColors);
    }

    /**
     * Update theme and clear cache
     */
    public static function updateTheme(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $group = self::getSettingGroup($key);
            Setting::set($key, $value, 'string', $group);
        }

        self::clearCache();
    }

    /**
     * Clear theme cache
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Get CSS variables for dynamic theming
     */
    public static function getCssVariables(): string
    {
        $theme = self::getTheme();
        
        return "
        :root {
            --primary-color: {$theme['primary_color']};
            --secondary-color: {$theme['secondary_color']};
            --primary-rgb: " . self::hexToRgb($theme['primary_color']) . ";
            --secondary-rgb: " . self::hexToRgb($theme['secondary_color']) . ";
        }";
    }

    /**
     * Convert hex color to RGB
     */
    private static function hexToRgb(string $hex): string
    {
        $hex = ltrim($hex, '#');
        
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        return "$r, $g, $b";
    }

    /**
     * Get setting group based on key
     */
    private static function getSettingGroup(string $key): string
    {
        $groupMap = [
            'primary_color' => 'appearance',
            'secondary_color' => 'appearance',
            'company_name' => 'general',
            'company_logo' => 'general',
            'company_email' => 'general',
            'company_phone' => 'general',
            'company_address' => 'general',
            'currency' => 'system',
            'timezone' => 'system',
            'date_format' => 'system',
            'time_format' => 'system',
        ];

        return $groupMap[$key] ?? 'general';
    }

    /**
     * Generate theme preset options
     */
    public static function getThemePresets(): array
    {
        return [
            'default' => [
                'name' => 'Default Blue',
                'primary_color' => '#3b82f6',
                'secondary_color' => '#64748b'
            ],
            'emerald' => [
                'name' => 'Emerald Green',
                'primary_color' => '#10b981',
                'secondary_color' => '#6b7280'
            ],
            'purple' => [
                'name' => 'Royal Purple',
                'primary_color' => '#8b5cf6',
                'secondary_color' => '#64748b'
            ],
            'rose' => [
                'name' => 'Rose Pink',
                'primary_color' => '#f43f5e',
                'secondary_color' => '#6b7280'
            ],
            'amber' => [
                'name' => 'Amber Orange',
                'primary_color' => '#f59e0b',
                'secondary_color' => '#64748b'
            ],
            'teal' => [
                'name' => 'Teal Blue',
                'primary_color' => '#14b8a6',
                'secondary_color' => '#6b7280'
            ]
        ];
    }

    /**
     * Apply theme preset
     */
    public static function applyPreset(string $presetName): bool
    {
        $presets = self::getThemePresets();
        
        if (!isset($presets[$presetName])) {
            return false;
        }
        
        $preset = $presets[$presetName];
        unset($preset['name']); // Remove name before updating
        
        self::updateTheme($preset);
        
        return true;
    }

    /**
     * Get logo URL
     */
    public static function getLogoUrl(): ?string
    {
        $logo = Setting::get('company_logo');
        
        if (!$logo) {
            return null;
        }
        
        return asset('storage/' . $logo);
    }

    /**
     * Check if dark mode is enabled
     */
    public static function isDarkMode(): bool
    {
        return Setting::get('dark_mode', false);
    }

    /**
     * Toggle dark mode
     */
    public static function toggleDarkMode(): bool
    {
        $currentMode = self::isDarkMode();
        $newMode = !$currentMode;
        
        Setting::set('dark_mode', $newMode, 'boolean', 'appearance');
        self::clearCache();
        
        return $newMode;
    }
}