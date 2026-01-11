<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // IT Equipment
            ['name' => 'ຄອມພິວເຕີ', 'name_en' => 'Computers', 'code' => 'IT-COMP', 'description' => 'Desktop computers and workstations', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-pc-display'],
            ['name' => 'ແລັບທັອບ', 'name_en' => 'Laptops', 'code' => 'IT-LAP', 'description' => 'Laptop computers', 'depreciation_rate' => 25.00, 'useful_life_years' => 4, 'icon' => 'bi-laptop'],
            ['name' => 'ປີ້ນເຕີ', 'name_en' => 'Printers', 'code' => 'IT-PRT', 'description' => 'Printers and scanners', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-printer'],
            ['name' => 'ເຄື່ອງແມ່ຂ່າຍ', 'name_en' => 'Network Equipment', 'code' => 'IT-NET', 'description' => 'Routers, switches, and network devices', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-router'],
            ['name' => 'ໂທລະສັບມືຖື', 'name_en' => 'Mobile Phones', 'code' => 'IT-MOB', 'description' => 'Company mobile phones', 'depreciation_rate' => 33.33, 'useful_life_years' => 3, 'icon' => 'bi-phone'],

            // Office Equipment
            ['name' => 'ເຟີນີເຈີ', 'name_en' => 'Furniture', 'code' => 'OFF-FURN', 'description' => 'Desks, chairs, and cabinets', 'depreciation_rate' => 10.00, 'useful_life_years' => 10, 'icon' => 'bi-archive'],
            ['name' => 'ເຄື່ອງປັບອາກາດ', 'name_en' => 'Air Conditioners', 'code' => 'OFF-AC', 'description' => 'Air conditioning units', 'depreciation_rate' => 12.50, 'useful_life_years' => 8, 'icon' => 'bi-snow2'],
            ['name' => 'ອຸປະກອນສຳນັກງານ', 'name_en' => 'Office Equipment', 'code' => 'OFF-EQUIP', 'description' => 'General office equipment', 'depreciation_rate' => 15.00, 'useful_life_years' => 7, 'icon' => 'bi-briefcase'],

            // Vehicles
            ['name' => 'ລົດຍົນ', 'name_en' => 'Vehicles', 'code' => 'VEH-CAR', 'description' => 'Company vehicles', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-car-front'],
            ['name' => 'ລົດຈັກ', 'name_en' => 'Motorcycles', 'code' => 'VEH-BIKE', 'description' => 'Company motorcycles', 'depreciation_rate' => 25.00, 'useful_life_years' => 4, 'icon' => 'bi-scooter'],

            // Electronics
            ['name' => 'ໂປເຈັກເຕີ', 'name_en' => 'Projectors', 'code' => 'ELEC-PROJ', 'description' => 'Meeting room projectors', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-projector'],
            ['name' => 'ກ້ອງຖ່າຍຮູບ', 'name_en' => 'Cameras', 'code' => 'ELEC-CAM', 'description' => 'Cameras and recording equipment', 'depreciation_rate' => 20.00, 'useful_life_years' => 5, 'icon' => 'bi-camera'],
        ];

        foreach ($categories as $category) {
            DB::table('asset_categories')->insert([
                'name' => $category['name'],
                'code' => $category['code'],
                'description' => $category['description'],
                'depreciation_rate' => $category['depreciation_rate'],
                'useful_life_years' => $category['useful_life_years'],
                'icon' => $category['icon'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
