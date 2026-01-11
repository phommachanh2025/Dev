<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    /**
     * Get all settings grouped by category
     */
    public function index(): JsonResponse
    {
        $settings = Setting::getGrouped();
        
        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Get settings by group
     */
    public function getByGroup(string $group): JsonResponse
    {
        $settings = Setting::where('setting_group', $group)->get();
        
        return response()->json([
            'success' => true,
            'group' => $group,
            'data' => $settings->pluck('value', 'key')
        ]);
    }

    /**
     * Update multiple settings
     */
    public function updateBulk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'required',
            'settings.*.group' => 'required|string',
            'settings.*.type' => 'sometimes|string|in:string,integer,boolean,json,file'
        ]);

        foreach ($validated['settings'] as $settingData) {
            Setting::set(
                $settingData['key'],
                $settingData['value'],
                $settingData['type'] ?? 'string',
                $settingData['group']
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully'
        ]);
    }

    /**
     * Update a single setting
     */
    public function updateSingle(Request $request, string $key): JsonResponse
    {
        $validated = $request->validate([
            'value' => 'required',
            'group' => 'required|string',
            'type' => 'sometimes|string|in:string,integer,boolean,json,file'
        ]);

        Setting::set(
            $key,
            $validated['value'],
            $validated['type'] ?? 'string',
            $validated['group']
        );

        return response()->json([
            'success' => true,
            'message' => 'Setting updated successfully'
        ]);
    }

    /**
     * Get system theme settings
     */
    public function getTheme(): JsonResponse
    {
        $theme = [
            'primary_color' => Setting::get('primary_color', '#3b82f6'),
            'secondary_color' => Setting::get('secondary_color', '#64748b'),
            'company_logo' => Setting::get('company_logo'),
            'company_name' => Setting::get('company_name', 'HRM System'),
        ];

        return response()->json([
            'success' => true,
            'data' => $theme
        ]);
    }

    /**
     * Update theme settings
     */
    public function updateTheme(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'primary_color' => 'sometimes|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'sometimes|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'company_name' => 'sometimes|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            $group = in_array($key, ['primary_color', 'secondary_color']) ? 'appearance' : 'general';
            Setting::set($key, $value, 'string', $group);
        }

        return response()->json([
            'success' => true,
            'message' => 'Theme updated successfully',
            'data' => $validated
        ]);
    }
}