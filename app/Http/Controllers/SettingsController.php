<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $settings = Setting::getGrouped();
        
        return view('settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'company_favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'date_format' => 'required|string|max:20',
            'time_format' => 'required|string|max:20',
        ]);

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            $logoPath = $request->file('company_logo')->store('logos', 'public');
            
            // Delete old logo if exists
            $oldLogo = Setting::get('company_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            
            Setting::set('company_logo', $logoPath, 'file', 'general');
        }

        // Handle favicon upload
        if ($request->hasFile('company_favicon')) {
            $faviconPath = $request->file('company_favicon')->store('favicons', 'public');

            // Delete old favicon if exists
            $oldFavicon = Setting::get('company_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }

            Setting::set('company_favicon', $faviconPath, 'file', 'general');
        }

        // Update general settings
        Setting::set('company_name', $request->company_name, 'string', 'general');
        Setting::set('company_email', $request->company_email, 'string', 'general');
        Setting::set('company_phone', $request->company_phone, 'string', 'general');
        Setting::set('company_address', $request->company_address, 'string', 'general');

        // Update appearance settings
        Setting::set('primary_color', $request->primary_color, 'string', 'appearance');
        Setting::set('secondary_color', $request->secondary_color, 'string', 'appearance');

        // Update system settings
        Setting::set('currency', $request->currency, 'string', 'system');
        Setting::set('timezone', $request->timezone, 'string', 'system');
        Setting::set('date_format', $request->date_format, 'string', 'system');
        Setting::set('time_format', $request->time_format, 'string', 'system');

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Get default settings
     */
    private function getDefaultSettings()
    {
        return [
            'general' => [
                'company_name' => 'CRM Laos AutoSales',
                'company_email' => 'info@laosautosales.com',
                'company_phone' => '+856 20 1234 5678',
                'company_address' => 'Vientiane, Laos',
                'company_logo' => null,
                'company_favicon' => null,
            ],
            'appearance' => [
                'primary_color' => '#3b82f6',
                'secondary_color' => '#64748b',
            ],
            'system' => [
                'currency' => 'LAK',
                'timezone' => 'Asia/Vientiane',
                'date_format' => 'Y-m-d',
                'time_format' => 'H:i',
            ]
        ];
    }

    /**
     * Initialize default settings
     */
    public function initializeDefaults()
    {
        $defaults = $this->getDefaultSettings();
        
        foreach ($defaults as $group => $settings) {
            foreach ($settings as $key => $value) {
                if (!Setting::where('key', $key)->exists()) {
                    Setting::set($key, $value, 'string', $group);
                }
            }
        }
        
        return redirect()->route('settings.index')
            ->with('success', 'Default settings initialized successfully.');
    }
}
