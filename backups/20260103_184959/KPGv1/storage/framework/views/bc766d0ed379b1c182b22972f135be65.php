<?php $__env->startSection('title', 'Payroll - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <?php echo e(t('Payroll')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Manage employee payroll and salary processing')); ?>

                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <a href="<?php echo e(route('payroll.create')); ?>"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <i class="bi bi-plus-lg mr-2"></i>
                    <?php echo e(t('Process Payroll')); ?>

                </a>
                <button onclick="generatePayslips()"
                    class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                    <i class="bi bi-file-earmark-pdf mr-2"></i>
                    <?php echo e(t('Generate Payslips')); ?>

                </button>
            </div>
        </div>

        <!-- Status Summary -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-4 lg:grid-cols-4 mb-6">
            <div class="bg-gray-50 dark:bg-gray-700 overflow-hidden shadow rounded-lg border-l-4 border-gray-400">
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-file-text text-gray-500 text-xl"></i>
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-600 dark:text-gray-300">
                                    <?php echo e(t('Draft')); ?></dt>
                                <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    <?php echo e(\App\Models\Payroll::where('status', 'draft')->whereMonth('pay_period_start', request('month', date('n')))->whereYear('pay_period_start', request('year', date('Y')))->count()); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 overflow-hidden shadow rounded-lg border-l-4 border-yellow-400">
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-check-circle text-yellow-500 text-xl"></i>
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-yellow-700 dark:text-yellow-300"><?php echo e(t('Approved')); ?>

                                </dt>
                                <dd class="text-lg font-semibold text-yellow-900 dark:text-yellow-100">
                                    <?php echo e(\App\Models\Payroll::where('status', 'approved')->whereMonth('pay_period_start', request('month', date('n')))->whereYear('pay_period_start', request('year', date('Y')))->count()); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 overflow-hidden shadow rounded-lg border-l-4 border-green-400">
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-currency-dollar text-green-500 text-xl"></i>
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-green-700 dark:text-green-300"><?php echo e(t('Paid')); ?></dt>
                                <dd class="text-lg font-semibold text-green-900 dark:text-green-100">
                                    <?php echo e(\App\Models\Payroll::where('status', 'paid')->whereMonth('pay_period_start', request('month', date('n')))->whereYear('pay_period_start', request('year', date('Y')))->count()); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-primary-50 dark:bg-primary-900/20 overflow-hidden shadow rounded-lg border-l-4 border-primary-400">
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-people text-primary-500 text-xl"></i>
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-primary-700 dark:text-primary-300">
                                    <?php echo e(t('Total Records')); ?></dt>
                                <dd class="text-lg font-semibold text-primary-900 dark:text-primary-100">
                                    <?php echo e($payrollRecords->total()); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payroll Summary -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-currency-dollar text-green-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Total Gross Pay')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($summary['total_gross'] ?? 0, 2)); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-arrow-down-circle text-red-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Total Deductions')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($summary['total_deductions'] ?? 0, 2)); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-cash text-primary-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Total Net Pay')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($summary['total_net'] ?? 0, 2)); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-people text-purple-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Employees Paid')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($summary['employees_count'] ?? 0); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workflow Information -->
        <div class="bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-800 rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="bi bi-info-circle text-primary-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-primary-800 dark:text-primary-300">
                        <?php echo e(t('Payroll Approval Workflow')); ?></h3>
                    <div class="mt-2 text-sm text-primary-700 dark:text-primary-400">
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="bi bi-file-text mr-1"></i> <?php echo e(t('1. Draft')); ?>

                                </span>
                            </div>
                            <i class="bi bi-arrow-right text-primary-400"></i>
                            <div class="flex items-center">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="bi bi-check-circle mr-1"></i> <?php echo e(t('2. Approved')); ?>

                                </span>
                            </div>
                            <i class="bi bi-arrow-right text-primary-400"></i>
                            <div class="flex items-center">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                                    <i class="bi bi-currency-dollar mr-1"></i> <?php echo e(t('3. Paid')); ?>

                                </span>
                            </div>
                        </div>
                        <p class="mt-2 text-xs">
                            <?php echo e(t('Only HR Managers and Administrators can approve payroll records. Approved records can then be marked as paid.')); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <select name="month"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600
           rounded-md shadow-sm focus:outline-none
           focus:ring-primary-500 focus:border-primary-500
           dark:bg-dark-800 dark:text-gray-100">>
                        <?php $__currentLoopData = monthNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($value); ?>"
                                <?php echo e(request('month', now()->month) == $value ? 'selected' : ''); ?>>
                                <?php echo e($label); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                </div>
                <div>
                    <select name="year"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600
           rounded-md shadow-sm focus:outline-none
           focus:ring-primary-500 focus:border-primary-500
           dark:bg-dark-800 dark:text-gray-100">

                        <?php
                            $currentYear = now()->year;
                            $selectedYear = request('year', $currentYear);
                        ?>

                        <?php for($year = $currentYear; $year >= $currentYear - 5; $year--): ?>
                            <option value="<?php echo e($year); ?>" <?php echo e($selectedYear == $year ? 'selected' : ''); ?>>
                                <?php echo e($year); ?>

                            </option>
                        <?php endfor; ?>
                    </select>

                </div>
                <div>
                    <select name="department"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Departments')); ?></option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>"
                                <?php echo e(request('department') == $department->id ? 'selected' : ''); ?>>
                                <?php echo e($department->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                        <option value=""><?php echo e(t('All Status')); ?></option>
                        <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>
                            <?php echo e(t('Draft')); ?>

                        </option>
                        <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>
                            <?php echo e(t('Approved')); ?></option>
                        <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>
                            <?php echo e(t('Paid')); ?>

                        </option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                        <i class="bi bi-search mr-2"></i>
                        <?php echo e(t('Filter')); ?>

                    </button>
                </div>
            </form>
        </div>

        <!-- Payroll Records -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <?php echo e(t('Payroll Records')); ?> - <?php echo e(request('month', date('F'))); ?> <?php echo e(request('year', date('Y'))); ?>

                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                    <thead class="bg-gray-50 dark:bg-dark-600">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person-lines-fill mr-1"></i>
                                <?php echo e(t('Employee')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-event mr-1"></i>
                                <?php echo e(t('Pay Period')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-coin mr-1"></i>
                                <?php echo e(t('Basic Salary')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-bar-chart-line-fill mr-1"></i>
                                <?php echo e(t('Gross Pay')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-arrow-down-circle mr-1"></i>
                                <?php echo e(t('Deductions')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-cash-stack mr-1"></i>
                                <?php echo e(t('Net Pay')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-info-circle mr-1"></i>
                                <?php echo e(t('Status')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person-check-fill mr-1"></i>
                                <?php echo e(t('Approved By')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear-fill mr-1"></i>
                                <?php echo e(t('Actions')); ?>

                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $payrollRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($record->employee->first_name . ' ' . $record->employee->last_name)); ?>&background=f97316&color=fff"
                                                alt="<?php echo e($record->employee->first_name); ?> <?php echo e($record->employee->last_name); ?>">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <?php echo e($record->employee->first_name); ?> <?php echo e($record->employee->last_name); ?>

                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo e($record->employee->employee_id); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        <?php echo e($record->pay_period_start->format('M d')); ?> -
                                        <?php echo e($record->pay_period_end->format('M d, Y')); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($record->basic_salary, 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($record->gross_salary, 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($record->total_deductions, 2)); ?>

                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                    ₭<?php echo e(number_format($record->net_salary, 2)); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col space-y-1">
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                        <?php if($record->status === 'draft'): ?> bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300
                                        <?php elseif($record->status === 'approved'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                        <?php elseif($record->status === 'paid'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300 <?php endif; ?>">
                                            <?php if($record->status === 'draft'): ?>
                                                <i class="bi bi-file-text mr-1"></i>
                                            <?php elseif($record->status === 'approved'): ?>
                                                <i class="bi bi-check-circle mr-1"></i>
                                            <?php elseif($record->status === 'paid'): ?>
                                                <i class="bi bi-currency-dollar mr-1"></i>
                                            <?php endif; ?>
                                            <?php echo e(ucfirst(t($record->status))); ?>

                                        </span>
                                        <?php if($record->status === 'draft'): ?>
                                            <span
                                                class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(t('Awaiting approval')); ?></span>
                                        <?php elseif($record->status === 'approved'): ?>
                                            <span
                                                class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(t('Ready for payment')); ?></span>
                                        <?php elseif($record->status === 'paid' && $record->payment_date): ?>
                                            <span
                                                class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($record->payment_date->format('M d, Y')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($record->approved_by): ?>
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 flex-shrink-0">
                                                <img class="h-8 w-8 rounded-full"
                                                    src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($record->approvedBy->full_name)); ?>&background=10b981&color=fff&size=32"
                                                    alt="<?php echo e($record->approvedBy->full_name); ?>">
                                            </div>
                                            <div class="ml-2">
                                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    <?php echo e($record->approvedBy->full_name); ?>

                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    <?php echo e($record->approved_at ? $record->approved_at->format('M d, H:i') : $record->updated_at->format('M d, H:i')); ?>

                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Pending')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="<?php echo e(route('payroll.show', $record)); ?>"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300 p-1 rounded-md hover:bg-primary-50 dark:hover:bg-primary-900/20"
                                            title="<?php echo e(t('View Details')); ?>">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($record->status !== 'paid'): ?>
                                            <a href="<?php echo e(route('payroll.edit', $record)); ?>"
                                                class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 p-1 rounded-md hover:bg-indigo-50 dark:hover:bg-indigo-900/20"
                                                title="<?php echo e(t('Edit')); ?>">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if($record->status === 'draft'): ?>
                                            <?php if(auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager'])): ?>
                                                <button onclick="approvePayroll(<?php echo e($record->id); ?>)"
                                                    class="text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 dark:hover:text-yellow-300 p-1 rounded-md hover:bg-yellow-50 dark:hover:bg-yellow-900/20"
                                                    title="<?php echo e(t('Approve Payroll')); ?>">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if($record->status === 'approved'): ?>
                                            <?php if(auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager'])): ?>
                                                <button onclick="markAsPaid(<?php echo e($record->id); ?>)"
                                                    class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 p-1 rounded-md hover:bg-green-50 dark:hover:bg-green-900/20"
                                                    title="<?php echo e(t('Mark as Paid')); ?>">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <button onclick="downloadPayslip(<?php echo e($record->id); ?>)"
                                            class="text-purple-600 hover:text-purple-900 dark:text-purple-400 dark:hover:text-purple-300 p-1 rounded-md hover:bg-purple-50 dark:hover:bg-purple-900/20"
                                            title="<?php echo e(t('Download Payslip')); ?>">
                                            <i class="bi bi-download"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9"
                                    class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i
                                        class="bi bi-currency-dollar text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    <?php echo e(t('No payroll records found for this period.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($payrollRecords->hasPages()): ?>
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    <?php echo e($payrollRecords->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function approvePayroll(payrollId) {
            if (confirm('<?php echo e(t('Approve this payroll? Employee will be able to receive payment after approval.')); ?>')) {
                fetch(`/payroll/${payrollId}/approve`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            return response.json().then(data => {
                                throw new Error(data.message || '<?php echo e(t('Error approving payroll')); ?>');
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('<?php echo e(t('Error approving payroll')); ?>: ' + error.message);
                    });
            }
        }

        function markAsPaid(payrollId) {
            if (confirm('<?php echo e(t('Mark this payroll as paid? This action cannot be undone.')); ?>')) {
                fetch(`/payroll/${payrollId}/mark-as-paid`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            return response.json().then(data => {
                                throw new Error(data.message || '<?php echo e(t('Error marking as paid')); ?>');
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('<?php echo e(t('Error marking as paid')); ?>: ' + error.message);
                    });
            }
        }

        function downloadPayslip(payrollId) {
            window.open(`/payroll/${payrollId}/payslip`, '_blank');
        }

        function generatePayslips() {
            const month = document.querySelector('select[name="month"]').value;
            const year = document.querySelector('select[name="year"]').value;

            if (confirm(`<?php echo e(t('Generate payslips for all employees for')); ?> ${month}/${year}?`)) {
                window.open(`/payroll/payslips/generate?month=${month}&year=${year}`, '_blank');
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/payroll/index.blade.php ENDPATH**/ ?>