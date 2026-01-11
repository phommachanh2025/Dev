<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Province;
use App\Models\District;
use Illuminate\Database\Seeder;

class LaosLocationSeeder extends Seeder
{
    public function run(): void
    {
        // Create Laos country
        $laos = Country::create([
            'name' => 'ລາວ',
            'name_en' => 'Laos',
            'code' => 'LAO',
            'is_active' => true,
        ]);

        // Provinces and their districts
        $locations = [
            'ນະຄອນຫຼວງວຽງຈັນ' => [
                'name_en' => 'Vientiane Capital',
                'districts' => [
                    'ໄຊເສດຖາ' => 'Xaysetha',
                    'ສີໂຄດຕະບອງ' => 'Sikhottabong',
                    'ຈັນທະບູລີ' => 'Chanthabouly',
                    'ສີສັດຕະນາກ' => 'Sisattanak',
                    'ໄຊທານີ' => 'Xaythany',
                    'ຫາດຊາຍຟອງ' => 'Hadxayfong',
                    'ສັງທອງ' => 'Sangthong',
                    'ປາກງື່ມ' => 'Parkngum',
                    'ນາຊາຍທອງ' => 'Nasaythong',
                ],
            ],
            'ຜົ້ງສາລີ' => [
                'name_en' => 'Phongsaly',
                'districts' => [
                    'ເມືອງຜົ້ງສາລີ' => 'Phongsaly',
                    'ເມືອງກວາ' => 'Khoua',
                    'ເມືອງສຳພັນ' => 'Samphan',
                    'ເມືອງບຸນເໜືອ' => 'Boon Neua',
                    'ເມືອງນະຫມໍ້' => 'Nhot Ou',
                    'ເມືອງບຸນໃຕ້' => 'Boon Tai',
                    'ເມືອງໄມ' => 'May',
                ],
            ],
            'ຫຼວງນໍ້າທາ' => [
                'name_en' => 'Luang Namtha',
                'districts' => [
                    'ເມືອງຫຼວງນໍ້າທາ' => 'Luang Namtha',
                    'ເມືອງສິງ' => 'Sing',
                    'ເມືອງລອງ' => 'Long',
                    'ເມືອງວຽງພູຄາ' => 'Vieng Phoukha',
                    'ເມືອງນາແລ' => 'Nalae',
                ],
            ],
            'ອຸດົມໄຊ' => [
                'name_en' => 'Oudomxay',
                'districts' => [
                    'ເມືອງໄຊ' => 'Xay',
                    'ເມືອງລາ' => 'La',
                    'ເມືອງບຸນໃໝ່' => 'Beng',
                    'ເມືອງຫຼາ' => 'Hoon',
                    'ເມືອງງາ' => 'Nga',
                    'ເມືອງປາກແບງ' => 'Pakbeng',
                    'ເມືອງນາມໍ້' => 'Namo',
                ],
            ],
            'ບໍ່ແກ້ວ' => [
                'name_en' => 'Bokeo',
                'districts' => [
                    'ເມືອງຫົວຊາຍ' => 'Houayxay',
                    'ເມືອງທອນພະເພີມ' => 'Tonpheung',
                    'ເມືອງເມີງ' => 'Meung',
                    'ເມືອງພະອຸດົມ' => 'Pha Oudom',
                    'ເມືອງປາກທາ' => 'Paktha',
                ],
            ],
            'ຫຼວງພະບາງ' => [
                'name_en' => 'Luang Prabang',
                'districts' => [
                    'ເມືອງຫຼວງພະບາງ' => 'Luang Prabang',
                    'ເມືອງຊຽງເງິນ' => 'Xieng Ngeun',
                    'ເມືອງນານ' => 'Nan',
                    'ເມືອງປາກອູ' => 'Pak Ou',
                    'ເມືອງນໍ້າບາກ' => 'Nambak',
                    'ເມືອງງອຍ' => 'Ngoi',
                    'ເມືອງປາກແຊງ' => 'Pak Seng',
                    'ເມືອງພູຄູນ' => 'Phonxay',
                    'ເມືອງຈອມເພັດ' => 'Chomphet',
                    'ເມືອງວຽງຄໍາ' => 'Viengkham',
                    'ເມືອງພົງສະຫວັນ' => 'Phonthong',
                    'ເມືອງພູຄຸນ' => 'Phoukhoune',
                ],
            ],
            'ຫົວພັນ' => [
                'name_en' => 'Houaphanh',
                'districts' => [
                    'ເມືອງຊຳເໜືອ' => 'Xam Neua',
                    'ເມືອງຊຳໃຕ້' => 'Xamtay',
                    'ເມືອງວຽງໄຊ' => 'Viengxay',
                    'ເມືອງວຽງທອງ' => 'Viengthong',
                    'ເມືອງຫົວເມືອງ' => 'Huameuang',
                    'ເມືອງສົບເບົາ' => 'Sopbao',
                    'ເມືອງແກ່ນທ້າວ' => 'Et',
                    'ເມືອງຊຽງຄໍ້' => 'Xiangkho',
                    'ເມືອງຫາດຊຳ' => 'Houn',
                    'ເມືອງຄູນ' => 'Kuan',
                ],
            ],
            'ໄຊຍະບູລີ' => [
                'name_en' => 'Xayaboury',
                'districts' => [
                    'ເມືອງໄຊຍະບູລີ' => 'Xayaboury',
                    'ເມືອງຄອບ' => 'Khop',
                    'ເມືອງຫົງສາ' => 'Hongsa',
                    'ເມືອງເງິນ' => 'Ngeun',
                    'ເມືອງຊຽງຮ່ອນ' => 'Xienghone',
                    'ເມືອງພຽງ' => 'Phiang',
                    'ເມືອງປາກລາຍ' => 'Parklai',
                    'ເມືອງແກ່ນທ້າວ' => 'Kenthao',
                    'ເມືອງບໍ່ແຕນ' => 'Botene',
                    'ເມືອງທົ່ງມີໄຊ' => 'Thongmyxay',
                    'ເມືອງແຊຍະບູລີ' => 'Xaysathan',
                ],
            ],
            'ຊຽງຂວາງ' => [
                'name_en' => 'Xieng Khouang',
                'districts' => [
                    'ເມືອງໄຜສານ' => 'Phaxay',
                    'ເມືອງຄຳ' => 'Kham',
                    'ເມືອງນອງແຮດ' => 'Nonghet',
                    'ເມືອງກູດ' => 'Khoune',
                    'ເມືອງມໍ້ກ' => 'Mok',
                    'ເມືອງຊອນ' => 'Pek',
                    'ເມືອງພູກູດ' => 'Phookood',
                    'ເມືອງທ່າແທ່ງ' => 'Thathom',
                ],
            ],
            'ວຽງຈັນ' => [
                'name_en' => 'Vientiane Province',
                'districts' => [
                    'ເມືອງໂພນທອງ' => 'Phonhong',
                    'ເມືອງທຸລະຄົມ' => 'Thoulakhom',
                    'ເມືອງແກ້ວອຸດົມ' => 'Keo-Oudom',
                    'ເມືອງຄາສີ' => 'Kasy',
                    'ເມືອງວັງວຽງ' => 'Vangvieng',
                    'ເມືອງເຟືອງ' => 'Feuang',
                    'ເມືອງໝື່ນ' => 'Xanakharm',
                    'ເມືອງມາດ' => 'Mad',
                    'ເມືອງວຽງຄໍາ' => 'Viengkham',
                    'ເມືອງເໜືອ' => 'Hinheup',
                    'ເມືອງໃຕ້' => 'Hom',
                ],
            ],
            'ບໍລິຄຳໄຊ' => [
                'name_en' => 'Bolikhamxay',
                'districts' => [
                    'ເມືອງປາກກະດິງ' => 'Pakxan',
                    'ເມືອງທ່າພະບາດ' => 'Thaphabath',
                    'ເມືອງປາກຊັນ' => 'Pakkading',
                    'ເມືອງບໍລິຄັນ' => 'Borikhan',
                    'ເມືອງກ່າສີ' => 'Khamkeut',
                    'ເມືອງວຽງທອງ' => 'Viengthong',
                    'ເມືອງໄຊຊົມບູນ' => 'Xaychamphone',
                ],
            ],
            'ຄຳມ່ວນ' => [
                'name_en' => 'Khammouane',
                'districts' => [
                    'ເມືອງທ່າແຂກ' => 'Thakhek',
                    'ເມືອງມະຫາໄຊ' => 'Mahaxay',
                    'ເມືອງນາກາຍ' => 'Nongbok',
                    'ເມືອງຫີນບູນ' => 'Hinboun',
                    'ເມືອງບົວລະພາ' => 'Boualapha',
                    'ເມືອງເຊບັ້ງໄຟ' => 'Xebangfay',
                    'ເມືອງນາກາຍ' => 'Gnommalath',
                    'ເມືອງຄຸນທອງ' => 'Xaybuathong',
                    'ເມືອງໄຊບົວທອງ' => 'Xaybouathong',
                ],
            ],
            'ສະຫວັນນະເຂດ' => [
                'name_en' => 'Savannakhet',
                'districts' => [
                    'ເມືອງກັນທະບູລີ' => 'Kaysone Phomvihane',
                    'ເມືອງອຸທຸມພອນ' => 'Outhoumphone',
                    'ເມືອງອາດສະພັງທອງ' => 'Atsaphangthong',
                    'ເມືອງພິນ' => 'Phin',
                    'ເມືອງເຊໂປນ' => 'Xepon',
                    'ເມືອງນອງ' => 'Nong',
                    'ເມືອງທ່າປາງທອງ' => 'Thapangthong',
                    'ເມືອງຊົນບູລີ' => 'Songkhone',
                    'ເມືອງຈຳພອນ' => 'Champhone',
                    'ເມືອງໄຊບູລີ' => 'Xaybouly',
                    'ເມືອງວິໄລບູລີ' => 'Vilabouly',
                    'ເມືອງເຊບັ້ງໄຟ' => 'Xebangfay',
                    'ເມືອງແກ່ນທ້າວ' => 'Kaisone',
                    'ເມືອງພະລານໄຊ' => 'Phalanxay',
                    'ເມືອງສອງແດນ' => 'Songdong',
                ],
            ],
            'ສາລະວັນ' => [
                'name_en' => 'Salavan',
                'districts' => [
                    'ເມືອງສາລະວັນ' => 'Salavan',
                    'ເມືອງລະຄອນເພັງ' => 'Lakhonepheng',
                    'ເມືອງຕາໂອ້ຍ' => 'Ta Oy',
                    'ເມືອງສະໜາມໄຊ' => 'Sanamxay',
                    'ເມືອງລະກອນເພັງ' => 'Laongam',
                    'ເມືອງສະມ້ວຍ' => 'Samouay',
                    'ເມືອງຕຸ່ມລານ' => 'Toumlan',
                    'ເມືອງວາປີ' => 'Vapi',
                ],
            ],
            'ເຊກອງ' => [
                'name_en' => 'Sekong',
                'districts' => [
                    'ເມືອງລະມາມ' => 'Lamam',
                    'ເມືອງກ່າລຳ' => 'Kalum',
                    'ເມືອງທ່າແຕງ' => 'Thateng',
                    'ເມືອງດັກຊຶງ' => 'Dakchung',
                ],
            ],
            'ຈຳປາສັກ' => [
                'name_en' => 'Champasak',
                'districts' => [
                    'ເມືອງປາກເຊ' => 'Pakse',
                    'ເມືອງສະໜາມໄຊ' => 'Sanamxay',
                    'ເມືອງບາຈຽງເຈີນ' => 'Bachiangchaleunsouk',
                    'ເມືອງປາກຊ່ອງ' => 'Pakxong',
                    'ເມືອງປະທຸມພອນ' => 'Pathoumphone',
                    'ເມືອງພູວົງ' => 'Phonthong',
                    'ເມືອງມູນລະພະລານ' => 'Mounlapamok',
                    'ເມືອງສຸຂຸມາ' => 'Soukhouma',
                    'ເມືອງຊະນາດສົມບູນ' => 'Sanasomboun',
                    'ເມືອງຄົງເຊດົນ' => 'Khong',
                ],
            ],
            'ອັດຕະປື' => [
                'name_en' => 'Attapeu',
                'districts' => [
                    'ເມືອງອັດຕະປື' => 'Attapeu',
                    'ເມືອງຊະນະສົມບູນ' => 'Sanxay',
                    'ເມືອງສາມັກຄີໄຊ' => 'Samakhixay',
                    'ເມືອງພູວົງ' => 'Phouvong',
                    'ເມືອງໄຊເສດຖາ' => 'Xaysetha',
                ],
            ],
            'ໄຊສົມບູນ' => [
                'name_en' => 'Xaisomboun',
                'districts' => [
                    'ເມືອງລອງແຊນ' => 'Longxan',
                    'ເມືອງທ່າທົມ' => 'Hom',
                    'ເມືອງລອງຊານ' => 'Longsan',
                    'ເມືອງອານຸວົງ' => 'Anouvong',
                ],
            ],
        ];

        foreach ($locations as $provinceName => $data) {
            $province = Province::create([
                'country_id' => $laos->id,
                'name' => $provinceName,
                'name_en' => $data['name_en'],
                'is_active' => true,
            ]);

            foreach ($data['districts'] as $districtName => $districtNameEn) {
                District::create([
                    'province_id' => $province->id,
                    'name' => $districtName,
                    'name_en' => $districtNameEn,
                    'is_active' => true,
                ]);
            }
        }
    }
}
