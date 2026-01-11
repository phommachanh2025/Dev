<?php

if (!function_exists('t')) {
    /**
     * Custom translation helper function using Laravel's standard localization
     *
     * @param string $key Translation key
     * @param array $replace Replacement values for placeholders
     * @param string|null $locale Locale to use (defaults to current locale)
     * @return string Translated string
     */
    function t($key, $replace = [], $locale = null)
    {
        // Use Laravel's standard translation system with 'app' namespace
        return __('app.' . $key, $replace, $locale);
    }
}

if (!function_exists('formatDate')) {
    /**
     * Format date based on current locale
     */
    function formatDate($date, $format = 'short')
    {
        if (!$date) return '';

        $locale = app()->getLocale();

        if ($locale === 'lo') {
            // Lao month names
            $months = [
                1 => 'ມັງກອນ', 2 => 'ກຸມພາ', 3 => 'ມີນາ', 4 => 'ເມສາ',
                5 => 'ພຶດສະພາ', 6 => 'ມິຖຸນາ', 7 => 'ກໍລະກົດ', 8 => 'ສິງຫາ',
                9 => 'ກັນຍາ', 10 => 'ຕຸລາ', 11 => 'ພະຈິກ', 12 => 'ທັນວາ'
            ];

            if ($format === 'short') {
                return $date->format('d') . ' ' . $months[$date->format('n')] . ' ' . $date->format('Y');
            }
        }

        // Default English format
        return $date->format('M d, Y');
    }
}

if (!function_exists('monthNames')) {
    /**
     * Get month names in current locale
     *
     * @return array Array of month names indexed by month number (1-12)
     */
    function monthNames()
    {
        $locale = app()->getLocale();

        if ($locale === 'lo') {
            // Lao month names
            return [
                1 => 'ມັງກອນ',
                2 => 'ກຸມພາ',
                3 => 'ມີນາ',
                4 => 'ເມສາ',
                5 => 'ພຶດສະພາ',
                6 => 'ມິຖຸນາ',
                7 => 'ກໍລະກົດ',
                8 => 'ສິງຫາ',
                9 => 'ກັນຍາ',
                10 => 'ຕຸລາ',
                11 => 'ພະຈິກ',
                12 => 'ທັນວາ'
            ];
        }

        // Default English month names
        return [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        ];
    }
}
