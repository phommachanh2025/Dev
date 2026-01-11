<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banks = [
            // Commercial Banks in Laos
            ['name' => 'ທະນາຄານການຄ້າຕ່າງປະເທດລາວ', 'name_en' => 'Banque Pour Le Commerce Exterieur Lao (BCEL)', 'code' => 'BCEL', 'is_active' => true],
            ['name' => 'ທະນາຄານຮ່ວມທຸລະກິດລາວ-ຫວຽດ', 'name_en' => 'Lao-Viet Joint Venture Bank (LVB)', 'code' => 'LVB', 'is_active' => true],
            ['name' => 'ທະນາຄານຈົນທະນາການລາວ', 'name_en' => 'Lao Development Bank (LDB)', 'code' => 'LDB', 'is_active' => true],
            ['name' => 'ທະນາຄານຮ່ວມພັດທະນາລາວ-ຈີນ', 'name_en' => 'Joint Development Bank (JDB)', 'code' => 'JDB', 'is_active' => true],
            ['name' => 'ທະນາຄານກະສິກອນລາວ', 'name_en' => 'Agricultural Promotion Bank (APB)', 'code' => 'APB', 'is_active' => true],
            ['name' => 'ທະນາຄານທະນາລາວ', 'name_en' => 'Lao Star Bank (LSB)', 'code' => 'LSB', 'is_active' => true],
            ['name' => 'ທະນາຄານ ST', 'name_en' => 'ST Bank', 'code' => 'STB', 'is_active' => true],
            ['name' => 'ທະນາຄານ SACOM', 'name_en' => 'Sacombank Lao', 'code' => 'SACOM', 'is_active' => true],
            ['name' => 'ທະນາຄານ INDOCHINA', 'name_en' => 'Indochina Bank', 'code' => 'ICB', 'is_active' => true],
            ['name' => 'ທະນາຄານ Maruhan Japan', 'name_en' => 'Maruhan Japan Bank', 'code' => 'MJB', 'is_active' => true],
            ['name' => 'ທະນາຄານ BIC', 'name_en' => 'Banque Franco-Lao (BFL)', 'code' => 'BFL', 'is_active' => true],
            ['name' => 'ທະນາຄານອຸດສາຫະກຳແລະການຄ້າ ຈຳກັດ', 'name_en' => 'Industrial and Commercial Bank (ICB)', 'code' => 'ICBC', 'is_active' => true],
            ['name' => 'ທະນາຄານ PHONGSAVANH', 'name_en' => 'Phongsavanh Bank', 'code' => 'PSB', 'is_active' => true],
            ['name' => 'ທະນາຄານ ANZ', 'name_en' => 'ANZ Bank Lao', 'code' => 'ANZ', 'is_active' => true],
            ['name' => 'ທະນາຄານກຸງໄທ', 'name_en' => 'Krungthai Bank', 'code' => 'KTB', 'is_active' => true],
            ['name' => 'ທະນາຄານກຸງສີອະຢຸທະຍາ', 'name_en' => 'Krungsri Bank (Bank of Ayudhya)', 'code' => 'BAY', 'is_active' => true],
            ['name' => 'ທະນາຄານກຸງເທບ', 'name_en' => 'Bangkok Bank', 'code' => 'BBL', 'is_active' => true],
            ['name' => 'ທະນາຄານກະສິກອນໄທ', 'name_en' => 'Kasikornbank', 'code' => 'KBANK', 'is_active' => true],
            ['name' => 'ທະນາຄານໄທພານິດ', 'name_en' => 'Siam Commercial Bank (SCB)', 'code' => 'SCB', 'is_active' => true],
            ['name' => 'ທະນາຄານ Public Bank', 'name_en' => 'Public Bank Berhad', 'code' => 'PBB', 'is_active' => true],
            ['name' => 'ທະນາຄານ CIMB', 'name_en' => 'CIMB Bank', 'code' => 'CIMB', 'is_active' => true],
            ['name' => 'ທະນາຄານ VietinBank', 'name_en' => 'Vietnam Joint Stock Commercial Bank for Industry and Trade', 'code' => 'CTG', 'is_active' => true],
            ['name' => 'ທະນາຄານ BIDV', 'name_en' => 'Bank for Investment and Development of Vietnam', 'code' => 'BIDV', 'is_active' => true],
            ['name' => 'ທະນາຄານ Vietcombank', 'name_en' => 'Joint Stock Commercial Bank for Foreign Trade of Vietnam', 'code' => 'VCB', 'is_active' => true],
            ['name' => 'ທະນາຄານ ShinhanBank', 'name_en' => 'Shinhan Bank Lao', 'code' => 'SHB', 'is_active' => true],
            ['name' => 'ທະນາຄານ Woori Bank', 'name_en' => 'Woori Bank Lao', 'code' => 'WRB', 'is_active' => true],
            ['name' => 'ທະນາຄານ ICBC', 'name_en' => 'Industrial and Commercial Bank of China', 'code' => 'ICBC_CN', 'is_active' => true],
            ['name' => 'ທະນາຄານ China Construction Bank', 'name_en' => 'China Construction Bank', 'code' => 'CCB', 'is_active' => true],
            ['name' => 'ທະນາຄານ ACLEDA Bank', 'name_en' => 'ACLEDA Bank Lao', 'code' => 'ACLEDA', 'is_active' => true],
            ['name' => 'ອື່ນໆ', 'name_en' => 'Other', 'code' => 'OTHER', 'is_active' => true],
        ];

        foreach ($banks as $bank) {
            DB::table('banks')->insert([
                'name' => $bank['name'],
                'name_en' => $bank['name_en'],
                'code' => $bank['code'],
                'is_active' => $bank['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
