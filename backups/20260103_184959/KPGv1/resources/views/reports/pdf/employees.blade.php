<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportInfo['title'] }} - {{ $companyInfo['name'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            margin-bottom: 30px;
            border-bottom: 3px solid #ea580c;
            padding-bottom: 20px;
        }

        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #ea580c;
            margin-bottom: 5px;
        }

        .company-name-lao {
            font-size: 18px;
            color: #ea580c;
            margin-bottom: 10px;
        }

        .company-details {
            font-size: 11px;
            color: #666;
            line-height: 1.5;
        }

        .report-title {
            text-align: center;
            margin: 20px 0;
        }

        .report-title h1 {
            font-size: 20px;
            color: #1F2937;
            margin-bottom: 5px;
        }

        .report-title h2 {
            font-size: 16px;
            color: #6B7280;
        }

        .report-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 11px;
            color: #666;
        }

        .statistics {
            margin-bottom: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            text-align: center;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 15px 10px;
            background: #F9FAFB;
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #1F2937;
            display: block;
        }

        .stat-label {
            font-size: 10px;
            color: #6B7280;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .filters {
            background: #F3F4F6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .filters h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #374151;
        }

        .filters ul {
            list-style: none;
            font-size: 11px;
            color: #6B7280;
        }

        .filters li {
            margin-bottom: 3px;
        }

        .table-container {
            width: 100%;
            margin-bottom: 30px;
        }

        .employee-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .employee-table th {
            background: #ea580c;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ea580c;
        }

        .employee-table td {
            padding: 6px;
            border: 1px solid #E5E7EB;
            vertical-align: top;
        }

        .employee-table tr:nth-child(even) {
            background: #F9FAFB;
        }

        .employee-table tr:hover {
            background: #F3F4F6;
        }

        .status-badge {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: #D1FAE5;
            color: #065F46;
        }

        .status-inactive {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-terminated {
            background: #FEE2E2;
            color: #991B1B;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            text-align: center;
            font-size: 10px;
            color: #9CA3AF;
            border-top: 1px solid #E5E7EB;
            padding-top: 10px;
            background: white;
        }

        .page-break {
            page-break-after: always;
        }

        @page {
            margin: 20mm 15mm 25mm 15mm;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }

        .salary {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="company-info">
            <div class="company-name">{{ $companyInfo['name'] }}</div>
            <div class="company-name-lao">{{ $companyInfo['name_lao'] }}</div>
            <div class="company-details">
                {{ $companyInfo['address'] }} • {{ $companyInfo['address_lao'] }}<br>
                Tel: {{ $companyInfo['phone'] }} • Email: {{ $companyInfo['email'] }} • Web:
                {{ $companyInfo['website'] }}
            </div>
        </div>

        <div class="report-title">
            <h1>{{ $reportInfo['title'] }}</h1>
            <h2>{{ $reportInfo['title_lao'] }}</h2>
        </div>
    </div>

    <!-- Report Metadata -->
    <div class="report-meta">
        <div>
            <strong>Generated:</strong> {{ $reportInfo['generated_date'] }}<br>
            <strong>Generated by:</strong> {{ $reportInfo['generated_by'] }}
        </div>
        <div class="text-right">
            <strong>Total Records:</strong> {{ number_format($reportInfo['total_records']) }}<br>
            <strong>Report ID:</strong> EMP-{{ date('Ymd-His') }}
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="statistics">
        <h3 style="margin-bottom: 15px; color: #374151; font-size: 16px;">📊 Employee Statistics Summary</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-value" style="color: #ea580c;">{{ number_format($stats['total_employees']) }}</span>
                <div class="stat-label">Total Employees</div>
            </div>
            <div class="stat-card">
                <span class="stat-value" style="color: #10B981;">{{ number_format($stats['active_employees']) }}</span>
                <div class="stat-label">Active</div>
            </div>
            <div class="stat-card">
                <span class="stat-value"
                    style="color: #F59E0B;">{{ number_format($stats['inactive_employees']) }}</span>
                <div class="stat-label">Inactive</div>
            </div>
            <div class="stat-card">
                <span class="stat-value"
                    style="color: #EF4444;">{{ number_format($stats['terminated_employees']) }}</span>
                <div class="stat-label">Terminated</div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-value"
                    style="color: #8B5CF6;">{{ number_format($stats['new_hires_this_month']) }}</span>
                <div class="stat-label">New Hires (This Month)</div>
            </div>
            <div class="stat-card">
                <span class="stat-value" style="color: #06B6D4;">{{ $stats['average_tenure_months'] }}m</span>
                <div class="stat-label">Avg Tenure</div>
            </div>
            <div class="stat-card">
                <span class="stat-value salary"
                    style="color: #EC4899; font-size: 14px;">{{ number_format($stats['total_salary_expense']) }}</span>
                <div class="stat-label">Total Salary (LAK)</div>
            </div>
            <div class="stat-card">
                <span class="stat-value salary"
                    style="color: #ea580c; font-size: 14px;">{{ number_format($stats['total_salary_expense'] / max($stats['active_employees'], 1)) }}</span>
                <div class="stat-label">Avg Salary (LAK)</div>
            </div>
        </div>
    </div>

    <!-- Applied Filters -->
    <div class="filters">
        <h3>🔍 Applied Filters</h3>
        <ul>
            @foreach ($reportInfo['filters_applied'] as $filter)
                <li>• {{ $filter }}</li>
            @endforeach
        </ul>
    </div>

    <!-- Employee Table -->
    <div class="table-container">
        <h3 style="margin-bottom: 15px; color: #374151; font-size: 16px;">👥 Employee Details</h3>
        <table class="employee-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Employee Code</th>
                    <th style="width: 18%;">Full Name</th>
                    <th style="width: 15%;">Department</th>
                    <th style="width: 15%;">Job Title</th>
                    <th style="width: 10%;">Hire Date</th>
                    <th style="width: 12%;">Salary (LAK)</th>
                    <th style="width: 8%;">Type</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td class="font-bold">{{ $employee->employee_code }}</td>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td>{{ $employee->department->name ?? 'No Department' }}</td>
                        <td>{{ $employee->job_title }}</td>
                        <td>{{ $employee->hire_date ? $employee->hire_date->format('d/m/Y') : 'N/A' }}</td>
                        <td class="text-right salary">
                            {{ $employee->salary_amount ? number_format($employee->salary_amount, 0, ',', '.') : 'N/A' }}
                        </td>
                        <td style="font-size: 9px;">{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}
                        </td>
                        <td>
                            <span class="status-badge status-{{ $employee->status }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($employees->count() > 20)
        <div class="page-break"></div>

        <!-- Additional Details Page -->
        <div style="margin-top: 20px;">
            <h3 style="margin-bottom: 15px; color: #374151; font-size: 16px;">📋 Additional Employee Information</h3>
            <table class="employee-table">
                <thead>
                    <tr>
                        <th style="width: 12%;">Employee Code</th>
                        <th style="width: 18%;">Full Name</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 12%;">Phone</th>
                        <th style="width: 10%;">Gender</th>
                        <th style="width: 12%;">Date of Birth</th>
                        <th style="width: 16%;">Emergency Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td class="font-bold">{{ $employee->employee_code }}</td>
                            <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                            <td style="font-size: 9px;">{{ $employee->email ?: 'N/A' }}</td>
                            <td>{{ $employee->phone ?: 'N/A' }}</td>
                            <td>{{ ucfirst($employee->gender ?? 'N/A') }}</td>
                            <td>{{ $employee->date_of_birth ? $employee->date_of_birth->format('d/m/Y') : 'N/A' }}</td>
                            <td style="font-size: 9px;">
                                {{ $employee->emergency_contact_name ?: 'N/A' }}
                                @if ($employee->emergency_contact_phone)
                                    <br><small>{{ $employee->emergency_contact_phone }}</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div>{{ $companyInfo['name'] }} - Employee Report • Generated on {{ $reportInfo['generated_date'] }} • Page
            <span class="pagenum"></span></div>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script('
                $font = $fontMetrics->get_font("DejaVu Sans", "normal");
                $size = 10;
                $pageText = "Page " . $PAGE_NUM . " of " . $PAGE_COUNT;
                $y = $pdf->get_height() - 30;
                $x = $pdf->get_width() - 100;
                $pdf->text($x, $y, $pageText, $font, $size);
            ');
        }
    </script>
</body>

</html>
