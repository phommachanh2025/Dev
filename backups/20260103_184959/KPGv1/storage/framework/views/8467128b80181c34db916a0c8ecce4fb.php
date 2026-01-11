<?php $__env->startSection('title', 'Attendance Reports - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar-check mr-3"></i><?php echo e(t('Attendance Reports & Analytics')); ?>

            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                <?php echo e(t('Comprehensive attendance data analysis and insights')); ?>

            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <!-- Print Dropdown -->
            <div class="relative inline-block text-left">
                <button type="button" onclick="togglePrintDropdown()" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-printer mr-2"></i>
                    <?php echo e(t('Print Report')); ?>

                    <i class="bi bi-chevron-down ml-2"></i>
                </button>
                
                <div id="printDropdown" class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white dark:bg-dark-800 shadow-lg ring-1 ring-black ring-opacity-5 border border-gray-200 dark:border-dark-600">
                    <div class="py-1">
                        <button onclick="printFullReport()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-file-earmark-text mr-3"></i>
                            <?php echo e(t('Print Full Report')); ?>

                        </button>
                        <button onclick="printStatisticsOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-graph-up mr-3"></i>
                            <?php echo e(t('Print Statistics Only')); ?>

                        </button>
                        <button onclick="printAttendanceListOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-calendar-check mr-3"></i>
                            <?php echo e(t('Print Attendance List Only')); ?>

                        </button>
                        <button onclick="printAnalyticsOnly()" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="bi bi-pie-chart mr-3"></i>
                            <?php echo e(t('Print Analytics Only')); ?>

                        </button>
                    </div>
                </div>
            </div>

            <a href="<?php echo e(route('export.attendance')); ?>" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                <i class="bi bi-download mr-2"></i>
                <?php echo e(t('Export Excel')); ?>

            </a>
        </div>
    </div>

    <!-- Key Statistics -->
    <div id="statistics-section" class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-speedometer2 mr-2 text-primary-600 dark:text-primary-400"></i>
                <?php echo e(t('Key Statistics')); ?>

            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                <?php echo e(t('Overview of current attendance metrics')); ?>

            </p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">
                <!-- Total Records -->
                <div class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-primary-500 p-3">
                            <i class="bi bi-calendar-event h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300"><?php echo e(t('Total Records')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-primary-900 dark:text-primary-100"><?php echo e(number_format($stats['total_records'])); ?></p>
                    </dd>
                </div>

                <!-- Present Today -->
                <div class="relative overflow-hidden rounded-lg bg-green-50 dark:bg-green-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-green-500 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-green-600 dark:text-green-300"><?php echo e(t('Present Today')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-green-900 dark:text-green-100"><?php echo e(number_format($stats['present_today'])); ?></p>
                    </dd>
                </div>

                <!-- Late Today -->
                <div class="relative overflow-hidden rounded-lg bg-yellow-50 dark:bg-yellow-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-clock h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-yellow-600 dark:text-yellow-300"><?php echo e(t('Late Today')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-yellow-900 dark:text-yellow-100"><?php echo e(number_format($stats['late_today'])); ?></p>
                    </dd>
                </div>

                <!-- Absent Today -->
                <div class="relative overflow-hidden rounded-lg bg-red-50 dark:bg-red-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-red-500 p-3">
                            <i class="bi bi-x-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-red-600 dark:text-red-300"><?php echo e(t('Absent Today')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-red-900 dark:text-red-100"><?php echo e(number_format($stats['absent_today'])); ?></p>
                    </dd>
                </div>

                <!-- Average Work Hours -->
                <div class="relative overflow-hidden rounded-lg bg-purple-50 dark:bg-purple-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-purple-500 p-3">
                            <i class="bi bi-hourglass-split h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-purple-600 dark:text-purple-300"><?php echo e(t('Avg Work Hours')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-purple-900 dark:text-purple-100"><?php echo e(number_format($stats['average_work_hours'], 1)); ?>h</p>
                    </dd>
                </div>

                <!-- Total Overtime -->
                <div class="relative overflow-hidden rounded-lg bg-indigo-50 dark:bg-indigo-900/20 px-4 py-5 shadow-sm">
                    <dt>
                        <div class="absolute rounded-md bg-indigo-500 p-3">
                            <i class="bi bi-plus-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-indigo-600 dark:text-indigo-300"><?php echo e(t('Total Overtime')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline">
                        <p class="text-2xl font-semibold text-indigo-900 dark:text-indigo-100"><?php echo e(number_format($stats['total_overtime_hours'])); ?>h</p>
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Dashboard -->
    <div id="analytics-section" class="print-section grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Department Attendance -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-building mr-2 text-green-600 dark:text-green-400"></i>
                    <?php echo e(t('Department Attendance')); ?>

                </h3>
            </div>
            <div class="p-6">
                <?php $__currentLoopData = $departmentStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e($dept->department); ?></span>
                        <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($dept->total_attendance); ?> records</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e(($dept->present_count / max($dept->total_attendance, 1)) * 100); ?>%"></div>
                            </div>
                            <span class="text-green-600">Present: <?php echo e($dept->present_count); ?></span>
                        </div>
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-yellow-600 h-2 rounded-full" style="width: <?php echo e(($dept->late_count / max($dept->total_attendance, 1)) * 100); ?>%"></div>
                            </div>
                            <span class="text-yellow-600">Late: <?php echo e($dept->late_count); ?></span>
                        </div>
                        <div class="text-center">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-red-600 h-2 rounded-full" style="width: <?php echo e(($dept->absent_count / max($dept->total_attendance, 1)) * 100); ?>%"></div>
                            </div>
                            <span class="text-red-600">Absent: <?php echo e($dept->absent_count); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Monthly Trend -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-graph-up mr-2 text-primary-600 dark:text-primary-400"></i>
                    <?php echo e(t('Monthly Attendance Trend')); ?>

                </h3>
            </div>
            <div class="p-6">
                <?php $__currentLoopData = $monthlyTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trend): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $trend->month)->format('M Y')); ?></span>
                        <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($trend->total); ?> total</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 flex overflow-hidden">
                        <div class="bg-green-600 h-4" style="width: <?php echo e(($trend->present / max($trend->total, 1)) * 100); ?>%" title="Present: <?php echo e($trend->present); ?>"></div>
                        <div class="bg-yellow-600 h-4" style="width: <?php echo e(($trend->late / max($trend->total, 1)) * 100); ?>%" title="Late: <?php echo e($trend->late); ?>"></div>
                        <div class="bg-red-600 h-4" style="width: <?php echo e(($trend->absent / max($trend->total, 1)) * 100); ?>%" title="Absent: <?php echo e($trend->absent); ?>"></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Top Employees -->
        <div class="lg:col-span-2 bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-trophy mr-2 text-yellow-600 dark:text-yellow-400"></i>
                    <?php echo e(t('Top Employees by Attendance Rate')); ?>

                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <?php $__currentLoopData = $topEmployees->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-dark-700 rounded-lg">
                        <div class="h-12 w-12 mx-auto mb-2">
                            <img class="h-12 w-12 rounded-full" 
                                 src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($employee->first_name . ' ' . $employee->last_name)); ?>&background=10b981&color=fff" 
                                 alt="<?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>">
                        </div>
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            <?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>

                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <?php echo e($employee->job_title); ?>

                        </div>
                        <div class="mt-2">
                            <div class="text-lg font-bold text-green-600 dark:text-green-400">
                                <?php echo e(number_format($employee->attendance_rate, 1)); ?>%
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo e($employee->present_days); ?>/<?php echo e($employee->total_attendance); ?> days
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Filters -->
    <div id="filters-section" class="print-section no-print bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-funnel mr-2 text-indigo-600 dark:text-indigo-400"></i>
                <?php echo e(t('Attendance Filters')); ?>

            </h3>
        </div>
        <div class="p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div>
                    <select name="employee_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Employees')); ?></option>
                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($employee->id); ?>" <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                <?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <select name="department_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Departments')); ?></option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($department->id); ?>" <?php echo e(request('department_id') == $department->id ? 'selected' : ''); ?>>
                                <?php echo e($department->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <input type="date" name="date_from" 
                           value="<?php echo e(request('date_from')); ?>"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>

                <div>
                    <input type="date" name="date_to" 
                           value="<?php echo e(request('date_to')); ?>"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>

                <div>
                    <select name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Status')); ?></option>
                        <option value="present" <?php echo e(request('status') == 'present' ? 'selected' : ''); ?>><?php echo e(t('Present')); ?></option>
                        <option value="late" <?php echo e(request('status') == 'late' ? 'selected' : ''); ?>><?php echo e(t('Late')); ?></option>
                        <option value="absent" <?php echo e(request('status') == 'absent' ? 'selected' : ''); ?>><?php echo e(t('Absent')); ?></option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        <?php echo e(t('Filter')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance List -->
    <div id="attendance-list-section" class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <i class="bi bi-list-ul mr-2 text-gray-600 dark:text-gray-400"></i>
                <?php echo e(t('Attendance Records')); ?> (<?php echo e($attendances->total()); ?> <?php echo e(t('total')); ?>)
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                <thead class="bg-gray-50 dark:bg-dark-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Employee')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Date')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Check In')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Check Out')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Work Hours')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Status')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?php echo e(t('Location')); ?>

                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full" 
                                             src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($attendance->employee->first_name . ' ' . $attendance->employee->last_name)); ?>&background=6366f1&color=fff" 
                                             alt="<?php echo e($attendance->employee->first_name); ?> <?php echo e($attendance->employee->last_name); ?>">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            <?php echo e($attendance->employee->first_name); ?> <?php echo e($attendance->employee->last_name); ?>

                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <?php echo e($attendance->employee->department->name ?? 'No Department'); ?>

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e(\Carbon\Carbon::parse($attendance->attendance_date)->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') : '-'); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i') : '-'); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->total_hours ? number_format($attendance->total_hours, 1) . 'h' : '-'); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($attendance->status === 'present'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($attendance->status === 'late'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 <?php endif; ?>">
                                    <?php echo e(ucfirst($attendance->status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e($attendance->location ?? '-'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-x text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                <?php echo e(t('No attendance records found matching the criteria.')); ?>

                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($attendances->hasPages()): ?>
            <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                <?php echo e($attendances->appends(request()->query())->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* Print Styles */
@media print {
    .print-section {
        display: none !important;
    }
    
    .print-show {
        display: block !important;
    }
    
    .no-print {
        display: none !important;
    }
    
    .md\\:flex.md\\:items-center.md\\:justify-between .mt-4 {
        display: none !important;
    }
    
    table {
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    .space-y-6 > * + * {
        margin-top: 1rem !important;
    }
    
    .print-section {
        page-break-before: auto;
        page-break-after: auto;
        page-break-inside: avoid;
    }
    
    .grid.grid-cols-1.gap-6.lg\\:grid-cols-2 {
        grid-template-columns: 1fr 1fr !important;
        gap: 1rem !important;
    }
    
    .grid.grid-cols-2.gap-5.sm\\:grid-cols-3.lg\\:grid-cols-6 {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 0.5rem !important;
    }
}

/* Dropdown styles */
#printDropdown {
    transition: opacity 0.1s ease-out, transform 0.1s ease-out;
}

#printDropdown.hidden {
    opacity: 0;
    transform: scale(0.95);
    pointer-events: none;
}

#printDropdown:not(.hidden) {
    opacity: 1;
    transform: scale(1);
}
</style>

<script>
// Toggle print dropdown
function togglePrintDropdown() {
    const dropdown = document.getElementById('printDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('printDropdown');
    const button = event.target.closest('button[onclick="togglePrintDropdown()"]');
    
    if (!dropdown.contains(event.target) && !button) {
        dropdown.classList.add('hidden');
    }
});

// Print functions
function printFullReport() {
    const sections = document.querySelectorAll('.print-section');
    sections.forEach(section => {
        section.classList.add('print-show');
    });
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        sections.forEach(section => {
            section.classList.remove('print-show');
        });
    }, 100);
}

function printStatisticsOnly() {
    resetPrintSections();
    document.getElementById('statistics-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function printAttendanceListOnly() {
    resetPrintSections();
    document.getElementById('attendance-list-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function printAnalyticsOnly() {
    resetPrintSections();
    document.getElementById('analytics-section').classList.add('print-show');
    
    document.getElementById('printDropdown').classList.add('hidden');
    window.print();
    
    setTimeout(() => {
        resetPrintSections();
    }, 100);
}

function resetPrintSections() {
    const sections = document.querySelectorAll('.print-section');
    sections.forEach(section => {
        section.classList.remove('print-show');
    });
}

// Handle escape key to close dropdown
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.getElementById('printDropdown').classList.add('hidden');
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/reports/attendance.blade.php ENDPATH**/ ?>