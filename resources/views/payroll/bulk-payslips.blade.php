<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslips - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f1f5f9;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border-radius: 0.5rem;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .page-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .payslip-container {
            max-width: 800px;
            margin: 0 auto 40px auto;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            page-break-after: always;
        }
        
        .payslip-container:last-child {
            page-break-after: auto;
        }
        
        .header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .payslip-title {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .payslip-info {
            display: flex;
            justify-content: space-between;
            padding: 20px 25px;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .info-section {
            flex: 1;
        }
        
        .info-title {
            font-weight: bold;
            color: #475569;
            margin-bottom: 12px;
            font-size: 14px;
            border-bottom: 2px solid #3b82f6;
            display: inline-block;
            padding-bottom: 3px;
        }
        
        .info-item {
            margin-bottom: 6px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }
        
        .info-label {
            color: #64748b;
            font-weight: 500;
        }
        
        .info-value {
            color: #0f172a;
            font-weight: 600;
        }
        
        .salary-details {
            padding: 25px;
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
            font-size: 14px;
        }
        
        .salary-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .amount {
            text-align: right;
            font-weight: 600;
        }
        
        .positive {
            color: #10b981;
        }
        
        .negative {
            color: #ef4444;
        }
        
        .total-row {
            background: #f8fafc;
            font-weight: bold;
            border-top: 2px solid #3b82f6;
        }
        
        .net-pay {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            font-size: 16px;
            font-weight: bold;
        }
        
        .footer {
            background: #f8fafc;
            padding: 15px 25px;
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
        }
        
        .status-draft {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #cbd5e1;
        }
        
        .status-approved {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        
        .status-paid {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            
            .page-header {
                background: #667eea !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .header {
                background: #28a745 !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .net-pay {
                background: #28a745 !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .payslip-container {
                margin-bottom: 30px;
                box-shadow: none;
                border: 2px solid #ddd;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="page-title">HRM Laos Management</div>
        <div class="page-subtitle">Employee Payslips - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</div>
        <div style="font-size: 14px; margin-top: 10px; opacity: 0.8;">
            Total Payslips: {{ $payrollRecords->count() }} | Generated on {{ now()->format('F d, Y \a\t H:i') }}
        </div>
    </div>

    @foreach($payrollRecords as $payroll)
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
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Employee ID:</span>
                    <span class="info-value">{{ $payroll->employee->employee_id }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Job Title:</span>
                    <span class="info-value">{{ $payroll->employee->job_title ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Department:</span>
                    <span class="info-value">{{ $payroll->employee->department->name ?? 'N/A' }}</span>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-title">Pay Period</div>
                <div class="info-item">
                    <span class="info-label">Period:</span>
                    <span class="info-value">{{ $payroll->pay_period_start->format('M d') }} - {{ $payroll->pay_period_end->format('M d, Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value">{{ ucfirst(str_replace('_', ' ', $payroll->payment_method)) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-{{ $payroll->status }}">{{ ucfirst($payroll->status) }}</span>
                </div>
                @if($payroll->payment_date)
                <div class="info-item">
                    <span class="info-label">Payment Date:</span>
                    <span class="info-value">{{ $payroll->payment_date->format('M d, Y') }}</span>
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
            <div style="margin-top: 15px; padding: 12px; background: #f8fafc; border-left: 3px solid #3b82f6; border-radius: 3px;">
                <strong>Notes:</strong>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 13px;">{{ $payroll->notes }}</p>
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
        </div>
    </div>
    @endforeach
</body>
</html>