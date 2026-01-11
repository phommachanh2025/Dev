<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Employee::with(['department', 'user']);

        // Apply filters
        if ($this->request->filled('department')) {
            $query->where('department_id', $this->request->department);
        }
        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }
        if ($this->request->filled('employment_type')) {
            $query->where('employment_type', $this->request->employment_type);
        }
        if ($this->request->filled('job_title')) {
            $query->where('job_title', 'like', '%' . $this->request->job_title . '%');
        }

        return $query->orderBy('hire_date', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Employee Code',
            'Full Name',
            'Email',
            'Phone',
            'Department',
            'Job Title',
            'Employment Type',
            'Hire Date',
            'Salary (LAK)',
            'Status',
            'Date of Birth',
            'Gender',
            'Address',
            'Emergency Contact',
            'Emergency Phone',
            'Years of Service',
            'User Account'
        ];
    }

    /**
     * @param mixed $employee
     * @return array
     */
    public function map($employee): array
    {
        return [
            $employee->employee_code,
            $employee->first_name . ' ' . $employee->last_name,
            $employee->email,
            $employee->phone ?: 'N/A',
            $employee->department->name ?? 'No Department',
            $employee->job_title,
            ucfirst(str_replace('_', ' ', $employee->employment_type)),
            $employee->hire_date ? $employee->hire_date->format('d/m/Y') : 'N/A',
            $employee->salary_amount ? number_format($employee->salary_amount, 0, ',', '.') : 'N/A',
            ucfirst($employee->status),
            $employee->date_of_birth ? $employee->date_of_birth->format('d/m/Y') : 'N/A',
            ucfirst($employee->gender ?? 'N/A'),
            $employee->address ?: 'N/A',
            $employee->emergency_contact_name ?: 'N/A',
            $employee->emergency_contact_phone ?: 'N/A',
            $employee->hire_date ? round($employee->hire_date->diffInYears(now()), 1) : 'N/A',
            $employee->user ? 'Yes' : 'No'
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Data rows styling
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A2:Q{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Alternate row colors
        for ($row = 2; $row <= $lastRow; $row++) {
            if ($row % 2 == 0) {
                $sheet->getStyle("A{$row}:Q{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F9FAFB'],
                    ],
                ]);
            }
        }

        // Auto-fit rows
        for ($row = 1; $row <= $lastRow; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(-1);
        }

        return [];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 15, // Employee Code
            'B' => 25, // Full Name
            'C' => 30, // Email
            'D' => 15, // Phone
            'E' => 20, // Department
            'F' => 25, // Job Title
            'G' => 18, // Employment Type
            'H' => 12, // Hire Date
            'I' => 18, // Salary
            'J' => 12, // Status
            'K' => 12, // Date of Birth
            'L' => 10, // Gender
            'M' => 40, // Address
            'N' => 20, // Emergency Contact
            'O' => 15, // Emergency Phone
            'P' => 12, // Years of Service
            'Q' => 12, // User Account
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Employee Report - ' . date('Y-m-d');
    }
}