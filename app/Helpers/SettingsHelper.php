<?php

if (!function_exists('setting')) {
    /**
     * Get a setting value
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (!function_exists('company_logo')) {
    /**
     * Get company logo URL
     * 
     * @return string|null
     */
    function company_logo()
    {
        $logo = setting('company_logo');
        if ($logo) {
            return asset('storage/' . $logo);
        }
        return null;
    }
}

if (!function_exists('company_name')) {
    /**
     * Get company name
     * 
     * @return string
     */
    function company_name()
    {
        return setting('company_name', 'HRM Laos Management');
    }
}