<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'company_name',
                'value' => 'CRM Laos AutoSales',
                'type' => 'string',
                'setting_group' => 'general',
                'description' => 'Company name displayed throughout the system'
            ],
            [
                'key' => 'company_email',
                'value' => 'info@laosautosales.com',
                'type' => 'string',
                'setting_group' => 'general',
                'description' => 'Main company email address'
            ],
            [
                'key' => 'company_phone',
                'value' => '+856 20 1234 5678',
                'type' => 'string',
                'setting_group' => 'general',
                'description' => 'Company phone number'
            ],
            [
                'key' => 'company_address',
                'value' => 'Vientiane, Laos',
                'type' => 'string',
                'setting_group' => 'general',
                'description' => 'Company address'
            ],

            // Appearance Settings
            [
                'key' => 'primary_color',
                'value' => '#3b82f6',
                'type' => 'string',
                'setting_group' => 'appearance',
                'description' => 'Primary color used throughout the system'
            ],
            [
                'key' => 'secondary_color',
                'value' => '#64748b',
                'type' => 'string',
                'setting_group' => 'appearance',
                'description' => 'Secondary color used throughout the system'
            ],

            // System Settings
            [
                'key' => 'currency',
                'value' => 'LAK',
                'type' => 'string',
                'setting_group' => 'system',
                'description' => 'Default currency for the system'
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Vientiane',
                'type' => 'string',
                'setting_group' => 'system',
                'description' => 'System timezone'
            ],
            [
                'key' => 'date_format',
                'value' => 'Y-m-d',
                'type' => 'string',
                'setting_group' => 'system',
                'description' => 'Date format used throughout the system'
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'string',
                'setting_group' => 'system',
                'description' => 'Time format used throughout the system'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
