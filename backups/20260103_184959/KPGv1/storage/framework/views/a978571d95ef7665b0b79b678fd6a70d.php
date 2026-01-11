<?php $__env->startSection('title', 'Job Applications - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-file-earmark-person-fill mr-2 text-primary-600"></i>
                    <?php echo e(t('Job Applications')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Manage job applications and candidate submissions')); ?>

                </p>
            </div>
        </div>

        <!-- Success Message -->
        <?php if($message = Session::get('success')): ?>
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 dark:text-green-300"><?php echo e($message); ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" placeholder="<?php echo e(t('Search applications...')); ?>"
                        value="<?php echo e(request('search')); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="status"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Status')); ?></option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>><?php echo e(t('Pending')); ?></option>
                        <option value="under_review" <?php echo e(request('status') == 'under_review' ? 'selected' : ''); ?>><?php echo e(t('Under Review')); ?></option>
                        <option value="interview_scheduled" <?php echo e(request('status') == 'interview_scheduled' ? 'selected' : ''); ?>><?php echo e(t('Interview Scheduled')); ?></option>
                        <option value="interviewed" <?php echo e(request('status') == 'interviewed' ? 'selected' : ''); ?>><?php echo e(t('Interviewed')); ?></option>
                        <option value="offered" <?php echo e(request('status') == 'offered' ? 'selected' : ''); ?>><?php echo e(t('Offered')); ?></option>
                        <option value="accepted" <?php echo e(request('status') == 'accepted' ? 'selected' : ''); ?>><?php echo e(t('Accepted')); ?></option>
                        <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>><?php echo e(t('Rejected')); ?></option>
                        <option value="withdrawn" <?php echo e(request('status') == 'withdrawn' ? 'selected' : ''); ?>><?php echo e(t('Withdrawn')); ?></option>
                    </select>
                </div>
                <div>
                    <select name="department"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Departments')); ?></option>
                        <option value="IT" <?php echo e(request('department') == 'IT' ? 'selected' : ''); ?>><?php echo e(t('IT')); ?></option>
                        <option value="Human Resources" <?php echo e(request('department') == 'Human Resources' ? 'selected' : ''); ?>><?php echo e(t('Human Resources')); ?></option>
                        <option value="Sales" <?php echo e(request('department') == 'Sales' ? 'selected' : ''); ?>><?php echo e(t('Sales')); ?></option>
                        <option value="Marketing" <?php echo e(request('department') == 'Marketing' ? 'selected' : ''); ?>><?php echo e(t('Marketing')); ?></option>
                        <option value="Operations" <?php echo e(request('department') == 'Operations' ? 'selected' : ''); ?>><?php echo e(t('Operations')); ?></option>
                        <option value="Finance" <?php echo e(request('department') == 'Finance' ? 'selected' : ''); ?>><?php echo e(t('Finance')); ?></option>
                        <option value="Business" <?php echo e(request('department') == 'Business' ? 'selected' : ''); ?>><?php echo e(t('Business')); ?></option>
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

        <!-- Job Applications table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <?php echo e(t('Application List')); ?> (<?php echo e($applications->total()); ?> <?php echo e(t('total')); ?>)
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person mr-2"></i>
                                <?php echo e(t('Candidate')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-briefcase mr-2"></i>
                                <?php echo e(t('Job Position')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                <?php echo e(t('Department')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-info-circle mr-2"></i>
                                <?php echo e(t('Status')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-event mr-2"></i>
                                <?php echo e(t('Applied Date')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-calendar-check mr-2"></i>
                                <?php echo e(t('Interview Date')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear-fill mr-2"></i>
                                <?php echo e(t('Actions')); ?>

                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($application->candidate->first_name . ' ' . $application->candidate->last_name)); ?>&background=6366f1&color=fff"
                                                alt="<?php echo e($application->candidate->first_name); ?> <?php echo e($application->candidate->last_name); ?>">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <?php echo e($application->candidate->first_name); ?> <?php echo e($application->candidate->last_name); ?>

                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo e($application->candidate->email); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        <?php echo e($application->jobPosting->title); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($application->jobPosting->department); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($application->status === 'pending'): ?> bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300
                                    <?php elseif($application->status === 'under_review'): ?> bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                                    <?php elseif($application->status === 'interview_scheduled'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php elseif($application->status === 'interviewed'): ?> bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300
                                    <?php elseif($application->status === 'offered'): ?> bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300
                                    <?php elseif($application->status === 'accepted'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($application->status === 'rejected'): ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    <?php else: ?> bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300 <?php endif; ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $application->status))); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($application->applied_date->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php if($application->interview_date): ?>
                                        <?php echo e($application->interview_date->format('M d, Y')); ?>

                                    <?php else: ?>
                                        <em class="text-gray-500 dark:text-gray-400">-</em>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="<?php echo e(route('job-applications.show', $application)); ?>"
                                            class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                            title="<?php echo e(t('View')); ?>">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $application)): ?>
                                            <a href="<?php echo e(route('job-applications.edit', $application)); ?>"
                                                class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300"
                                                title="<?php echo e(t('Edit')); ?>">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $application)): ?>
                                            <button onclick="deleteApplication(<?php echo e($application->id); ?>)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                                title="<?php echo e(t('Delete')); ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-file-earmark-person text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    <?php echo e(t('No job applications found.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($applications->hasPages()): ?>
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    <?php echo e($applications->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteApplication(id) {
            if (confirm('<?php echo e(t("Are you sure you want to delete this job application?")); ?>')) {
                fetch(`/job-applications/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert(data.message || '<?php echo e(t("Failed to delete job application")); ?>');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('<?php echo e(t("An error occurred while deleting the job application")); ?>');
                    });
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/job-applications/index.blade.php ENDPATH**/ ?>