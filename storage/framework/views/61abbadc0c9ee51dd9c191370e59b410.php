<?php $__env->startSection('title', 'Attendance - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <?php echo e(t('Attendance')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Track and manage employee attendance records')); ?>

                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <button onclick="markAttendance()"
                    class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">
                    <i class="bi bi-clock mr-2"></i>
                    <?php echo e(t('Mark Attendance')); ?>

                </button>
                <a href="<?php echo e(route('reports.attendance')); ?>"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <i class="bi bi-file-earmark-text mr-2"></i>
                    <?php echo e(t('Generate Report')); ?>

                </a>
            </div>
        </div>

        <!-- Today's Summary -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Present Today')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($todayStats['present'] ?? 0); ?>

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
                            <i class="bi bi-x-circle text-red-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Absent Today')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($todayStats['absent'] ?? 0); ?>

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
                            <i class="bi bi-clock-history text-yellow-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('Late Arrivals')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($todayStats['late'] ?? 0); ?>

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
                            <i class="bi bi-calendar-event text-primary-400 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                    <?php echo e(t('On Leave')); ?>

                                </dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                    <?php echo e($todayStats['on_leave'] ?? 0); ?>

                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Activity Today -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                <i class="bi bi-clock mr-2"></i>
                <?php echo e(t('Attendance Activity Today')); ?>

            </h3>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <input type="date" name="date" placeholder="Select date"
                        value="<?php echo e(request('date', date('Y-m-d'))); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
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
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Status')); ?></option>
                        <option value="present" <?php echo e(request('status') == 'present' ? 'selected' : ''); ?>><?php echo e(t('Present')); ?>

                        </option>
                        <option value="absent" <?php echo e(request('status') == 'absent' ? 'selected' : ''); ?>><?php echo e(t('Absent')); ?>

                        </option>
                        <option value="late" <?php echo e(request('status') == 'late' ? 'selected' : ''); ?>><?php echo e(t('Late')); ?>

                        </option>
                        <option value="on_leave" <?php echo e(request('status') == 'on_leave' ? 'selected' : ''); ?>>
                            <?php echo e(t('On Leave')); ?></option>
                    </select>
                </div>
                <div>
                    <input type="text" name="search" placeholder="<?php echo e(t('Search employees...')); ?>"
                        value="<?php echo e(request('search')); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        <?php echo e(t('Filter')); ?>

                    </button>
                </div>
            </form>
        </div>

        <!-- Attendance Records -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-journal-text mr-2"></i>
                    <?php echo e(t('Attendance Records')); ?> - <?php echo e(now()->locale('lo')->translatedFormat('l j F Y')); ?>

                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                    <thead class="bg-gray-50 dark:bg-dark-900">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person-lines-fill mr-2"></i>
                                <?php echo e(t('Employee')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                <?php echo e(t('Department')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-box-arrow-in-right mr-2"></i>
                                <?php echo e(t('Check In')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-box-arrow-in-left mr-2"></i>
                                <?php echo e(t('Check Out')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-clock mr-2"></i>
                                <?php echo e(t('Hours Worked')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-flag mr-2"></i>
                                <?php echo e(t('Status')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear mr-2"></i>
                                <?php echo e(t('Actions')); ?>

                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $attendanceRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($record->employee->first_name . ' ' . $record->employee->last_name)); ?>&background=6366f1&color=fff"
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
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($record->employee->department->name ?? t('No Department')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($record->check_in_time ? $record->check_in_time->format('H:i A') : '-'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($record->check_out_time ? $record->check_out_time->format('H:i A') : '-'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php if($record->check_in_time && $record->check_out_time): ?>
                                        <?php echo e($record->check_in_time->diffInHours($record->check_out_time)); ?>h
                                        <?php echo e($record->check_in_time->diffInMinutes($record->check_out_time) % 60); ?>m
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($record->status === 'present'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($record->status === 'late'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php elseif($record->status === 'absent'): ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    <?php else: ?> bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300 <?php endif; ?>">
                                        <?php echo e(t(ucfirst(str_replace('_', ' ', $record->status)))); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <?php if(!$record->check_out_time && $record->check_in_time): ?>
                                            <button onclick="checkOut(<?php echo e($record->id); ?>)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                <i class="bi bi-box-arrow-right"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button onclick="editAttendance(<?php echo e($record->id); ?>)"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7"
                                    class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-clock text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    <?php echo e(t('No attendance records found for this date.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($attendanceRecords->hasPages()): ?>
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    <?php echo e($attendanceRecords->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function markAttendance() {
            window.location.href = '<?php echo e(route('attendance.create')); ?>';
        }

        function checkOut(attendanceId) {
            if (confirm('<?php echo e(t('Mark check-out time for this employee?')); ?>')) {
                fetch(`/attendance/check-out`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            attendance_id: attendanceId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert('<?php echo e(t('Error checking out')); ?>: ' + (data.message || '<?php echo e(t('Unknown error')); ?>'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('<?php echo e(t('Error checking out')); ?>');
                    });
            }
        }

        function editAttendance(attendanceId) {
            window.location.href = `/attendance/${attendanceId}/edit`;
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/attendance/index.blade.php ENDPATH**/ ?>