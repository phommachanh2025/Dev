<?php $__env->startSection('title', 'Attendance Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-clock-history mr-3"></i><?php echo e(t('Attendance Dashboard')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Deep analysis of attendance patterns and behaviors')); ?>

                </p>
            </div>
        </div>

        <!-- Simple KPI Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Employees -->
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-people text-primary-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Total Employees')); ?></dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($stats['total_employees']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Rate -->
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-percent text-green-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Avg Attendance Rate')); ?></dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($stats['average_attendance_rate']); ?>%</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Late Count -->
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-clock text-yellow-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Total Late This Month')); ?></dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($stats['total_late_count']); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work Hours -->
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-hourglass-split text-purple-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Avg Daily Work Hours')); ?></dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($stats['average_work_hours']); ?>h</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Late Arrivals Chart -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-bar-chart mr-2 text-orange-600"></i><?php echo e(t('Late Arrivals Analysis')); ?>

                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('By Employee')); ?></p>
                </div>
                <div class="p-6">
                    <div class="h-64">
                        <canvas id="lateArrivalsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Work Hours Trend -->
            <div class="bg-white dark:bg-dark-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-graph-up mr-2 text-primary-600"></i><?php echo e(t('Monthly Work Hours Trend')); ?>

                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Last 6 months')); ?></p>
                </div>
                <div class="p-6">
                    <div class="h-64">
                        <canvas id="workHoursTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            // Initialize charts if Chart.js is available
            if (typeof Chart !== 'undefined') {
                // Late Arrivals Chart
                const lateArrivalsCtx = document.getElementById('lateArrivalsChart');
                if (lateArrivalsCtx) {
                    const lateData = <?php echo json_encode($lateArrivalsData); ?>;

                    new Chart(lateArrivalsCtx, {
                        type: 'bar',
                        data: {
                            labels: lateData.map(item => item.name),
                            datasets: [{
                                label: 'Late Count',
                                data: lateData.map(item => item.late_count),
                                backgroundColor: 'rgba(249, 115, 22, 0.8)',
                                borderColor: 'rgb(249, 115, 22)',
                                borderWidth: 2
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
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }

                // Work Hours Trend Chart
                const workHoursTrendCtx = document.getElementById('workHoursTrendChart');
                if (workHoursTrendCtx) {
                    const monthlyData = <?php echo json_encode($monthlyWorkHours); ?>;

                    new Chart(workHoursTrendCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyData.map(item => item.month),
                            datasets: [{
                                label: 'Total Hours',
                                data: monthlyData.map(item => item.total_hours),
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.3,
                                fill: true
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
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/attendance/dashboard.blade.php ENDPATH**/ ?>