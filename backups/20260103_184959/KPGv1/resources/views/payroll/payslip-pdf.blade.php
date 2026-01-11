<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #000000;
        }
        
        .payslip-container {
            width: 100%;
            background: white;
            border: 2px solid #c2410c;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .header {
            background-color: #c2410c;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .payslip-title {
            font-size: 16px;
            font-weight: normal;
        }
        
        .payslip-info {
            display: table;
            width: 100%;
            padding: 20px;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .info-section {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }
        
        .info-title {
            font-weight: bold;
            color: #475569;
            margin-bottom: 12px;
            font-size: 14px;
            border-bottom: 2px solid #c2410c;
            display: inline-block;
            padding-bottom: 3px;
        }
        
        .info-item {
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .info-item-row {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }
        
        .info-label {
            display: table-cell;
            color: #64748b;
            font-weight: 500;
            width: 40%;
        }
        
        .info-value {
            display: table-cell;
            color: #0f172a;
            font-weight: 600;
            width: 60%;
        }
        
        .salary-details {
            padding: 20px;
        }
        
        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .salary-table th,
        .salary-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        
        .salary-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .amount {
            text-align: right;
            font-weight: 600;
        }
        
        .positive {
            color: #059669;
        }
        
        .negative {
            color: #dc2626;
        }
        
        .total-row {
            background-color: #f8fafc;
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #c2410c;
        }
        
        .net-pay {
            background-color: #10b981;
            color: white;
            font-size: 16px;
            font-weight: bold;
        }
        
        .footer {
            background-color: #f8fafc;
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid;
        }
        
        .status-draft {
            background-color: #f1f5f9;
            color: #64748b;
            border-color: #cbd5e1;
        }
        
        .status-approved {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }
        
        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        
        .notes-section {
            margin-top: 15px;
            padding: 12px;
            background-color: #f8fafc;
            border-left: 4px solid #c2410c;
            border-radius: 4px;
        }
        
        .notes-section strong {
            color: #374151;
        }
        
        .notes-section p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 12px;
        }
        
        .print-date {
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="payslip-container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">HRM Laos Management</div>
            <div class="payslip-title">Employee Payslip</div>
        </div>
        
        <!-- Employee & Period Info -->
        <div class="payslip-info">
            <div class="info-section">
                <div class="info-title">Employee Information</div>
                <div class="info-item-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</div>
                </div>
                <div class="info-item-row">
                    <div class="info-label">Employee ID:</div>
                    <div class="info-value">{{ $payroll->employee->employee_id }}</div>
                </div>
                <div class="info-item-row">
                    <div class="info-label">Job Title:</div>
                    <div class="info-value">{{ $payroll->employee->job_title ?? 'N/A' }}</div>
                </div>
                <div class="info-item-row">
                    <div class="info-label">Department:</div>
                    <div class="info-value">{{ $payroll->employee->department->name ?? 'N/A' }}</div>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-title">Pay Period</div>
                <div class="info-item-row">
                    <div class="info-label">Period:</div>
                    <div class="info-value">{{ $payroll->pay_period_start->format('M d') }} - {{ $payroll->pay_period_end->format('M d, Y') }}</div>
                </div>
                <div class="info-item-row">
                    <div class="info-label">Payment Method:</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $payroll->payment_method)) }}</div>
                </div>
                <div class="info-item-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="status-badge status-{{ $payroll->status }}">{{ ucfirst($payroll->status) }}</span>
                    </div>
                </div>
                @if($payroll->payment_date)
                <div class="info-item-row">
                    <div class="info-label">Payment Date:</div>
                    <div class="info-value">{{ $payroll->payment_date->format('M d, Y') }}</div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Salary Details -->
        <div class="salary-details">
            <table class="salary-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="amount">Amount (₭)</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Earnings -->
                    <tr>
                        <td><strong>EARNINGS</strong></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="amount positive">{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    @if($payroll->overtime_amount > 0)
                    <tr>
                        <td>Overtime Amount</td>
                        <td class="amount positive">{{ number_format($payroll->overtime_amount, 2) }}</td>
                    </tr>
                    @endif
                    @if($payroll->bonus_amount > 0)
                    <tr>
                        <td>Bonus Amount</td>
                        <td class="amount positive">{{ number_format($payroll->bonus_amount, 2) }}</td>
                    </tr>
                    @endif
                    @if($payroll->allowances > 0)
                    <tr>
                        <td>Allowances</td>
                        <td class="amount positive">{{ number_format($payroll->allowances, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>GROSS PAY</strong></td>
                        <td class="amount positive"><strong>{{ number_format($payroll->gross_salary, 2) }}</strong></td>
                    </tr>
                    
                    <!-- Deductions -->
                    @if($payroll->total_deductions > 0)
                    <tr>
                        <td><strong>DEDUCTIONS</strong></td>
                        <td></td>
                    </tr>
                    @if($payroll->tax_deduction > 0)
                    <tr>
                        <td>Tax Deduction</td>
                        <td class="amount negative">{{ number_format($payroll->tax_deduction, 2) }}</td>
                    </tr>
                    @endif
                    @if($payroll->social_security_deduction > 0)
                    <tr>
                        <td>Social Security</td>
                        <td class="amount negative">{{ number_format($payroll->social_security_deduction, 2) }}</td>
                    </tr>
                    @endif
                    @if($payroll->other_deductions > 0)
                    <tr>
                        <td>Other Deductions</td>
                        <td class="amount negative">{{ number_format($payroll->other_deductions, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>TOTAL DEDUCTIONS</strong></td>
                        <td class="amount negative"><strong>{{ number_format($payroll->total_deductions, 2) }}</strong></td>
                    </tr>
                    @endif
                    
                    <!-- Net Pay -->
                    <tr class="net-pay">
                        <td><strong>NET PAY</strong></td>
                        <td class="amount"><strong>{{ number_format($payroll->net_salary, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
            
            @if($payroll->notes)
            <div class="notes-section">
                <strong>Notes:</strong>
                <p>{{ $payroll->notes }}</p>
            </div>
            @endif
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div>
                @if($payroll->processedBy)
                Processed by: {{ $payroll->processedBy->name }}
                @endif
                
                @if($payroll->approvedBy)
                | Approved by: {{ $payroll->approvedBy->name }}
                @if($payroll->approved_at)
                on {{ $payroll->approved_at->format('M d, Y H:i') }}
                @endif
                @endif
            </div>
            
            <div class="print-date">
                Generated on {{ now()->format('F d, Y \a\t H:i') }}
            </div>
        </div>
    </div>
</body>
</html>