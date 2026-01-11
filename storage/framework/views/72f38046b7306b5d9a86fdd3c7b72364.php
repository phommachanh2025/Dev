<?php $__env->startSection('title', 'KPG HRM Management'); ?>
<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-speedometer2 mr-2 text-primary-600"></i>
                    <?php echo e(t('dashboard')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-gray-300">
                    <?php echo e(str_replace(':name', auth()->user()->first_name, t('welcome_back'))); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <span class="text-sm text-slate-600 dark:text-gray-300">
                    <i class="bi bi-calendar3 mr-2"></i>
                    <?php echo e(now()->locale('lo')->translatedFormat('l j F Y')); ?>

                </span>
            </div>

        </div>

        <!-- ສ່ວນທີ 1: ສະຖິຕິຫຼັກທີ່ຕ້ອງເບິ່ງທຸກມື້ (At-a-Glance KPIs) -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-speedometer2 mr-2 text-primary-300"></i><?php echo e(t('Key Statistics')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Employees -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-600 p-3">
                            <i class="bi bi-people h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Total Employees')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['total_employees'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('employees.index')); ?>"
                                    class="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- New Hires This Month -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-purple-500 p-3">
                            <i class="bi bi-person-plus h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('New Hires This Month')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['new_hires_this_month'] ?? 0)); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-purple-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('employees.index')); ?>"
                                    class="font-medium text-purple-600 hover:text-purple-500 dark:text-purple-400 dark:hover:text-purple-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Pending Leave Requests -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-calendar-check h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Pending Leave')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['pending_leave_requests'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('leave-requests.index')); ?>"
                                    class="font-medium text-yellow-600 hover:text-yellow-500 dark:text-yellow-400 dark:hover:text-yellow-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Present Today -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-emerald-500 p-3">
                            <i class="bi bi-clock h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Present Today')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['employees_present_today'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-emerald-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('attendance.index')); ?>"
                                    class="font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300"><?php echo e(t('View Attendance')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- ສ່ວນ Alerts: Critical Notifications -->
        <?php if(count($alerts) > 0): ?>
            <div class="mb-8">
                <div
                    class="bg-gradient-to-r from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 rounded-lg shadow-lg dark:shadow-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-500 dark:text-gray-100">
                            <i class="bi bi-exclamation-triangle mr-2 text-orange-600"></i><?php echo e(t('Critical Alerts')); ?>

                        </h3>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                            <?php echo e(count($alerts)); ?> <?php echo e(t('Active Alerts')); ?>

                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div
                                class="flex items-start space-x-3 p-4 rounded-lg border-l-4
                            <?php if($alert['priority'] === 'high'): ?> bg-red-50 dark:bg-red-900/20 border-red-500
                            <?php elseif($alert['priority'] === 'medium'): ?> bg-yellow-50 dark:bg-yellow-900/20 border-yellow-500
                            <?php else: ?> bg-blue-50 dark:bg-blue-900/20 border-blue-500 <?php endif; ?>">

                                <!-- Icon -->
                                <div class="flex-shrink-0 mt-1">
                                    <?php if($alert['type'] === 'contract_expiring'): ?>
                                        <i
                                            class="bi bi-file-earmark-text text-xl
                                        <?php if($alert['priority'] === 'high'): ?> text-red-600 dark:text-red-400
                                        <?php elseif($alert['priority'] === 'medium'): ?> text-yellow-600 dark:text-yellow-400
                                        <?php else: ?> text-blue-600 dark:text-blue-400 <?php endif; ?>"></i>
                                    <?php elseif($alert['type'] === 'probation_ending'): ?>
                                        <i class="bi bi-hourglass-split text-xl text-yellow-600 dark:text-yellow-400"></i>
                                    <?php elseif($alert['type'] === 'review_overdue'): ?>
                                        <i class="bi bi-clipboard-check text-xl text-red-600 dark:text-red-400"></i>
                                    <?php elseif($alert['type'] === 'document_expiring'): ?>
                                        <i class="bi bi-file-earmark-lock text-xl text-yellow-600 dark:text-yellow-400"></i>
                                    <?php elseif($alert['type'] === 'warranty_expiring'): ?>
                                        <i class="bi bi-shield-check text-xl text-blue-600 dark:text-blue-400"></i>
                                    <?php elseif($alert['type'] === 'leave_balance_low'): ?>
                                        <i class="bi bi-calendar-x text-xl text-blue-600 dark:text-blue-400"></i>
                                    <?php elseif($alert['type'] === 'training_due'): ?>
                                        <i class="bi bi-mortarboard text-xl text-yellow-600 dark:text-yellow-400"></i>
                                    <?php endif; ?>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-sm font-semibold text-slate-600 dark:text-gray-100 truncate">
                                            <?php echo e($alert['employee']); ?>

                                        </p>
                                        <span
                                            class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        <?php if($alert['priority'] === 'high'): ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                        <?php elseif($alert['priority'] === 'medium'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        <?php else: ?> bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 <?php endif; ?>">
                                            <?php echo e(t(ucfirst($alert['priority']))); ?>

                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-600 dark:text-gray-300">
                                        <?php echo e($alert['message']); ?>

                                    </p>
                                    <?php if(isset($alert['link'])): ?>
                                        <a href="<?php echo e($alert['link']); ?>"
                                            class="text-xs font-medium
                                        <?php if($alert['priority'] === 'high'): ?> text-red-600 hover:text-red-700 dark:text-red-400
                                        <?php elseif($alert['priority'] === 'medium'): ?> text-yellow-600 hover:text-yellow-700 dark:text-yellow-400
                                        <?php else: ?> text-blue-600 hover:text-blue-700 dark:text-blue-400 <?php endif; ?>">
                                            <?php echo e(t('View Details')); ?> →
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ສ່ວນທີ 2: Workforce Analytics -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-people mr-2 text-blue-600"></i><?php echo e(t('Workforce Analytics')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Turnover Rate This Month -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-orange-500 p-3">
                            <i class="bi bi-graph-down h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Turnover Rate')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['turnover_rate'], 1)); ?>%</p>
                        <div class="absolute inset-x-0 bottom-0 bg-orange-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-orange-600 dark:text-orange-400"><?php echo e(t('This Month')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Employees on Probation -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-blue-500 p-3">
                            <i class="bi bi-hourglass-split h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('On Probation')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['employees_on_probation'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-blue-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('employees.index')); ?>"
                                    class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Pending Performance Reviews -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-indigo-500 p-3">
                            <i class="bi bi-clipboard-check h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Pending Performance Reviews')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['pending_performance_reviews'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-indigo-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('performance-reviews.index')); ?>"
                                    class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Active Recruitments -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-teal-500 p-3">
                            <i class="bi bi-megaphone h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Active Jobs')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['active_recruitments'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-teal-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-teal-600 dark:text-teal-400"><?php echo e(t('Open Positions')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- ສ່ວນທີ 3: Financial KPIs -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-currency-dollar mr-2 text-green-600"></i><?php echo e(t('Financial KPIs')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Payroll This Month -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-500 p-3">
                            <i class="bi bi-cash-stack h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Total Payroll')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['total_payroll_this_month'], 0)); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-green-600 dark:text-green-400"><?php echo e(t('LAK')); ?>

                                    (<?php echo e(t('This Month')); ?>)</span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Pending Payroll Approvals -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-amber-500 p-3">
                            <i class="bi bi-exclamation-triangle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Pending Payroll')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['pending_payroll_approvals'])); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-amber-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-amber-600 dark:text-amber-400"><?php echo e(t('Awaiting Approval')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Average Salary -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-cyan-500 p-3">
                            <i class="bi bi-calculator h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Avg Salary')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['average_salary'], 0)); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-cyan-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-cyan-600 dark:text-cyan-400"><?php echo e(t('LAK')); ?> /
                                    <?php echo e(t('month')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Benefits & Deductions -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-rose-500 p-3">
                            <i class="bi bi-wallet2 h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Net Benefits')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($stats['benefits_deductions']['net'], 0)); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-rose-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-rose-600 dark:text-rose-400"><?php echo e(t('LAK')); ?>

                                    (<?php echo e(t('This Month')); ?>)</span>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- ສ່ວນທີ 4: ພາບລວມການດຳເນີນງານ (Operational Overview) -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-pie-chart mr-2 text-green-600"></i><?php echo e(t('Operational Overview')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Today's Attendance Summary -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                        <i class="bi bi-clock-history mr-2 text-primary-600"></i><?php echo e(t('Today\'s Attendance Summary')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="todaysAttendanceChart"></canvas>
                    </div>
                    <div class="mt-4 flex justify-around text-sm">
                        <div class="text-center">
                            <div class="w-4 h-4 bg-green-500 rounded-full mx-auto mb-1"></div>
                            <span class="text-slate-600 dark:text-gray-300"><?php echo e(t('Present')); ?></span>
                        </div>
                        <div class="text-center">
                            <div class="w-4 h-4 bg-yellow-500 rounded-full mx-auto mb-1"></div>
                            <span class="text-slate-600 dark:text-gray-300"><?php echo e(t('Late')); ?></span>
                        </div>
                        <div class="text-center">
                            <div class="w-4 h-4 bg-red-500 rounded-full mx-auto mb-1"></div>
                            <span class="text-slate-600 dark:text-gray-300"><?php echo e(t('Absent')); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Employees per Department -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                        <i class="bi bi-building mr-2 text-purple-600"></i><?php echo e(t('Employees by Department')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ສ່ວນທີ 3: ແນວໂນ້ມ ແລະ ກິດຈະກຳທີ່ຈະມາເຖິງ (Trends & Upcoming Activities) -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-graph-up mr-2 text-orange-600"></i><?php echo e(t('Trends & Upcoming Activities')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Monthly Leave Trend -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                        <i class="bi bi-graph-up-arrow mr-2 text-primary-600"></i><?php echo e(t('Monthly Leave Trend')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="monthlyLeaveTrendChart"></canvas>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-gray-300 mt-2">
                        <?php echo e(t('Leave requests pattern for current month')); ?></p>
                </div>

                <!-- Upcoming Birthdays & Anniversaries -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100">
                            <i class="bi bi-calendar-heart mr-2 text-pink-600"></i><?php echo e(t('Upcoming Events')); ?>

                        </h4>
                        <span class="text-sm text-slate-600 dark:text-gray-300"><?php echo e(t('Next 7 days')); ?></span>
                    </div>

                    <!-- Birthdays Section -->
                    <div class="mb-6">
                        <h5 class="text-sm font-semibold text-slate-500 dark:text-gray-200 mb-3 flex items-center">
                            <i class="bi bi-gift mr-2 text-pink-500"></i><?php echo e(t('Upcoming Birthdays')); ?>

                        </h5>
                        <div class="space-y-3">
                            <?php if(isset($upcoming_birthdays) && count($upcoming_birthdays) > 0): ?>
                                <?php $__currentLoopData = $upcoming_birthdays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $birthday): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center space-x-3 p-2 rounded-lg bg-pink-50 dark:bg-pink-900/20">
                                        <div class="flex-shrink-0">
                                            <img class="h-8 w-8 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($birthday->first_name . ' ' . $birthday->last_name)); ?>&background=ec4899&color=fff"
                                                alt="<?php echo e($birthday->first_name); ?> <?php echo e($birthday->last_name); ?>">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-slate-500 dark:text-gray-100">
                                                <?php echo e($birthday->first_name); ?> <?php echo e($birthday->last_name); ?></p>
                                            <p class="text-xs text-slate-600 dark:text-gray-300">
                                                <?php echo e($birthday->date_of_birth ? \Carbon\Carbon::parse($birthday->date_of_birth)->format('M d') : ''); ?>

                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-cake text-pink-500"></i>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-sm text-slate-500 dark:text-gray-400 text-center py-4">
                                    <?php echo e(t('No upcoming birthdays')); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Work Anniversaries Section -->
                    <div>
                        <h5 class="text-sm font-semibold text-slate-600 dark:text-gray-200 mb-3 flex items-center">
                            <i class="bi bi-award mr-2 text-primary-500"></i><?php echo e(t('Work Anniversaries')); ?>

                        </h5>
                        <div class="space-y-3">
                            <?php if(isset($upcoming_anniversaries) && count($upcoming_anniversaries) > 0): ?>
                                <?php $__currentLoopData = $upcoming_anniversaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anniversary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div
                                        class="flex items-center space-x-3 p-2 rounded-lg bg-primary-50 dark:bg-primary-900/20">
                                        <div class="flex-shrink-0">
                                            <img class="h-8 w-8 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($anniversary->first_name . ' ' . $anniversary->last_name)); ?>&background=3b82f6&color=fff"
                                                alt="<?php echo e($anniversary->first_name); ?> <?php echo e($anniversary->last_name); ?>">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-slate-500 dark:text-gray-100">
                                                <?php echo e($anniversary->first_name); ?> <?php echo e($anniversary->last_name); ?></p>
                                            <p class="text-xs text-slate-600 dark:text-gray-300">
                                                <?php echo e($anniversary->hire_date ? \Carbon\Carbon::parse($anniversary->hire_date)->diffInYears(now()) : 0); ?>

                                                <?php echo e(t('years of service')); ?>

                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-trophy text-primary-500"></i>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-sm text-slate-500 dark:text-gray-400 text-center py-4">
                                    <?php echo e(t('No upcoming anniversaries')); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ສ່ວນທີ 5: Advanced Analytics -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-bar-chart-line mr-2 text-purple-600"></i><?php echo e(t('Advanced Analytics')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Headcount Trend (6 months) -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-graph-up mr-2 text-blue-600"></i><?php echo e(t('Headcount Trend (6 Months)')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="headcountTrendChart"></canvas>
                    </div>
                </div>

                <!-- Employees by Employment Type -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-pie-chart mr-2 text-green-600"></i><?php echo e(t('Employees by Type')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="employmentTypeChart"></canvas>
                    </div>
                </div>

                <!-- Recruitment Funnel -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-funnel mr-2 text-orange-600"></i><?php echo e(t('Recruitment Funnel')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="recruitmentFunnelChart"></canvas>
                    </div>
                </div>

                <!-- Payroll Breakdown (6 months) -->
                <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                    <h4 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-4">
                        <i class="bi bi-cash-stack mr-2 text-green-600"></i><?php echo e(t('Payroll Breakdown (6 Months)')); ?>

                    </h4>
                    <div class="relative h-64">
                        <canvas id="payrollBreakdownChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ສ່ວນທີ 6: Department Budget Utilization -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-wallet2 mr-2 text-teal-600"></i><?php echo e(t('Department Budget Utilization')); ?>

            </h3>
            <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                <div class="relative h-96">
                    <canvas id="departmentBudgetChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            // Initialize charts if Chart.js is available
            if (typeof Chart !== 'undefined') {
                // Today's Attendance Summary - Doughnut Chart
                const todaysAttendanceCtx = document.getElementById('todaysAttendanceChart');
                if (todaysAttendanceCtx) {
                    const attendanceData = {
                        present: <?php echo e($stats['employees_present_today'] ?? 0); ?>,
                        late: <?php echo e($stats['employees_late_today'] ?? 0); ?>,
                        absent: <?php echo e($stats['employees_absent_today'] ?? 0); ?>

                    };

                    new Chart(todaysAttendanceCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['<?php echo e(t('Present')); ?>', '<?php echo e(t('Late')); ?>', '<?php echo e(t('Absent')); ?>'],
                            datasets: [{
                                data: [attendanceData.present, attendanceData.late, attendanceData.absent],
                                backgroundColor: [
                                    'rgba(34, 197, 94, 0.8)', // Green for Present
                                    'rgba(234, 179, 8, 0.8)', // Yellow for Late
                                    'rgba(239, 68, 68, 0.8)' // Red for Absent
                                ],
                                borderColor: [
                                    'rgb(34, 197, 94)',
                                    'rgb(234, 179, 8)',
                                    'rgb(239, 68, 68)'
                                ],
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = total > 0 ? Math.round((context.raw / total) * 100) :
                                                0;
                                            return context.label + ': ' + context.raw + ' (' + percentage + '%)';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // Employees by Department - Bar Chart
                const departmentCtx = document.getElementById('departmentChart');
                if (departmentCtx) {
                    <?php
                        $defaultDepartmentStats = [['name' => 'HR', 'count' => 8], ['name' => 'IT', 'count' => 12], ['name' => 'Finance', 'count' => 6], ['name' => 'Operations', 'count' => 15]];
                    ?>
                    const departmentData = <?php echo json_encode($departmentStats ?? $defaultDepartmentStats, 15, 512) ?>;

                    new Chart(departmentCtx, {
                        type: 'bar',
                        data: {
                            labels: departmentData.map(dept => dept.name),
                            datasets: [{
                                label: '<?php echo e(t('Employees')); ?>',
                                data: departmentData.map(dept => dept.count),
                                backgroundColor: [
                                    'rgba(99, 102, 241, 0.8)',
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(234, 179, 8, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                    'rgba(168, 85, 247, 0.8)',
                                    'rgba(236, 72, 153, 0.8)'
                                ],
                                borderColor: [
                                    'rgb(99, 102, 241)',
                                    'rgb(34, 197, 94)',
                                    'rgb(234, 179, 8)',
                                    'rgb(239, 68, 68)',
                                    'rgb(168, 85, 247)',
                                    'rgb(236, 72, 153)'
                                ],
                                borderWidth: 2,
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }

                // Monthly Leave Trend - Line Chart
                const monthlyLeaveTrendCtx = document.getElementById('monthlyLeaveTrendChart');
                if (monthlyLeaveTrendCtx) {
                    const currentDate = new Date();
                    const leaveTrendData = <?php echo json_encode($monthlyLeaveTrend, 15, 512) ?>;

                    // ແກ້ໄຂ: ສ້າງຕົວປ່ຽນ labels ຈາກຂໍ້ມູນທີ່ສົ່ງມາ
                    const labels = leaveTrendData.map(item => item.day);
                    const leaveData = leaveTrendData.map(item => item.count);

                    new Chart(monthlyLeaveTrendCtx, {
                        type: 'line',
                        data: {
                            labels: labels, // ດຽວນີ້ labels ມີຄ່າແລ້ວ
                            datasets: [{
                                label: '<?php echo e(__('Leave Requests')); ?>', // ປ່ຽນ t() ເປັນ __()
                                data: leaveData,
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.3,
                                fill: true,
                                pointBackgroundColor: 'rgb(59, 130, 246)',
                                pointBorderColor: 'white',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false,
                                    callbacks: {
                                        title: function(context) {
                                            const day = context[0].label;
                                            const monthName = currentDate.toLocaleDateString(
                                                '<?php echo e(session('locale', 'en')); ?>', {
                                                    month: 'long'
                                                });
                                            return `${monthName} ${day}, ${currentDate.getFullYear()}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)',
                                        maxTicksLimit: 15
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                }
                            },
                            interaction: {
                                mode: 'nearest',
                                axis: 'x',
                                intersect: false
                            }
                        }
                    });
                }

                // Headcount Trend (6 Months) - Line Chart
                const headcountTrendCtx = document.getElementById('headcountTrendChart');
                if (headcountTrendCtx) {
                    const headcountData = <?php echo json_encode($headcountTrend, 15, 512) ?>;

                    new Chart(headcountTrendCtx, {
                        type: 'line',
                        data: {
                            labels: headcountData.map(item => item.month),
                            datasets: [{
                                label: '<?php echo e(t('Employees')); ?>',
                                data: headcountData.map(item => item.count),
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.3,
                                fill: true,
                                pointBackgroundColor: 'rgb(59, 130, 246)',
                                pointBorderColor: 'white',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 5,
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                },
                                x: {
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                }
                            }
                        }
                    });
                }

                // Employees by Employment Type - Doughnut Chart
                const employmentTypeCtx = document.getElementById('employmentTypeChart');
                if (employmentTypeCtx) {
                    const typeData = <?php echo json_encode($employeesByType, 15, 512) ?>;

                    new Chart(employmentTypeCtx, {
                        type: 'doughnut',
                        data: {
                            labels: typeData.map(item => item.type),
                            datasets: [{
                                data: typeData.map(item => item.count),
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(234, 179, 8, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                    'rgba(168, 85, 247, 0.8)'
                                ],
                                borderColor: [
                                    'rgb(59, 130, 246)',
                                    'rgb(34, 197, 94)',
                                    'rgb(234, 179, 8)',
                                    'rgb(239, 68, 68)',
                                    'rgb(168, 85, 247)'
                                ],
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }

                // Recruitment Funnel - Bar Chart
                const recruitmentFunnelCtx = document.getElementById('recruitmentFunnelChart');
                if (recruitmentFunnelCtx) {
                    const funnelData = <?php echo json_encode($recruitmentFunnel, 15, 512) ?>;

                    new Chart(recruitmentFunnelCtx, {
                        type: 'bar',
                        data: {
                            labels: funnelData.map(item => item.stage),
                            datasets: [{
                                label: '<?php echo e(t('Candidates')); ?>',
                                data: funnelData.map(item => item.count),
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(16, 185, 129, 0.8)',
                                    'rgba(245, 158, 11, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                    'rgba(34, 197, 94, 0.8)'
                                ],
                                borderColor: [
                                    'rgb(59, 130, 246)',
                                    'rgb(16, 185, 129)',
                                    'rgb(245, 158, 11)',
                                    'rgb(239, 68, 68)',
                                    'rgb(34, 197, 94)'
                                ],
                                borderWidth: 2,
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'y',
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                },
                                y: {
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }

                // Payroll Breakdown (6 Months) - Stacked Bar Chart
                const payrollBreakdownCtx = document.getElementById('payrollBreakdownChart');
                if (payrollBreakdownCtx) {
                    const payrollData = <?php echo json_encode($payrollBreakdown, 15, 512) ?>;

                    new Chart(payrollBreakdownCtx, {
                        type: 'bar',
                        data: {
                            labels: payrollData.map(item => item.month),
                            datasets: [{
                                label: '<?php echo e(t('Basic Salary')); ?>',
                                data: payrollData.map(item => item.basic),
                                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                borderColor: 'rgb(59, 130, 246)',
                                borderWidth: 1
                            }, {
                                label: '<?php echo e(t('Allowances')); ?>',
                                data: payrollData.map(item => item.allowances),
                                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                                borderColor: 'rgb(34, 197, 94)',
                                borderWidth: 1
                            }, {
                                label: '<?php echo e(t('Deductions')); ?>',
                                data: payrollData.map(item => -Math.abs(item.deductions)),
                                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                borderColor: 'rgb(239, 68, 68)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            },
                            scales: {
                                x: {
                                    stacked: true,
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        display: false
                                    }
                                },
                                y: {
                                    stacked: true,
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)',
                                        callback: function(value) {
                                            return value.toLocaleString();
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                }
                            }
                        }
                    });
                }

                // Department Budget Utilization - Horizontal Bar Chart
                const departmentBudgetCtx = document.getElementById('departmentBudgetChart');
                if (departmentBudgetCtx) {
                    const budgetData = <?php echo json_encode($departmentBudget, 15, 512) ?>;

                    new Chart(departmentBudgetCtx, {
                        type: 'bar',
                        data: {
                            labels: budgetData.map(item => item.department),
                            datasets: [{
                                label: '<?php echo e(t('Budget')); ?>',
                                data: budgetData.map(item => item.budget),
                                backgroundColor: 'rgba(156, 163, 175, 0.3)',
                                borderColor: 'rgb(156, 163, 175)',
                                borderWidth: 1,
                                borderRadius: 4
                            }, {
                                label: '<?php echo e(t('Actual Spend')); ?>',
                                data: budgetData.map(item => item.actual),
                                backgroundColor: budgetData.map(item =>
                                    item.utilization > 100 ? 'rgba(239, 68, 68, 0.8)' :
                                    item.utilization > 90 ? 'rgba(245, 158, 11, 0.8)' :
                                    'rgba(34, 197, 94, 0.8)'
                                ),
                                borderColor: budgetData.map(item =>
                                    item.utilization > 100 ? 'rgb(239, 68, 68)' :
                                    item.utilization > 90 ? 'rgb(245, 158, 11)' :
                                    'rgb(34, 197, 94)'
                                ),
                                borderWidth: 2,
                                borderRadius: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'y',
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                },
                                tooltip: {
                                    callbacks: {
                                        afterLabel: function(context) {
                                            if (context.datasetIndex === 1) {
                                                const index = context.dataIndex;
                                                return '<?php echo e(t('Utilization')); ?>: ' + budgetData[index]
                                                    .utilization + '%';
                                            }
                                            return '';
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)',
                                        callback: function(value) {
                                            return value.toLocaleString();
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(107, 114, 128, 0.1)'
                                    }
                                },
                                y: {
                                    ticks: {
                                        color: 'rgba(107, 114, 128, 0.8)'
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/dashboard/index.blade.php ENDPATH**/ ?>