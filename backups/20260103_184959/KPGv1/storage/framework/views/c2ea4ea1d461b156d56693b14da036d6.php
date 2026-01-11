<?php $__env->startSection('content'); ?>
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <!-- Header -->
        <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <?php if($employee->avatar): ?>
                            <img class="h-20 w-20 rounded-full object-cover" src="<?php echo e(Storage::url($employee->avatar)); ?>"
                                alt="<?php echo e($employee->full_name); ?>">
                        <?php else: ?>
                            <div
                                class="h-20 w-20 rounded-full bg-gradient-to-r from-primary-500 to-purple-600 flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">
                                    <?php echo e(mb_substr($employee->first_name, 0, 1) . mb_substr($employee->last_name, 0, 1)); ?>


                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            <?php echo e($employee->full_name); ?>

                        </h1>
                        <p class="text-lg text-gray-600 dark:text-gray-300"><?php echo e($employee->job_title); ?></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo e(t('Employee Code')); ?>: <?php echo e($employee->employee_code); ?>

                        </p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    <?php if($employee->status === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    <?php elseif($employee->status === 'inactive'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 <?php endif; ?>">
                        <?php echo e(ucfirst($employee->status)); ?>

                    </span>

                    <a href="<?php echo e(route('employees.edit', $employee)); ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        <?php echo e(t('Edit')); ?>

                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs and Content -->
        <div x-data="{ activeTab: 'overview' }">
            <div class="border-b border-gray-200 dark:border-dark-700">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button @click="activeTab = 'overview'"
                        :class="activeTab === 'overview' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Overview')); ?>

                    </button>
                    <button @click="activeTab = 'personal'"
                        :class="activeTab === 'personal' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Personal Info')); ?>

                    </button>
                    <button @click="activeTab = 'employment'"
                        :class="activeTab === 'employment' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Employment')); ?>

                    </button>
                    <button @click="activeTab = 'attendance'"
                        :class="activeTab === 'attendance' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Attendance')); ?>

                    </button>
                    <button @click="activeTab = 'leaves'"
                        :class="activeTab === 'leaves' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Leave Requests')); ?>

                    </button>
                    <button @click="activeTab = 'financial'"
                        :class="activeTab === 'financial' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' :
                            'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        <?php echo e(t('Financial')); ?>

                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div x-show="activeTab === 'overview'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Quick Stats -->
                        <div
                            class="bg-gradient-to-r from-primary-50 to-indigo-50 dark:from-primary-900/20 dark:to-indigo-900/20 rounded-lg p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-calendar-check text-2xl text-primary-600 dark:text-primary-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                        <?php echo e(t('Years of Service')); ?></p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                        <?php echo e($employee->work_experience); ?>


                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-lg p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-building text-2xl text-green-600 dark:text-green-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Department')); ?>

                                    </p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <?php echo e($employee->department->name ?? t('Not Assigned')); ?>

                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-lg p-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-person-badge text-2xl text-purple-600 dark:text-purple-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Reports To')); ?>

                                    </p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <?php echo e($employee->manager->full_name ?? t('No Manager')); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-gray-50 dark:bg-dark-700 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4"><?php echo e(t('Recent Activity')); ?></h3>
                        <div class="space-y-3">
                            <?php if($employee->attendance->count() > 0): ?>
                                <?php $__currentLoopData = $employee->attendance->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between py-2">
                                        <div class="flex items-center">
                                            <i class="bi bi-clock text-gray-400 mr-3"></i>
                                            <span class="text-sm text-gray-600 dark:text-gray-300">
                                                <?php echo e(t('Attendance')); ?> -
                                                <?php echo e(\Carbon\Carbon::parse($attendance->attendance_date)->format('M d, Y')); ?>

                                            </span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                                            <?php echo e(ucfirst($attendance->status)); ?>

                                        </span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('No recent activity')); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Personal Info Tab -->
                <div x-show="activeTab === 'personal'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Full Name')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->full_name); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Email')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->email ?: t('Not provided')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Phone')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->phone); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Date of Birth')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('M d, Y') : t('Not provided')); ?>

                                </p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Gender')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->gender ? ucfirst($employee->gender) : t('Not provided')); ?></p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Address')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->address); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Province')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->province); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('National ID')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->national_id ?: t('Not provided')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Marital Status')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->marital_status ? ucfirst($employee->marital_status) : t('Not provided')); ?>

                                </p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('District')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->district ?: t('Not provided')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Passport Number')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->passport_number ?: t('Not provided')); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <?php if($employee->emergency_contact_name): ?>
                        <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                                <?php echo e(t('Emergency Contact')); ?></h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Name')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e($employee->emergency_contact_name); ?></p>
                                </div>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Phone')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e($employee->emergency_contact_phone); ?></p>
                                </div>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Relationship')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e($employee->emergency_contact_relationship); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Employment Tab -->
                <div x-show="activeTab === 'employment'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Job Title')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->job_title); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Department')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->department->name ?? t('Not assigned')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Manager')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->manager->full_name ?? t('No manager')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Employment Type')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $employee->employment_type))); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Hire Date')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e(\Carbon\Carbon::parse($employee->hire_date)->format('M d, Y')); ?></p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <?php if($employee->salary_amount): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Salary')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e(number_format($employee->salary_amount, 0)); ?>

                                        <?php echo e($employee->salary_currency ?? 'LAK'); ?>

                                    </p>
                                </div>
                            <?php endif; ?>
                            <?php if($employee->probation_end_date): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Probation End Date')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e(\Carbon\Carbon::parse($employee->probation_end_date)->format('M d, Y')); ?></p>
                                </div>
                            <?php endif; ?>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Status')); ?></label>
                                <p class="mt-1">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php if($employee->status === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                <?php elseif($employee->status === 'inactive'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 <?php endif; ?>">
                                        <?php echo e(ucfirst($employee->status)); ?>

                                    </span>
                                </p>
                            </div>
                            <?php if($employee->bank_account_number): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Bank Account')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e($employee->bank_account_number); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if($employee->bank_name): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Bank Name')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->bank_name); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if($employee->tax_id): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Tax ID')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->tax_id); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if($employee->social_security_number): ?>
                                <div>
                                    <label
                                        class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Social Security Number')); ?></label>
                                    <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                        <?php echo e($employee->social_security_number); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <?php if($employee->notes || $employee->termination_date): ?>
                        <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                                <?php echo e(t('Additional Information')); ?></h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <?php if($employee->notes): ?>
                                    <div>
                                        <label
                                            class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Notes')); ?></label>
                                        <p class="mt-1 text-sm text-gray-900 dark:text-white"><?php echo e($employee->notes); ?></p>
                                    </div>
                                <?php endif; ?>
                                <?php if($employee->termination_date): ?>
                                    <div>
                                        <label
                                            class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Termination Date')); ?></label>
                                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                            <?php echo e(\Carbon\Carbon::parse($employee->termination_date)->format('M d, Y')); ?></p>
                                    </div>
                                <?php endif; ?>
                                <?php if($employee->termination_reason): ?>
                                    <div>
                                        <label
                                            class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Termination Reason')); ?></label>
                                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                            <?php echo e($employee->termination_reason); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Direct Reports -->
                    <?php if($employee->subordinates->count() > 0): ?>
                        <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4"><?php echo e(t('Direct Reports')); ?>

                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php $__currentLoopData = $employee->subordinates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subordinate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center p-3 bg-gray-50 dark:bg-dark-700 rounded-lg">
                                        <div class="flex-shrink-0">
                                            <?php if($subordinate->avatar): ?>
                                                <img class="h-10 w-10 rounded-full object-cover"
                                                    src="<?php echo e(Storage::url($subordinate->avatar)); ?>"
                                                    alt="<?php echo e($subordinate->full_name); ?>">
                                            <?php else: ?>
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gradient-to-r from-primary-500 to-purple-600 flex items-center justify-center">
                                                    <span class="text-sm font-bold text-white">
                                                        <?php echo e(strtoupper(substr($subordinate->first_name, 0, 1) . substr($subordinate->last_name, 0, 1))); ?>

                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                <?php echo e($subordinate->full_name); ?></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                <?php echo e($subordinate->job_title); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Attendance Tab -->
                <div x-show="activeTab === 'attendance'" class="space-y-6">
                    <div class="bg-gray-50 dark:bg-dark-700 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4"><?php echo e(t('Recent Attendance')); ?>

                        </h3>
                        <?php if($employee->attendance->count() > 0): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-600">
                                    <thead>
                                        <tr>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Date')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Check In')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Check Out')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Total Hours')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Status')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-dark-600">
                                        <?php $__currentLoopData = $employee->attendance->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e(\Carbon\Carbon::parse($attendance->attendance_date)->format('M d, Y')); ?>

                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e($attendance->check_in_time ?: '-'); ?>

                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e($attendance->check_out_time ?: '-'); ?>

                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e($attendance->total_hours ? number_format($attendance->total_hours, 1) . 'h' : '-'); ?>

                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            <?php if($attendance->status === 'present'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            <?php elseif($attendance->status === 'late'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                            <?php elseif($attendance->status === 'absent'): ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                            <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 <?php endif; ?>">
                                                        <?php echo e(ucfirst($attendance->status)); ?>

                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('No attendance records found')); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Leave Requests Tab -->
                <div x-show="activeTab === 'leaves'" class="space-y-6">
                    <div class="bg-gray-50 dark:bg-dark-700 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4"><?php echo e(t('Leave Requests')); ?></h3>
                        <?php if($employee->leaveRequests->count() > 0): ?>
                            <div class="space-y-4">
                                <?php $__currentLoopData = $employee->leaveRequests->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div
                                        class="flex items-center justify-between p-4 bg-white dark:bg-dark-800 rounded-lg border border-gray-200 dark:border-dark-600">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                                    <?php echo e($leave->leaveType->name ?? t('Leave Request')); ?>

                                                </h4>
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?php if($leave->status === 'approved'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        <?php elseif($leave->status === 'pending'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 <?php endif; ?>">
                                                    <?php echo e(ucfirst($leave->status)); ?>

                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                                                <?php echo e(\Carbon\Carbon::parse($leave->start_date)->format('M d')); ?> -
                                                <?php echo e(\Carbon\Carbon::parse($leave->end_date)->format('M d, Y')); ?>

                                                (<?php echo e($leave->days_requested); ?> <?php echo e(t('days')); ?>)
                                            </p>
                                            <?php if($leave->reason): ?>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                                    <?php echo e($leave->reason); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('No leave requests found')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Financial Tab -->
                <div x-show="activeTab === 'financial'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Salary Amount')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->salary_amount ? number_format($employee->salary_amount, 0) . ' ' . ($employee->salary_currency ?? 'LAK') : t('Not specified')); ?>

                                </p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Bank Name')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->bank_name ?: t('Not provided')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Bank Account Number')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->bank_account_number ?: t('Not provided')); ?></p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Tax ID')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->tax_id ?: t('Not provided')); ?></p>
                            </div>
                            <div>
                                <label
                                    class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(t('Social Security Number')); ?></label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <?php echo e($employee->social_security_number ?: t('Not provided')); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payroll -->
                    <?php if($employee->payroll->count() > 0): ?>
                        <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4"><?php echo e(t('Recent Payroll')); ?>

                            </h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-600">
                                    <thead>
                                        <tr>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Period')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Basic Salary')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Net Pay')); ?></th>
                                            <th
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                <?php echo e(t('Status')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-dark-600">
                                        <?php $__currentLoopData = $employee->payroll->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payroll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e(\Carbon\Carbon::parse($payroll->pay_period_start)->format('M Y')); ?>

                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e(number_format($payroll->basic_salary, 0)); ?>

                                                    <?php echo e($payroll->currency); ?>

                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                                    <?php echo e(number_format($payroll->net_pay, 0)); ?> <?php echo e($payroll->currency); ?>

                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?php if($payroll->status === 'paid'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        <?php elseif($payroll->status === 'approved'): ?> bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200
                                        <?php else: ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 <?php endif; ?>">
                                                        <?php echo e(ucfirst($payroll->status)); ?>

                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/employees/show.blade.php ENDPATH**/ ?>