<?php

namespace App\Services;

use App\Models\Report;
use App\Models\Tenant;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    public function generatePayrollReport(Tenant $tenant, array $filters): Report
    {
        $report = Report::create([
            'tenant_id' => $tenant->id,
            'created_by' => auth()->id(),
            'name' => 'Payroll Report - ' . now()->format('M Y'),
            'type' => 'payroll',
            'filters' => $filters,
            'status' => 'processing',
        ]);

        try {
            $data = $this->getPayrollData($filters);
            $filepath = $this->generatePdfReport($report, $data);
            
            $report->update([
                'status' => 'completed',
                'file_path' => $filepath,
                'generated_at' => now(),
            ]);
        } catch (\Exception $e) {
            $report->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }

        return $report;
    }

    public function generateAttendanceReport(Tenant $tenant, array $filters): Report
    {
        $report = Report::create([
            'tenant_id' => $tenant->id,
            'created_by' => auth()->id(),
            'name' => 'Attendance Report - ' . now()->format('M Y'),
            'type' => 'attendance',
            'filters' => $filters,
            'status' => 'processing',
        ]);

        try {
            $data = $this->getAttendanceData($filters);
            $filepath = $this->generateExcelReport($report, $data);
            
            $report->update([
                'status' => 'completed',
                'file_path' => $filepath,
                'generated_at' => now(),
            ]);
        } catch (\Exception $e) {
            $report->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }

        return $report;
    }

    private function getPayrollData(array $filters)
    {
        $query = Payroll::with(['employee', 'benefits', 'deductions']);

        if (isset($filters['month'])) {
            $query->whereMonth('payroll_date', $filters['month']);
        }
        if (isset($filters['year'])) {
            $query->whereYear('payroll_date', $filters['year']);
        }
        if (isset($filters['department_id'])) {
            $query->whereHas('employee', function ($q) {
                $q->where('department_id', $filters['department_id']);
            });
        }

        return $query->get();
    }

    private function getAttendanceData(array $filters)
    {
        $query = Attendance::with('employee');

        if (isset($filters['start_date'])) {
            $query->where('attendance_date', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->where('attendance_date', '<=', $filters['end_date']);
        }
        if (isset($filters['department_id'])) {
            $query->whereHas('employee', function ($q) {
                $q->where('department_id', $filters['department_id']);
            });
        }

        return $query->get();
    }

    private function generatePdfReport(Report $report, $data): string
    {
        $filepath = storage_path("reports/payroll_{$report->id}.pdf");
        
        if (!is_dir(storage_path('reports'))) {
            mkdir(storage_path('reports'), 0755, true);
        }

        $pdf = Pdf::loadView('reports.payroll', ['data' => $data]);
        $pdf->save($filepath);

        return $filepath;
    }

    private function generateExcelReport(Report $report, $data): string
    {
        $filepath = storage_path("reports/attendance_{$report->id}.xlsx");
        
        if (!is_dir(storage_path('reports'))) {
            mkdir(storage_path('reports'), 0755, true);
        }

        Excel::store(new \App\Exports\AttendanceExport($data), "attendance_{$report->id}.xlsx", 'reports');

        return $filepath;
    }
}
