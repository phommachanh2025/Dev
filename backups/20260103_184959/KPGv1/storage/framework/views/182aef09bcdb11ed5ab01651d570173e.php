<?php $__env->startSection('title', 'Exit Interviews - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-question-circle mr-2 text-primary-600"></i>
                    <?php echo e(t('Exit Interviews')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Manage exit interviews and feedback from resigning employees')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="<?php echo e(route('resignations.index')); ?>"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    <?php echo e(t('Back to Resignations')); ?>

                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" placeholder="<?php echo e(t('Search employee...')); ?>"
                        value="<?php echo e(request('search')); ?>"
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
                    <select name="overall_experience"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Experiences')); ?></option>
                        <option value="excellent" <?php echo e(request('overall_experience') == 'excellent' ? 'selected' : ''); ?>><?php echo e(t('Excellent')); ?></option>
                        <option value="good" <?php echo e(request('overall_experience') == 'good' ? 'selected' : ''); ?>><?php echo e(t('Good')); ?></option>
                        <option value="average" <?php echo e(request('overall_experience') == 'average' ? 'selected' : ''); ?>><?php echo e(t('Average')); ?></option>
                        <option value="poor" <?php echo e(request('overall_experience') == 'poor' ? 'selected' : ''); ?>><?php echo e(t('Poor')); ?></option>
                    </select>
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

        <!-- Exit Interviews table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <?php echo e(t('Exit Interview List')); ?> (<?php echo e($exitInterviews->total()); ?> <?php echo e(t('total')); ?>)
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Employee')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Department')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Interview Date')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Overall Experience')); ?>

                            </th>
                            <th scope="col" 
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Actions')); ?>

                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $exitInterviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exitInterview): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($exitInterview->resignation?->employee?->first_name . ' ' . $exitInterview->resignation?->employee?->last_name)); ?>&background=ea580c&color=fff"
                                                alt="<?php echo e($exitInterview->resignation?->employee?->first_name); ?> <?php echo e($exitInterview->resignation?->employee?->last_name); ?>">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <?php echo e($exitInterview->resignation?->employee?->first_name); ?> <?php echo e($exitInterview->resignation?->employee?->last_name); ?>

                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo e($exitInterview->resignation?->employee?->email); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($exitInterview->resignation?->employee?->department?->name ?? 'N/A'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($exitInterview->interview_date->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($exitInterview->overall_experience === 'excellent'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($exitInterview->overall_experience === 'good'): ?> bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                                    <?php elseif($exitInterview->overall_experience === 'average'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 <?php endif; ?>">
                                        <?php echo e(ucfirst($exitInterview->overall_experience)); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="<?php echo e(route('exit-interviews.show', $exitInterview)); ?>"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('exit-interviews.edit', $exitInterview)); ?>"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteExitInterview(<?php echo e($exitInterview->id); ?>)"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-question-circle text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    <?php echo e(t('No exit interviews found.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($exitInterviews->hasPages()): ?>
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    <?php echo e($exitInterviews->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteExitInterview(id) {
            if (confirm('Are you sure you want to delete this exit interview?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/exit-interviews/${id}`;
                
                const hiddenMethod = document.createElement('input');
                hiddenMethod.type = 'hidden';
                hiddenMethod.name = '_method';
                hiddenMethod.value = 'DELETE';
                form.appendChild(hiddenMethod);

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '<?php echo e(csrf_token()); ?>';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/exit-interviews/index.blade.php ENDPATH**/ ?>