<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\Payroll;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    private $laoFirstNames = [
        'ສົມຊາຍ', 'ບຸນມີ', 'ພອນໄຊ', 'ວິໄລ', 'ນ້ອຍ', 'ໃຫຍ່', 'ຄຳ', 'ອຸດົມ', 'ສີໄຫ', 'ພິມ',
        'ລີ', 'ວັນ', 'ທອງ', 'ແສງ', 'ຈັນ', 'ດວງ', 'ສີ', 'ພູ', 'ເດືອນ', 'ດາວ',
        'ສິນ', 'ແສນ', 'ຄູ', 'ປຸ່ມ', 'ໄພ', 'ວິລາ', 'ຊຸ່ມ', 'ອົມ', 'ໂພຄ', 'ກິ່ງ',
        'ອີນ', 'ນົງ', 'ປິ່ນ', 'ມຸກ', 'ວັດ', 'ສຸດ', 'ເກົ້າ', 'ກ້າ', 'ອາ', 'ມາລິ',
        'ແກ້ວ', 'ຄຳພູ', 'ທົງ', 'ວິຈິດ', 'ສາຍ', 'ຂາວ', 'ແດງ', 'ນ້ອຍລິ້ງ', 'ທິດ', 'ປາດ'
    ];

    private $laoLastNames = [
        'ວົງພະຈັນ', 'ສຸພານຸວົງ', 'ພູວະນາດ', 'ອິນທະວົງ', 'ຈັນທະວົງ', 'ລັດສະໜາ', 'ປາລີວົງ', 'ນະມົງຄົນ', 'ພັນທະວົງ', 'ສີປະເສີດ',
        'ຄຳສັ່ງ', 'ບູຮານ', 'ສີວິໄລ', 'ແສງທຽນ', 'ພົມມະຈັນ', 'ສີຫະວົງ', 'ວິເສດ', 'ສີລາວົງ', 'ພົມສະຫວັນ', 'ພັດສະນີ',
        'ນາງສຸດ', 'ໂພນສະຫວັນ', 'ເພັງສະຫວັນ', 'ຈັນທະລີ', 'ສີມະນີ', 'ວົງດາວ', 'ສີມະນີ', 'ເວນຄຳ', 'ລຸນພະເຊີຍ', 'ບຸນຍະຊັຍ',
        'ເວັນໄຊ', 'ພັນທອງ', 'ແກ້ວມະນີ', 'ສິງຄົນ', 'ຈັນທະຍຸດ', 'ສີຮັ່ງ', 'ນາງສີ', 'ວິລະຍຸດ', 'ສີລາວົງ', 'ເບິ່ງມະນີ',
        'ມະນີໂຊດ', 'ພອນໄຊຍາ', 'ລັດສະໝີ', 'ວົງຈັນ', 'ສຸດທະວົງ', 'ພິມຟ້າ', 'ດວງມະນີ', 'ແສງຈັນ', 'ພູມິໄຊ', 'ສີລີ'
    ];

    private $positions = [
        // IT Department
        'IT' => [
            'IT Manager', 'Senior Developer', 'Frontend Developer', 'Backend Developer', 
            'DevOps Engineer', 'System Administrator', 'IT Support Specialist'
        ],
        // HR Department  
        'HR' => [
            'HR Manager', 'HR Specialist', 'Recruitment Specialist', 
            'Training Coordinator', 'HR Assistant'
        ],
        // Procurement Department
        'Procurement' => [
            'Procurement Manager', 'Procurement Officer', 'Supplier Relations Officer',
            'Contract Specialist', 'Inventory Coordinator'
        ],
        // Finance & Accounting Department
        'Finance' => [
            'Finance Manager', 'Senior Accountant', 'Junior Accountant', 'Budget Analyst',
            'Tax Specialist', 'Accounts Payable Clerk', 'Accounts Receivable Clerk',
            'Financial Analyst', 'Payroll Specialist', 'Audit Specialist', 'Treasury Officer',
            'Credit Analyst', 'Finance Assistant', 'Bookkeeper', 'Cost Accountant'
        ],
        // Administration Department
        'Administration' => [
            'Administration Manager', 'Office Manager', 'Administrative Assistant',
            'Secretary', 'Receptionist', 'Security Supervisor', 'Maintenance Coordinator',
            'Document Controller'
        ],
        // CSR Department
        'CSR' => [
            'CSR Manager', 'Community Relations Officer', 'Social Impact Analyst',
            'CSR Coordinator', 'Corporate Communications Specialist', 'Stakeholder Engagement Officer',
            'Sustainability Officer', 'Public Relations Officer', 'CSR Assistant',
            'Event Coordinator', 'Marketing Specialist', 'Brand Manager', 'Communications Manager'
        ],
        // Environment Department
        'Environment' => [
            'Environmental Manager', 'Environmental Specialist', 'Environmental Engineer',
            'Compliance Officer', 'Environmental Analyst', 'Waste Management Coordinator',
            'EHS Specialist', 'Environmental Consultant', 'Sustainability Coordinator',
            'Environmental Auditor', 'Air Quality Analyst', 'Water Quality Specialist',
            'Environmental Inspector', 'Green Technology Specialist', 'Climate Change Analyst'
        ],
        // Engineering Department
        'Engineering' => [
            'Engineering Manager', 'Senior Engineer', 'Project Engineer', 'Design Engineer',
            'Mechanical Engineer', 'Electrical Engineer', 'Civil Engineer', 'Quality Engineer',
            'Process Engineer', 'Production Engineer', 'Maintenance Engineer', 'Safety Engineer',
            'Junior Engineer', 'Engineering Technician', 'CAD Designer', 'Research Engineer',
            'Systems Engineer', 'Field Engineer', 'Plant Engineer', 'Construction Engineer',
            'Instrumentation Engineer', 'Control Systems Engineer', 'Automation Engineer',
            'Materials Engineer', 'Environmental Engineer'
        ]
    ];

    public function run(): void
    {
        // Create additional departments
        $departments = [
            [
                'name' => 'ພະແນກໄອທີ',
                'name_en' => 'Information Technology',
                'description' => 'ຄຸ້ມຄອງເທັກໂນໂລຊີແລະລະບົບ',
                'employee_count' => 7
            ],
            [
                'name' => 'ພະແນກບຸກຄະລາກອນ',
                'name_en' => 'Human Resources',
                'description' => 'ຈັດການແຮງງານແລະນະໂຍບາຍບຸກຄະລາກອນ',
                'employee_count' => 5
            ],
            [
                'name' => 'ພະແນກຈັດຊື້',
                'name_en' => 'Procurement',
                'description' => 'ຈັດຊື້ວັດສະດຸແລະບໍລິການ',
                'employee_count' => 5
            ],
            [
                'name' => 'ພະແນກການເງິນແລະບັນຊີ',
                'name_en' => 'Finance & Accounting',
                'description' => 'ການວາງແຜນການເງິນແລະບັນຊີ',
                'employee_count' => 15
            ],
            [
                'name' => 'ພະແນກບໍລິຫານ',
                'name_en' => 'Administration',
                'description' => 'ບໍລິຫານງານປະຈຳວັນ',
                'employee_count' => 8
            ],
            [
                'name' => 'ພະແນກ CSR',
                'name_en' => 'Corporate Social Responsibility',
                'description' => 'ຄວາມຮັບຜິດຊອບຕໍ່ສັງຄົມຂອງອົງກອນ',
                'employee_count' => 13
            ],
            [
                'name' => 'ພະແນກສິ່ງແວດລ້ອມ',
                'name_en' => 'Environment',
                'description' => 'ຄຸ້ມຄອງແລະປົກປ້ອງສິ່ງແວດລ້ອມ',
                'employee_count' => 15
            ],
            [
                'name' => 'ພະແນກວິສະວະກອນ',
                'name_en' => 'Engineering',
                'description' => 'ອອກແບບແລະພັດທະນາໂຄງການ',
                'employee_count' => 25
            ],
            [
                'name' => 'ພະແນກການຕະຫຼາດ',
                'name_en' => 'Marketing',
                'description' => 'ການຕະຫຼາດແລະການຂາຍ',
                'employee_count' => 7
            ]
        ];

        $createdDepartments = [];
        $employeeCode = 300; // Start from 300 to avoid conflicts

        foreach ($departments as $deptData) {
            $department = Department::create([
                'name' => $deptData['name'],
                'description' => $deptData['description'],
                'is_active' => true,
            ]);
            
            $createdDepartments[] = [
                'department' => $department,
                'count' => $deptData['employee_count'],
                'positions' => $this->getDepartmentPositions($deptData['name_en'])
            ];
        }

        // Create employees for each department
        foreach ($createdDepartments as $deptInfo) {
            $this->createEmployeesForDepartment(
                $deptInfo['department'],
                $deptInfo['count'],
                $deptInfo['positions'],
                $employeeCode
            );
            $employeeCode += $deptInfo['count'];
        }

        $this->command->info("Created " . array_sum(array_column($departments, 'employee_count')) . " demo employees across " . count($departments) . " departments");
    }

    private function getDepartmentPositions($deptNameEn): array
    {
        $key = array_search($deptNameEn, ['Information Technology' => 'IT', 'Human Resources' => 'HR', 
                          'Procurement' => 'Procurement', 'Finance & Accounting' => 'Finance',
                          'Administration' => 'Administration', 'Corporate Social Responsibility' => 'CSR',
                          'Environment' => 'Environment', 'Engineering' => 'Engineering',
                          'Marketing' => 'CSR']);
        
        return $this->positions[$key] ?? ['Specialist', 'Officer', 'Assistant', 'Coordinator', 'Analyst'];
    }

    private function createEmployeesForDepartment($department, $count, $positions, &$employeeCode): void
    {
        for ($i = 0; $i < $count; $i++) {
            $firstName = $this->laoFirstNames[array_rand($this->laoFirstNames)];
            $lastName = $this->laoLastNames[array_rand($this->laoLastNames)];
            $position = $positions[array_rand($positions)];
            
            // Generate email and ensure it is unique
            $email = strtolower($firstName . '.' . $lastName . '@laodevtech.com');
            $email = str_replace(' ', '', $email);
            $c = 1;
            while (User::where('email', $email)->exists()) {
                $email = strtolower($firstName . '.' . $lastName . $c++ . '@laodevtech.com');
                $email = str_replace(' ', '', $email);
            }
            
            // Random hire date in the last 2 years
            $hireDate = Carbon::now()->subDays(rand(30, 730))->format('Y-m-d');
            
            // Salary based on position level
            $salary = $this->calculateSalary($position);
            
            // Create user account
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'phone' => '020-' . str_pad(rand(1000000, 9999999), 7, '0'),
                'address' => $this->getRandomAddress(),
                'role' => 'employee',
                'is_active' => true,
            ]);

            // Create employee record
            $employee = Employee::create([
                'employee_code' => 'EMP' . str_pad($employeeCode, 3, '0', STR_PAD_LEFT),
                'user_id' => $user->id,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $user->phone,
                'email' => $email,
                'address' => $user->address,
                'province' => 'ວຽງຈັນ',
                'hire_date' => $hireDate,
                'job_title' => $position,
                'department_id' => $department->id,
                'employment_type' => rand(0, 10) > 8 ? 'contract' : 'permanent',
                'salary_amount' => $salary,
                'salary_currency' => 'LAK',
                'status' => rand(0, 20) > 18 ? 'inactive' : 'active',
                'date_of_birth' => Carbon::now()->subYears(rand(22, 55))->format('Y-m-d'),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'national_id' => $this->generateNationalId(),
                'emergency_contact_name' => $this->laoFirstNames[array_rand($this->laoFirstNames)] . ' ' . $this->laoLastNames[array_rand($this->laoLastNames)],
                'emergency_contact_phone' => '020-' . str_pad(rand(1000000, 9999999), 7, '0'),
            ]);

            $employeeCode++;
            
            // Create some attendance records
            $this->createAttendanceRecords($employee);
            
            // Create payroll records
            $this->createPayrollRecords($employee, $salary);
        }
    }

    private function calculateSalary($position): int
    {
        $baseSalaries = [
            // Manager levels
            'Manager' => rand(15000000, 25000000),
            // Senior levels  
            'Senior' => rand(12000000, 18000000),
            // Specialist levels
            'Specialist' => rand(8000000, 15000000),
            // Officer levels
            'Officer' => rand(6000000, 12000000),
            // Assistant/Junior levels
            'Assistant' => rand(4000000, 8000000),
            'Junior' => rand(4000000, 8000000),
            // Default
            'default' => rand(5000000, 10000000)
        ];

        foreach ($baseSalaries as $level => $salary) {
            if (stripos($position, $level) !== false) {
                return $salary;
            }
        }
        
        return $baseSalaries['default'];
    }

    private function getRandomAddress(): string
    {
        $villages = [
            'ບ້ານໂນງບອນ, ເມືອງໄຊເສດຖາ',
            'ບ້ານຜົນໄຊ, ເມືອງຈັນທະບູລີ', 
            'ບ້ານດົງໂດກ, ເມືອງສີສັດຕະນາກ',
            'ບ້ານນາງຍຶ້ງ, ເມືອງໄຊທານີ',
            'ບ້ານຫາດຊາຍຟອງ, ເມືອງຫາດຊາຍຟອງ',
            'ບ້ານທ່າງອນ, ເມືອງປາກງື້ມ',
            'ບ້ານສະໂມສອນ, ເມືອງສໂມສອນ',
            'ບ້ານວັດຕະຍ, ເມືອງຈັນທະບູລີ',
            'ບ້ານສີໂຄດ, ເມືອງໄຊເສດຖາ',
            'ບ້ານໂພນທອງ, ເມືອງສີສັດຕະນາກ'
        ];
        
        return $villages[array_rand($villages)];
    }

    private function generateNationalId(): string
    {
        return rand(1000000000, 9999999999);
    }

    private function createAttendanceRecords($employee): void
    {
        // Create attendance for last 30 days
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays($i);
            
            // Skip weekends (sometimes)
            if ($date->isWeekend() && rand(0, 10) > 2) {
                continue;
            }
            
            // Random attendance pattern
            $present = rand(0, 100) > 15; // 85% attendance rate
            
            if ($present) {
                $checkIn = $date->copy()->setHour(rand(7, 9))->setMinute(rand(0, 59));
                $checkOut = $checkIn->copy()->addHours(rand(8, 10))->addMinutes(rand(0, 59));
                
                Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $date->format('Y-m-d'),
                    'check_in_time' => $checkIn->format('H:i:s'),
                    'check_out_time' => $checkOut->format('H:i:s'),
                    'total_hours' => $checkOut->diffInHours($checkIn),
                    'status' => rand(0, 20) > 18 ? 'late' : 'present',
                    'notes' => rand(0, 10) > 8 ? 'Traffic delay' : null,
                ]);
            } else {
                // Create absent record sometimes
                if (rand(0, 10) > 7) {
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'attendance_date' => $date->format('Y-m-d'),
                        'status' => 'absent',
                        'notes' => 'Sick leave',
                    ]);
                }
            }
        }
    }

    private function createPayrollRecords($employee, $salary): void
    {
        // Create payroll for last 3 months
        for ($i = 0; $i < 3; $i++) {
            $month = Carbon::now()->subMonths($i);
            
            // Calculate deductions and bonuses
            $allowances = rand(500000, 2000000);
            $deductions = rand(200000, 800000);
            $overtime = rand(0, 1000000);
            
            $grossSalary = $salary + $allowances + $overtime;
            $netSalary = $grossSalary - $deductions;
            
            $taxDeduction = intval($grossSalary * 0.1);
            $socialSecurityDeduction = intval($grossSalary * 0.05);
            $otherDeductions = max(0, $deductions - $taxDeduction - $socialSecurityDeduction);
            $totalDeductions = $taxDeduction + $socialSecurityDeduction + $otherDeductions;
            
            Payroll::create([
                'employee_id' => $employee->id,
                'pay_period_start' => $month->startOfMonth()->format('Y-m-d'),
                'pay_period_end' => $month->endOfMonth()->format('Y-m-d'),
                'basic_salary' => $salary,
                'allowances' => $allowances,
                'overtime_amount' => $overtime,
                'gross_salary' => $grossSalary,
                'tax_deduction' => $taxDeduction,
                'social_security_deduction' => $socialSecurityDeduction,
                'other_deductions' => $otherDeductions,
                'total_deductions' => $totalDeductions,
                'net_salary' => $grossSalary - $totalDeductions,
                'payment_date' => $month->endOfMonth()->format('Y-m-d'),
                'status' => rand(0, 10) > 8 ? 'draft' : 'paid',
                'approved_at' => $month->endOfMonth()->subDays(rand(1, 3)),
            ]);
        }
    }
}