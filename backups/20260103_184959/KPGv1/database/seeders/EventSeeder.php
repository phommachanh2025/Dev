<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'ກອງປະຊຸມຜູ້ບໍລິຫານລາຍເດືອນ',
                'description' => 'ກອງປະຊຸມທົບທວນຜົນການດຳເນີນງານປະຈຳເດືອນແລະວາງແຜນເດືອນຕໍ່ໄປ',
                'type' => 'meeting',
                'event_date' => Carbon::now()->addDays(3),
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'location' => 'ຫ້ອງປະຊຸມຊັ້ນ 2',
                'status' => 'scheduled',
                'priority' => 'high',
                'attendees' => json_encode(['ຜູ້ອຳນວຍການ', 'ຫົວໜ້າພະແນກ HR', 'ຫົວໜ້າພະແນກບັນຊີ', 'ຫົວໜ້າພະແນກປະຕິບັດການ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'monthly'
            ],
            [
                'title' => 'ການຝຶກອົບຮົມລະບົບ Biometric ໃໝ່',
                'description' => 'ການຝຶກອົບຮົມພະນັກງານເພື່ອໃຊ້ລະບົບເຄື່ອງສະແກນລາຍນີ້ວມືໃໝ່',
                'type' => 'training',
                'event_date' => Carbon::now()->addDays(5),
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'location' => 'ຫ້ອງຝຶກອົບຮົມ',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ພະນັກງານທັງໝົດ', 'ທີມງານ IT']),
                'created_by' => 1,
                'is_recurring' => false,
                'recurring_pattern' => null
            ],
            [
                'title' => 'ວັນຫຍຸດຊາດ - ວັນປະກາດເອກະລາດ',
                'description' => 'ວັນຫຍຸດທາງການຂອງຊາດ ພະນັກງານທຸກຄົນມີສິດຫຍຸດການເຮັດວຽກ',
                'type' => 'holiday',
                'event_date' => Carbon::now()->addDays(12),
                'start_time' => null,
                'end_time' => null,
                'location' => 'ທົ່ວປະເທດ',
                'status' => 'scheduled',
                'priority' => 'high',
                'attendees' => json_encode(['ພະນັກງານທັງໝົດ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'yearly'
            ],
            [
                'title' => 'ບຳລຸງຮັກສາເຄື່ອງແອເຄື່ອງຫ້ອງຢູ່ຊັ້ນ 3',
                'description' => 'ກຳນົດການບຳລຸງຮັກສາເຄື່ອງແອຢູ່ຫ້ອງການຊັ້ນ 3 ເປັນເວລາ 2 ຊົ່ວໂມງ',
                'type' => 'maintenance',
                'event_date' => Carbon::now()->addDays(7),
                'start_time' => '12:00:00',
                'end_time' => '14:00:00',
                'location' => 'ຊັ້ນ 3',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ທີມບຳລຸງຮັກສາ', 'ພະນັກງານຊັ້ນ 3']),
                'created_by' => 1,
                'is_recurring' => false,
                'recurring_pattern' => null
            ],
            [
                'title' => 'ປະກາດນະໂຍບາຍການເຮັດວຽກແບບໄຮບຣິດ',
                'description' => 'ການປະກາດນະໂຍບາຍໃໝ່ເພື່ອອະນຸຍາດໃຫ້ພະນັກງານເຮັດວຽກທີ່ບ້ານບາງມື້',
                'type' => 'announcement',
                'event_date' => Carbon::now()->addDays(4),
                'start_time' => '10:00:00',
                'end_time' => '10:30:00',
                'location' => 'ຫ້ອງປະຊຸມໃຫຍ່',
                'status' => 'scheduled',
                'priority' => 'high',
                'attendees' => json_encode(['ພະນັກງານທັງໝົດ']),
                'created_by' => 1,
                'is_recurring' => false,
                'recurring_pattern' => null
            ],
            [
                'title' => 'ສົ່ງລາຍງານປະຈຳໄຕມາດ Q1',
                'description' => 'ກຳນົດເວລາສົ່ງລາຍງານຜົນການດຳເນີນງານໄຕມາດທີ 1',
                'type' => 'deadline',
                'event_date' => Carbon::now()->addDays(15),
                'start_time' => '17:00:00',
                'end_time' => null,
                'location' => 'ພະແນກບັນຊີ',
                'status' => 'scheduled',
                'priority' => 'urgent',
                'attendees' => json_encode(['ຫົວໜ້າພະແນກ', 'ທີມບັນຊີ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'quarterly'
            ],
            [
                'title' => 'ກອງປະຊຸມສະເພາະ - ວາງແຜນງົບປະມານ 2025',
                'description' => 'ປະຊຸມວາງແຜນແລະຈັດສັນງົບປະມານສຳລັບປີ 2025',
                'type' => 'meeting',
                'event_date' => Carbon::now()->addDays(8),
                'start_time' => '08:30:00',
                'end_time' => '12:00:00',
                'location' => 'ຫ້ອງປະຊຸມຊັ້ນ 1',
                'status' => 'scheduled',
                'priority' => 'high',
                'attendees' => json_encode(['ຜູ້ອຳນວຍການ', 'ຫົວໜ້າພະແນກການເງິນ', 'ຫົວໜ້າພະແນກ HR']),
                'created_by' => 1,
                'is_recurring' => false,
                'recurring_pattern' => null
            ],
            [
                'title' => 'ການຝຶກອົບຮົມດ້ານຄວາມປອດໄພໃນການເຮັດວຽກ',
                'description' => 'ການຝຶກອົບຮົມປະຈຳປີດ້ານຄວາມປອດໄພແລະການເຕືອນໄພ',
                'type' => 'training',
                'event_date' => Carbon::now()->addDays(20),
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => 'ລານ ໜ້າຕຶກ',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ພະນັກງານທັງໝົດ', 'ທີມຄວາມປອດໄພ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'yearly'
            ],
            [
                'title' => 'ວັນລາຍຊື່ພະນັກງານດີເດັ່ນປະຈຳເດືອນ',
                'description' => 'ພິທີມອບລາງວັນແລະຍ້ອງຍໍພະນັກງານດີເດັ່ນປະຈຳເດືອນ',
                'type' => 'announcement',
                'event_date' => Carbon::now()->addDays(25),
                'start_time' => '16:00:00',
                'end_time' => '17:00:00',
                'location' => 'ຫ້ອງປະຊຸມໃຫຍ່',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ພະນັກງານທັງໝົດ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'monthly'
            ],
            [
                'title' => 'ກວດຄືນເຄືອຂ່າຍຄອມພິວເຕີ້ແລະເຊີເວີ້',
                'description' => 'ການກວດຄືນລະບົບເຄືອຂ່າຍແລະເຊີເວີ້ຂອງບໍລິສັດ',
                'type' => 'maintenance',
                'event_date' => Carbon::now()->addDays(18),
                'start_time' => '19:00:00',
                'end_time' => '22:00:00',
                'location' => 'ຫ້ອງເຊີເວີ້',
                'status' => 'scheduled',
                'priority' => 'high',
                'attendees' => json_encode(['ທີມ IT', 'ຜູ້ຊ່ວຍດ້ານເຕັກນິກ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'monthly'
            ],
            [
                'title' => 'ສົ່ງແບບຟອມການປະເມີນຜົນການເຮັດວຽກ',
                'description' => 'ກຳນົດເວລາສົ່ງແບບຟອມການປະເມີນຜົນການເຮັດວຽກຂອງພະນັກງານ',
                'type' => 'deadline',
                'event_date' => Carbon::now()->addDays(30),
                'start_time' => '17:00:00',
                'end_time' => null,
                'location' => 'ພະແນກ HR',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ຫົວໜ້າພະແນກ', 'ພະນັກງານທັງໝົດ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'semi_annually'
            ],
            [
                'title' => 'ກອງປະຊຸມຄະນະກຳມະການຄວາມປອດໄພ',
                'description' => 'ກອງປະຊຸມປະຈຳເດືອນຂອງຄະນະກຳມະການຄວາມປອດໄພໃນການເຮັດວຽກ',
                'type' => 'meeting',
                'event_date' => Carbon::now()->addDays(10),
                'start_time' => '14:00:00',
                'end_time' => '15:30:00',
                'location' => 'ຫ້ອງປະຊຸມນ້ອຍ',
                'status' => 'scheduled',
                'priority' => 'medium',
                'attendees' => json_encode(['ຄະນະກຳມະການຄວາມປອດໄພ', 'ຫົວໜ້າພະແນກ']),
                'created_by' => 1,
                'is_recurring' => true,
                'recurring_pattern' => 'monthly'
            ]
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }
    }
}
