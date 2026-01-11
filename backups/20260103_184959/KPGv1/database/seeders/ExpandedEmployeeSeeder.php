<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;

class ExpandedEmployeeSeeder extends Seeder
{
    public function run()
    {
        $departments = Department::all();
        
        if ($departments->isEmpty()) {
            $this->command->warn('Please seed departments first.');
            return;
        }

        $hrDept = $departments->where('name', 'Human Resources')->first();
        $itDept = $departments->where('name', 'Information Technology')->first();
        $financeDept = $departments->where('name', 'Finance')->first();

        $newEmployees = [
            // IT Department
            [
                'first_name' => 'Kham',
                'last_name' => 'Phonepadith',
                'email' => 'kham.phone@company.com',
                'employee_code' => 'EMP004',
                'job_title' => 'Senior Developer',
                'department_id' => $itDept->id ?? 1,
                'hire_date' => '2022-03-15',
                'salary_amount' => 18000000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 55443322',
                'address' => 'Ban Hatsaifong, Vientiane Capital',
                'date_of_birth' => '1988-07-20',
                'gender' => 'male',
                'marital_status' => 'married',
                'emergency_contact_name' => 'Noy Phonepadith',
                'emergency_contact_phone' => '+856 20 11223344',
            ],
            [
                'first_name' => 'Vilay',
                'last_name' => 'Xayavong',
                'email' => 'vilay.xaya@company.com',
                'employee_code' => 'EMP005',
                'job_title' => 'UI/UX Designer',
                'department_id' => $itDept->id ?? 1,
                'hire_date' => '2023-01-10',
                'salary_amount' => 12000000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 77889900',
                'address' => 'Ban Sikhottabong, Vientiane Capital',
                'date_of_birth' => '1992-11-15',
                'gender' => 'female',
                'marital_status' => 'single',
                'emergency_contact_name' => 'Khamphanh Xayavong',
                'emergency_contact_phone' => '+856 20 44556677',
            ],
            [
                'first_name' => 'Thong',
                'last_name' => 'Sisavatdy',
                'email' => 'thong.sisa@company.com',
                'employee_code' => 'EMP006',
                'job_title' => 'System Administrator',
                'department_id' => $itDept->id ?? 1,
                'hire_date' => '2021-08-20',
                'salary_amount' => 15000000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 99887766',
                'address' => 'Ban Naxaithong, Vientiane Capital',
                'date_of_birth' => '1985-04-08',
                'gender' => 'male',
                'marital_status' => 'married',
                'emergency_contact_name' => 'Malida Sisavatdy',
                'emergency_contact_phone' => '+856 20 33445566',
            ],

            // HR Department
            [
                'first_name' => 'Somsri',
                'last_name' => 'Keovilay',
                'email' => 'somsri.keo@company.com',
                'employee_code' => 'EMP007',
                'job_title' => 'HR Specialist',
                'department_id' => $hrDept->id ?? 2,
                'hire_date' => '2022-11-01',
                'salary_amount' => 11000000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 66554433',
                'address' => 'Ban Dongdok, Vientiane Capital',
                'date_of_birth' => '1990-09-12',
                'gender' => 'female',
                'marital_status' => 'married',
                'emergency_contact_name' => 'Phet Keovilay',
                'emergency_contact_phone' => '+856 20 22334455',
            ],
            [
                'first_name' => 'Vanna',
                'last_name' => 'Thammavong',
                'email' => 'vanna.tham@company.com',
                'employee_code' => 'EMP008',
                'job_title' => 'Recruitment Officer',
                'department_id' => $hrDept->id ?? 2,
                'hire_date' => '2023-04-15',
                'salary_amount' => 9500000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 88776655',
                'address' => 'Ban Phonsinuan, Vientiane Capital',
                'date_of_birth' => '1993-02-28',
                'gender' => 'female',
                'marital_status' => 'single',
                'emergency_contact_name' => 'Bouna Thammavong',
                'emergency_contact_phone' => '+856 20 11887799',
            ],

            // Finance Department
            [
                'first_name' => 'Khamphanh',
                'last_name' => 'Phommachanh',
                'email' => 'khamphanh.phom@company.com',
                'employee_code' => 'EMP009',
                'job_title' => 'Financial Analyst',
                'department_id' => $financeDept->id ?? 3,
                'hire_date' => '2021-12-05',
                'salary_amount' => 13500000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 44332211',
                'address' => 'Ban Thongkang, Vientiane Capital',
                'date_of_birth' => '1987-06-18',
                'gender' => 'male',
                'marital_status' => 'married',
                'emergency_contact_name' => 'Sengdao Phommachanh',
                'emergency_contact_phone' => '+856 20 66778899',
            ],
            [
                'first_name' => 'Niran',
                'last_name' => 'Sayarath',
                'email' => 'niran.saya@company.com',
                'employee_code' => 'EMP010',
                'job_title' => 'Accounts Payable',
                'department_id' => $financeDept->id ?? 3,
                'hire_date' => '2023-02-20',
                'salary_amount' => 8500000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 55667788',
                'address' => 'Ban Xaythany, Vientiane Capital',
                'date_of_birth' => '1994-12-03',
                'gender' => 'female',
                'marital_status' => 'single',
                'emergency_contact_name' => 'Bouasone Sayarath',
                'emergency_contact_phone' => '+856 20 99001122',
            ],

            // Additional roles
            [
                'first_name' => 'Phouvieng',
                'last_name' => 'Vongsavanh',
                'email' => 'phouvieng.vong@company.com',
                'employee_code' => 'EMP011',
                'job_title' => 'Office Manager',
                'department_id' => $hrDept->id ?? 2,
                'hire_date' => '2020-09-10',
                'salary_amount' => 14000000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 22114433',
                'address' => 'Ban Sisattanak, Vientiane Capital',
                'date_of_birth' => '1983-01-25',
                'gender' => 'female',
                'marital_status' => 'married',
                'emergency_contact_name' => 'Siveng Vongsavanh',
                'emergency_contact_phone' => '+856 20 77664455',
            ],
            [
                'first_name' => 'Bounlert',
                'last_name' => 'Sihalath',
                'email' => 'bounlert.siha@company.com',
                'employee_code' => 'EMP012',
                'job_title' => 'Marketing Coordinator',
                'department_id' => $hrDept->id ?? 2,
                'hire_date' => '2022-07-18',
                'salary_amount' => 10500000,
                'province' => 'Vientiane Capital',
                'status' => 'active',
                'phone' => '+856 20 33998877',
                'address' => 'Ban Sokpaluang, Vientiane Capital',
                'date_of_birth' => '1991-08-14',
                'gender' => 'male',
                'marital_status' => 'single',
                'emergency_contact_name' => 'Khamla Sihalath',
                'emergency_contact_phone' => '+856 20 55443322',
            ],
        ];

        foreach ($newEmployees as $employeeData) {
            // Check if user with this email already exists
            $existingUser = User::where('email', $employeeData['email'])->first();
            
            if ($existingUser) {
                $this->command->warn('Skipping ' . $employeeData['email'] . ' - already exists');
                continue;
            }

            $user = User::create([
                'first_name' => $employeeData['first_name'],
                'last_name' => $employeeData['last_name'],
                'email' => $employeeData['email'],
                'password' => bcrypt('password123'),
                'phone' => $employeeData['phone'],
                'address' => $employeeData['address'],
                'role' => 'employee',
                'email_verified_at' => now(),
            ]);

            $employeeData['user_id'] = $user->id;
            $employeeData['hire_date'] = Carbon::parse($employeeData['hire_date']);
            $employeeData['date_of_birth'] = Carbon::parse($employeeData['date_of_birth']);

            Employee::create($employeeData);
        }

        $this->command->info('Created ' . count($newEmployees) . ' additional employees.');
    }
}