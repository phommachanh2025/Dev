<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Department;

class AssetLocationSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::first();

        $locations = [
            [
                'name' => 'IT Department',
                'building' => 'Main Building',
                'floor' => '3rd Floor',
                'room' => 'Room 301',
                'department_id' => $department?->id,
            ],
            [
                'name' => 'HR Office',
                'building' => 'Main Building',
                'floor' => '2nd Floor',
                'room' => 'Room 201',
                'department_id' => $department?->id,
            ],
            [
                'name' => 'Meeting Room A',
                'building' => 'Main Building',
                'floor' => '1st Floor',
                'room' => 'Meeting Room A',
                'department_id' => null,
            ],
            [
                'name' => 'Warehouse',
                'building' => 'Storage Building',
                'floor' => 'Ground Floor',
                'room' => null,
                'department_id' => null,
            ],
        ];

        foreach ($locations as $location) {
            DB::table('asset_locations')->insert([
                'name' => $location['name'],
                'building' => $location['building'],
                'floor' => $location['floor'],
                'room' => $location['room'],
                'department_id' => $location['department_id'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
