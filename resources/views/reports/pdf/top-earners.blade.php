<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Earners Report - HRM Laos Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #ea580c;
            padding-bottom: 20px;
        }

        .company-logo {
            font-size: 24px;
            font-weight: bold;
            color: #ea580c;
            margin-bottom: 5px;
        }

        .company-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .report-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .report-subtitle {
            font-size: 12px;
            color: #6b7280;
        }

        .report-info {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .report-info-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .report-info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
        }

        .summary-stats {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .stats-grid {
            display: table;
            width: 100%;
        }

        .stats-row {
            display: table-row;
        }

        .stats-cell {
            display: table-cell;
            width: 33.33%;
            padding: 8px;
            text-align: center;
            border-right: 1px solid #d1d5db;
        }

        .stats-cell:last-child {
            border-right: none;
        }

        .stats-value {
            font-size: 16px;
            font-weight: bold;
            color: #059669;
            display: block;
        }

        .stats-label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .earners-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .earners-table th {
            background-color: #ea580c;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #ea580c;
        }

        .earners-table td {
            padding: 8px;
            border: 1px solid #d1d5db;
            font-size: 10px;
        }

        .earners-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .earners-table tr:hover {
            background-color: #eff6ff;
        }

        .rank-cell {
            text-align: center;
            font-weight: bold;
            color: #ea580c;
            width: 40px;
        }

        .employee-cell {
            font-weight: bold;
            color: #1f2937;
        }

        .employee-code {
            font-size: 9px;
            color: #6b7280;
            display: block;
        }

        .department-cell {
            color: #374151;
            font-size: 9px;
        }

        .job-title-cell {
            color: #059669;
            font-weight: 500;
        }

        .salary-cell {
            text-align: right;
            font-weight: bold;
            color: #059669;
        }

        .avg-salary-cell {
            text-align: right;
            color: #6b7280;
        }

        .bonus-cell {
            text-align: right;
            color: #dc2626;
        }

        .overtime-cell {
            text-align: right;
            color: #7c3aed;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #d1d5db;
            padding-top: 15px;
            font-size: 10px;
            color: #6b7280;
        }

        .footer-left {
            float: left;
        }

        .footer-right {
            float: right;
        }

        .page-break {
            page-break-before: always;
        }

        /* Trophy icons for top 3 */
        .trophy-gold {
            color: #fbbf24;
            font-weight: bold;
        }

        .trophy-silver {
            color: #9ca3af;
            font-weight: bold;
        }

        .trophy-bronze {
            color: #cd7c2f;
            font-weight: bold;
        }

        .highlight-top3 {
            background-color: #fef3c7 !important;
        }

        .highlight-top1 {
            background-color: #fef3c7 !important;
            border-left: 4px solid #fbbf24;
        }

        .amount {
            font-family: 'Courier New', monospace;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="company-logo">🏢 HRM LAOS MANAGEMENT</div>
        <div class="company-subtitle">Human Resources Management System</div>
        <div class="report-title">📊 TOP EARNERS REPORT</div>
        <div class="report-subtitle">Comprehensive salary analysis and employee rankings</div>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <div class="report-info-left">
            <div class="info-item">
                <span class="info-label">Report Type:</span> Top Earners Analysis
            </div>
            <div class="info-item">
                <span class="info-label">Total Employees:</span> {{ $stats['total_employees'] }}
            </div>
            <div class="info-item">
                <span class="info-label">Total Payrolls:</span> {{ number_format($stats['total_payrolls']) }}
            </div>
        </div>
        <div class="report-info-right">
            <div class="info-item">
                <span class="info-label">Generated:</span> {{ $stats['generated_date'] }}
            </div>
            <div class="info-item">
                <span class="info-label">Generated By:</span> {{ $stats['generated_by'] }}
            </div>
            <div class="info-item">
                <span class="info-label">Status:</span> <span style="color: #059669;">Confidential</span>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-stats">
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <span class="stats-value amount">{{ number_format($stats['highest_salary']) }} LAK</span>
                    <span class="stats-label">Highest Salary</span>
                </div>
                <div class="stats-cell">
                    <span class="stats-value amount">{{ number_format($stats['average_salary']) }} LAK</span>
                    <span class="stats-label">Average Top Earner</span>
                </div>
                <div class="stats-cell">
                    <span class="stats-value amount">{{ number_format($stats['total_overtime']) }} LAK</span>
                    <span class="stats-label">Total Overtime</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Earners Table -->
    <table class="earners-table">
        <thead>
            <tr>
                <th style="width: 5%;">Rank</th>
                <th style="width: 25%;">Employee</th>
                <th style="width: 20%;">Job Title</th>
                <th style="width: 15%;">Department</th>
                <th style="width: 12%;">Highest Salary</th>
                <th style="width: 12%;">Average Salary</th>
                <th style="width: 11%;">Total Payrolls</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topEarners as $index => $earner)
                <tr
                    class="@if ($index < 3) highlight-top3 @endif @if ($index == 0) highlight-top1 @endif">
                    <td class="rank-cell">
                        @if ($index == 0)
                            <span class="trophy-gold">🥇</span>
                        @elseif($index == 1)
                            <span class="trophy-silver">🥈</span>
                        @elseif($index == 2)
                            <span class="trophy-bronze">🥉</span>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </td>
                    <td class="employee-cell">
                        {{ $earner->first_name }} {{ $earner->last_name }}
                        <span class="employee-code">{{ $earner->employee_code }}</span>
                    </td>
                    <td class="job-title-cell">{{ $earner->job_title }}</td>
                    <td class="department-cell">{{ $earner->department }}</td>
                    <td class="salary-cell amount">{{ number_format($earner->highest_salary) }} LAK</td>
                    <td class="avg-salary-cell amount">{{ number_format($earner->avg_salary) }} LAK</td>
                    <td style="text-align: center;">{{ $earner->total_payrolls }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Detailed Breakdown for Top 3 -->
    @if ($topEarners->count() >= 3)
        <div style="margin-top: 25px;">
            <h3
                style="color: #1f2937; margin-bottom: 15px; font-size: 14px; border-bottom: 2px solid #e5e7eb; padding-bottom: 5px;">
                🏆 TOP 3 DETAILED BREAKDOWN
            </h3>

            <table class="earners-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Employee</th>
                        <th>Highest Salary</th>
                        <th>Average Salary</th>
                        <th>Total Overtime</th>
                        <th>Total Bonus</th>
                        <th>Payroll Records</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topEarners->take(3) as $index => $earner)
                        <tr class="highlight-top3">
                            <td class="rank-cell">
                                @if ($index == 0)
                                    <span class="trophy-gold">🥇 #1</span>
                                @elseif($index == 1)
                                    <span class="trophy-silver">🥈 #2</span>
                                @else
                                    <span class="trophy-bronze">🥉 #3</span>
                                @endif
                            </td>
                            <td class="employee-cell">
                                <strong>{{ $earner->first_name }} {{ $earner->last_name }}</strong><br>
                                <small style="color: #059669;">{{ $earner->job_title }}</small><br>
                                <small style="color: #6b7280;">{{ $earner->department }}</small>
                            </td>
                            <td class="salary-cell amount">{{ number_format($earner->highest_salary) }} LAK</td>
                            <td class="avg-salary-cell amount">{{ number_format($earner->avg_salary) }} LAK</td>
                            <td class="overtime-cell amount">{{ number_format($earner->total_overtime) }} LAK</td>
                            <td class="bonus-cell amount">{{ number_format($earner->total_bonus) }} LAK</td>
                            <td style="text-align: center; font-weight: bold;">{{ $earner->total_payrolls }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Summary Notes -->
    <div
        style="margin-top: 25px; background-color: #eff6ff; border-left: 4px solid #ea580c; padding: 15px; border-radius: 0 8px 8px 0;">
        <h4 style="color: #ea580c; margin-bottom: 10px; font-size: 12px;">📋 REPORT NOTES:</h4>
        <ul style="margin-left: 15px; font-size: 10px; color: #374151;">
            <li>Rankings based on highest individual salary recorded</li>
            <li>Average salary calculated from all payroll records per employee</li>
            <li>Overtime and bonus amounts are cumulative totals</li>
            <li>Data includes all payroll records in the system</li>
            <li>Report generated for management review and salary analysis</li>
        </ul>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-left">
            <strong>HRM Laos Management System</strong><br>
            Confidential Document - For Internal Use Only
        </div>
        <div class="footer-right">
            Page 1 of 1<br>
            Generated: {{ $stats['generated_date'] }}
        </div>
        <div style="clear: both;"></div>
    </div>
</body>

</html>
