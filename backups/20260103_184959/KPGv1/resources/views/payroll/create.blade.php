@extends('layouts.app')

@section('title', 'Create Payroll - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                            {{ t('There were errors with your submission:') }}
                        </h3>
                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-cash-stack mr-3"></i>{{ t('Create Payroll') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ t('Create a new payroll record for employee compensation') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('payroll.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Payroll') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('payroll.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Employee Information -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-person-badge mr-2 text-primary-600 dark:text-primary-400"></i>
                        {{ t('Employee Information') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Select employee and pay period details') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Employee') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="employee_id" id="employee_id" required onchange="loadEmployeeSalary(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('employee_id') border-red-500 @enderror">
                                <option value="">{{ t('Select Employee') }}</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" data-salary="{{ $employee->salary_amount }}"
                                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->first_name }} {{ $employee->last_name }} -
                                        {{ $employee->job_title }} ({{ $employee->department->name ?? 'No Department' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pay_period_start"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Pay Period Start') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="pay_period_start" id="pay_period_start" required
                                value="{{ old('pay_period_start', date('Y-m-01')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('pay_period_start') border-red-500 @enderror">
                            @error('pay_period_start')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pay_period_end" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Pay Period End') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="pay_period_end" id="pay_period_end" required
                                value="{{ old('pay_period_end', date('Y-m-t')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('pay_period_end') border-red-500 @enderror">
                            @error('pay_period_end')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Salary Components -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-calculator mr-2 text-green-600 dark:text-green-400"></i>
                        {{ t('Salary Components') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Base salary and additional compensation details') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="basic_salary" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Basic Salary (LAK)') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="basic_salary" id="basic_salary" required step="0.01"
                                min="0" onchange="calculateTotals()" value="{{ old('basic_salary') }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('basic_salary') border-red-500 @enderror">
                            @error('basic_salary')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="overtime_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Overtime Amount (LAK)') }}
                            </label>
                            <input type="number" name="overtime_amount" id="overtime_amount" step="0.01" min="0"
                                onchange="calculateTotals()" value="{{ old('overtime_amount', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('overtime_amount') border-red-500 @enderror">
                            @error('overtime_amount')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bonus_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Bonus Amount (LAK)') }}
                            </label>
                            <input type="number" name="bonus_amount" id="bonus_amount" step="0.01" min="0"
                                onchange="calculateTotals()" value="{{ old('bonus_amount', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('bonus_amount') border-red-500 @enderror">
                            @error('bonus_amount')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="allowances" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Allowances (LAK)') }}
                            </label>
                            <input type="number" name="allowances" id="allowances" step="0.01" min="0"
                                onchange="calculateTotals()" value="{{ old('allowances', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('allowances') border-red-500 @enderror">
                            @error('allowances')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Gross Salary Display -->
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-plus-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-green-800 dark:text-green-200">
                                    {{ t('Gross Salary') }}
                                </h3>
                                <div class="mt-1 text-lg font-bold text-green-900 dark:text-green-100"
                                    id="gross_salary_display">
                                    0 LAK
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deductions -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-dash-circle mr-2 text-red-600 dark:text-red-400"></i>
                        {{ t('Deductions') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Tax and other deduction details') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div>
                            <label for="tax_deduction" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Tax Deduction (LAK)') }}
                            </label>
                            <input type="number" name="tax_deduction" id="tax_deduction" step="0.01" min="0"
                                onchange="calculateTotals()" value="{{ old('tax_deduction', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('tax_deduction') border-red-500 @enderror">
                            @error('tax_deduction')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="social_security_deduction"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Social Security (LAK)') }}
                            </label>
                            <input type="number" name="social_security_deduction" id="social_security_deduction"
                                step="0.01" min="0" onchange="calculateTotals()"
                                value="{{ old('social_security_deduction', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('social_security_deduction') border-red-500 @enderror">
                            @error('social_security_deduction')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="other_deductions"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Other Deductions (LAK)') }}
                            </label>
                            <input type="number" name="other_deductions" id="other_deductions" step="0.01"
                                min="0" onchange="calculateTotals()" value="{{ old('other_deductions', 0) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('other_deductions') border-red-500 @enderror">
                            @error('other_deductions')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Net Salary Display -->
                    <div
                        class="bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-wallet2 text-primary-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-primary-800 dark:text-primary-200">
                                    {{ t('Net Salary (Take Home)') }}
                                </h3>
                                <div class="mt-1 text-xl font-bold text-primary-900 dark:text-primary-100"
                                    id="net_salary_display">
                                    0 LAK
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-credit-card mr-2 text-purple-600 dark:text-purple-400"></i>
                        {{ t('Payment Details') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                        {{ t('Payment method and additional notes') }}
                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="payment_method"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Payment Method') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="payment_method" id="payment_method" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="bank_transfer"
                                    {{ old('payment_method', 'bank_transfer') == 'bank_transfer' ? 'selected' : '' }}>
                                    {{ t('Bank Transfer') }}</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                    {{ t('Cash') }}</option>
                                <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>
                                    {{ t('Check') }}</option>
                            </select>
                            @error('payment_method')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Notes') }}
                        </label>
                        <textarea name="notes" id="notes" rows="3"
                            placeholder="{{ t('Additional notes or comments about this payroll...') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('payroll.index') }}"
                    class="inline-flex justify-center py-3 px-6 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700 transition-colors duration-200">
                    {{ t('Cancel') }}
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                    <i class="bi bi-check-lg mr-2"></i>
                    {{ t('Create Payroll') }}
                </button>
            </div>
        </form>
    </div>

    <script>
        function loadEmployeeSalary(employeeId) {
            if (employeeId) {
                const select = document.getElementById('employee_id');
                const selectedOption = select.options[select.selectedIndex];
                const salary = selectedOption.getAttribute('data-salary');

                if (salary) {
                    document.getElementById('basic_salary').value = salary;
                    calculateTotals();
                }
            }
        }

        function calculateTotals() {
            const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
            const overtimeAmount = parseFloat(document.getElementById('overtime_amount').value) || 0;
            const bonusAmount = parseFloat(document.getElementById('bonus_amount').value) || 0;
            const allowances = parseFloat(document.getElementById('allowances').value) || 0;

            const taxDeduction = parseFloat(document.getElementById('tax_deduction').value) || 0;
            const socialSecurityDeduction = parseFloat(document.getElementById('social_security_deduction').value) || 0;
            const otherDeductions = parseFloat(document.getElementById('other_deductions').value) || 0;

            const grossSalary = basicSalary + overtimeAmount + bonusAmount + allowances;
            const totalDeductions = taxDeduction + socialSecurityDeduction + otherDeductions;
            const netSalary = grossSalary - totalDeductions;

            document.getElementById('gross_salary_display').textContent = new Intl.NumberFormat('en-US').format(
                grossSalary) + ' LAK';
            document.getElementById('net_salary_display').textContent = new Intl.NumberFormat('en-US').format(netSalary) +
                ' LAK';
        }

        // Auto-calculate deductions based on salary
        function autoCalculateDeductions() {
            const grossSalary = parseFloat(document.getElementById('basic_salary').value) || 0;

            if (grossSalary > 0) {
                // Calculate tax (simplified - 5% for income tax)
                const taxDeduction = grossSalary * 0.05;
                document.getElementById('tax_deduction').value = taxDeduction.toFixed(2);

                // Calculate social security (4.5% employee contribution)
                const socialSecurity = grossSalary * 0.045;
                document.getElementById('social_security_deduction').value = socialSecurity.toFixed(2);

                calculateTotals();
            }
        }

        // Add event listener to basic salary field
        document.getElementById('basic_salary').addEventListener('blur', function() {
            if (this.value && document.getElementById('tax_deduction').value == 0) {
                autoCalculateDeductions();
            }
        });

        // Calculate initial totals on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotals();
        });
    </script>
@endsection
