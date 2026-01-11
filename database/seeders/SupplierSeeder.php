<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Lao IT Solutions',
                'contact_person' => 'Mr. Somchai Phimmavong',
                'phone' => '020 5555 1111',
                'email' => 'info@laoitsolutions.la',
                'address' => 'Thadeua Road, Vientiane Capital',
                'tax_id' => 'TAX-001-2024',
                'website' => 'https://www.laoitsolutions.la',
            ],
            [
                'name' => 'Vientiane Office Supplies',
                'contact_person' => 'Mrs. Bounmy Sisouvanh',
                'phone' => '021 222 333',
                'email' => 'sales@vteoffice.la',
                'address' => 'Lane Xang Avenue, Vientiane Capital',
                'tax_id' => 'TAX-002-2024',
                'website' => null,
            ],
            [
                'name' => 'Lao Computer Center',
                'contact_person' => 'Mr. Vilay Sengdara',
                'phone' => '020 9999 8888',
                'email' => 'contact@laocomputer.la',
                'address' => 'Dongdok, Vientiane Capital',
                'tax_id' => 'TAX-003-2024',
                'website' => 'https://www.laocomputer.la',
            ],
        ];

        foreach ($suppliers as $supplier) {
            DB::table('suppliers')->insert([
                'name' => $supplier['name'],
                'contact_person' => $supplier['contact_person'],
                'phone' => $supplier['phone'],
                'email' => $supplier['email'],
                'address' => $supplier['address'],
                'tax_id' => $supplier['tax_id'],
                'website' => $supplier['website'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
