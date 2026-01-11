<?php $__env->startSection('title', 'Employee Reports - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-graph-up-arrow mr-3"></i><?php echo e(t('Employee Reports & Analytics')); ?>

                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Comprehensive employee data analysis and insights')); ?>

                </p>
            </div>
            <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
                <!-- Print Dropdown -->
                <div class="relative inline-block text-left">
                    <button type="button" onclick="togglePrintDropdown()"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                        <i class="bi bi-printer mr-2"></i>
                        <?php echo e(t('Print Report')); ?>

                        <i class="bi bi-chevron-down ml-2"></i>
                    </button>

                    <div id="printDropdown"
                        class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white dark:bg-dark-800 shadow-lg ring-1 ring-black ring-opacity-5 border border-gray-200 dark:border-dark-600">
                        <div class="py-1">
                            <button onclick="printFullReport()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-file-earmark-text mr-3"></i>
                                <?php echo e(t('Print Full Report')); ?>

                            </button>
                            <button onclick="printStatisticsOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-graph-up mr-3"></i>
                                <?php echo e(t('Print Statistics Only')); ?>

                            </button>
                            <button onclick="printEmployeeListOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-people mr-3"></i>
                                <?php echo e(t('Print Employee List Only')); ?>

                            </button>
                            <button onclick="printAnalyticsOnly()"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-pie-chart mr-3"></i>
                                <?php echo e(t('Print Analytics Only')); ?>

                            </button>
                        </div>
                    </div>
                </div>

                <!-- Export Dropdown -->
                <div class="relative inline-block text-left">
                    <button type="button" onclick="toggleExportDropdown()"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                        <i class="bi bi-download mr-2"></i>
                        <?php echo e(t('Export Report')); ?>

                        <i class="bi bi-chevron-down ml-2"></i>
                    </button>

                    <div id="exportDropdown"
                        class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white dark:bg-dark-800 shadow-lg ring-1 ring-black ring-opacity-5 border border-gray-200 dark:border-dark-600">
                        <div class="py-1">
                            <a href="<?php echo e(route('export.employees-pdf')); ?><?php echo e(request()->getQueryString() ? '?' . request()->getQueryString() : ''); ?>"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-file-earmark-pdf text-red-600 mr-3"></i>
                                <?php echo e(t('Export as PDF')); ?>

                                <span class="ml-auto text-xs text-gray-500"><?php echo e(t('Detailed')); ?></span>
                            </a>
                            <a href="<?php echo e(route('export.employees-excel')); ?><?php echo e(request()->getQueryString() ? '?' . request()->getQueryString() : ''); ?>"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-file-earmark-excel text-green-600 mr-3"></i>
                                <?php echo e(t('Export as Excel')); ?>

                                <span class="ml-auto text-xs text-gray-500"><?php echo e(t('Comprehensive')); ?></span>
                            </a>
                            <a href="<?php echo e(route('export.employees')); ?><?php echo e(request()->getQueryString() ? '?' . request()->getQueryString() : ''); ?>"
                                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                                <i class="bi bi-file-earmark-text text-primary-600 mr-3"></i>
                                <?php echo e(t('Export as CSV')); ?>

                                <span class="ml-auto text-xs text-gray-500"><?php echo e(t('Basic')); ?></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Statistics -->
        <div id="statistics-section"
            class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-speedometer2 mr-2 text-primary-600 dark:text-primary-400"></i>
                    <?php echo e(t('Key Statistics')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Overview of current employee metrics')); ?>

                </p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-4 lg:grid-cols-7">
                    <!-- Total Employees -->
                    <div
                        class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-primary-500 p-3">
                                <i class="bi bi-people h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300">
                                <?php echo e(t('Total')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-primary-900 dark:text-primary-100">
                                <?php echo e(number_format($stats['total_employees'])); ?></p>
                        </dd>
                    </div>

                    <!-- Active Employees -->
                    <div class="relative overflow-hidden rounded-lg bg-green-50 dark:bg-green-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-green-500 p-3">
                                <i class="bi bi-person-check h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-green-600 dark:text-green-300">
                                <?php echo e(t('Active')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-green-900 dark:text-green-100">
                                <?php echo e(number_format($stats['active_employees'])); ?></p>
                        </dd>
                    </div>

                    <!-- New Hires -->
                    <div class="relative overflow-hidden rounded-lg bg-purple-50 dark:bg-purple-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-purple-500 p-3">
                                <i class="bi bi-person-plus h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-purple-600 dark:text-purple-300">
                                <?php echo e(t('New Hires')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-purple-900 dark:text-purple-100">
                                <?php echo e(number_format($stats['new_hires_this_month'])); ?></p>
                        </dd>
                    </div>

                    <!-- Average Tenure -->
                    <div class="relative overflow-hidden rounded-lg bg-yellow-50 dark:bg-yellow-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-yellow-500 p-3">
                                <i class="bi bi-calendar-range h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-yellow-600 dark:text-yellow-300">
                                <?php echo e(t('Avg Tenure')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-yellow-900 dark:text-yellow-100">
                                <?php echo e($stats['average_tenure_months']); ?>m</p>
                        </dd>
                    </div>

                    <!-- Total Salary Expense -->
                    <div
                        class="relative overflow-hidden rounded-lg bg-primary-50 dark:bg-primary-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-primary-500 p-3">
                                <i class="bi bi-cash-stack h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-primary-600 dark:text-primary-300">
                                <?php echo e(t('Total Salary')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-lg font-semibold text-primary-900 dark:text-primary-100">
                                <?php echo e(number_format($stats['total_salary_expense'])); ?> LAK</p>
                        </dd>
                    </div>

                    <!-- Inactive -->
                    <div class="relative overflow-hidden rounded-lg bg-orange-50 dark:bg-orange-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-orange-500 p-3">
                                <i class="bi bi-person-dash h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-orange-600 dark:text-orange-300">
                                <?php echo e(t('Inactive')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-orange-900 dark:text-orange-100">
                                <?php echo e(number_format($stats['inactive_employees'])); ?></p>
                        </dd>
                    </div>

                    <!-- Terminated -->
                    <div class="relative overflow-hidden rounded-lg bg-red-50 dark:bg-red-900/20 px-4 py-5 shadow-sm">
                        <dt>
                            <div class="absolute rounded-md bg-red-500 p-3">
                                <i class="bi bi-person-x h-6 w-6 text-white"></i>
                            </div>
                            <p class="ml-16 truncate text-sm font-medium text-red-600 dark:text-red-300">
                                <?php echo e(t('Terminated')); ?></p>
                        </dt>
                        <dd class="ml-16 flex items-baseline">
                            <p class="text-2xl font-semibold text-red-900 dark:text-red-100">
                                <?php echo e(number_format($stats['terminated_employees'])); ?></p>
                        </dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Dashboard -->
        <div id="analytics-section" class="print-section grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Department Distribution -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-building mr-2 text-green-600 dark:text-green-400"></i>
                        <?php echo e(t('Department Distribution')); ?>

                    </h3>
                </div>
                <div class="p-6">
                    <?php $__currentLoopData = $departmentStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e($dept->department); ?></span>
                                <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($dept->count); ?>

                                    employees</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full"
                                    style="width: <?php echo e(($dept->count / $stats['active_employees']) * 100); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Job Title Distribution -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-briefcase mr-2 text-primary-600 dark:text-primary-400"></i>
                        <?php echo e(t('Job Title Distribution')); ?>

                    </h3>
                </div>
                <div class="p-6">
                    <?php $__currentLoopData = $jobTitleStats->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-1">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e($job->job_title); ?></span>
                                <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($job->count); ?></span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-primary-600 h-2 rounded-full"
                                    style="width: <?php echo e(($job->count / $stats['active_employees']) * 100); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Salary Analysis -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-cash mr-2 text-purple-600 dark:text-purple-400"></i>
                        <?php echo e(t('Salary Analysis')); ?>

                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Minimum')); ?></p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e(number_format($salaryStats['min_salary'])); ?> LAK</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Maximum')); ?></p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <?php echo e(number_format($salaryStats['max_salary'])); ?> LAK</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Average')); ?></p>
                            <p class="text-lg font-semibold text-primary-600 dark:text-primary-400">
                                <?php echo e(number_format($salaryStats['avg_salary'])); ?> LAK</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(t('Median')); ?></p>
                            <p class="text-lg font-semibold text-green-600 dark:text-green-400">
                                <?php echo e(number_format($salaryStats['median_salary'])); ?> LAK</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Type & Gender -->
            <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-person-badge mr-2 text-orange-600 dark:text-orange-400"></i>
                        <?php echo e(t('Demographics')); ?>

                    </h3>
                </div>
                <div class="p-6">
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3"><?php echo e(t('Employment Type')); ?>

                        </h4>
                        <?php $__currentLoopData = $employmentTypeStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(ucfirst($type->employment_type)); ?></span>
                                <span
                                    class="text-sm font-medium text-gray-900 dark:text-gray-100"><?php echo e($type->count); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            <?php echo e(t('Gender Distribution')); ?></h4>
                        <?php $__currentLoopData = $genderStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gender): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(ucfirst($gender->gender)); ?></span>
                                <span
                                    class="text-sm font-medium text-gray-900 dark:text-gray-100"><?php echo e($gender->count); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Filters -->
        <div id="filters-section"
            class="print-section no-print bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-funnel mr-2 text-primary-600 dark:text-primary-400"></i>
                    <?php echo e(t('Employee Filters')); ?>

                </h3>
            </div>
            <div class="p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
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
                            <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>
                                <?php echo e(t('Active')); ?></option>
                            <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>
                                <?php echo e(t('Inactive')); ?></option>
                            <option value="terminated" <?php echo e(request('status') == 'terminated' ? 'selected' : ''); ?>>
                                <?php echo e(t('Terminated')); ?></option>
                        </select>
                    </div>

                    <div>
                        <select name="employment_type"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All Employment Types')); ?></option>
                            <option value="permanent" <?php echo e(request('employment_type') == 'permanent' ? 'selected' : ''); ?>>
                                <?php echo e(t('Permanent')); ?></option>
                            <option value="contract" <?php echo e(request('employment_type') == 'contract' ? 'selected' : ''); ?>>
                                <?php echo e(t('Contract')); ?></option>
                            <option value="part_time" <?php echo e(request('employment_type') == 'part_time' ? 'selected' : ''); ?>>
                                <?php echo e(t('Part Time')); ?></option>
                            <option value="intern" <?php echo e(request('employment_type') == 'intern' ? 'selected' : ''); ?>>
                                <?php echo e(t('Intern')); ?></option>
                        </select>
                    </div>

                    <div>
                        <input type="text" name="job_title" placeholder="<?php echo e(t('Search Job Title...')); ?>"
                            value="<?php echo e(request('job_title')); ?>"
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
        </div>

        <!-- Employee List -->
        <div id="employee-list-section"
            class="print-section bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-list-ul mr-2 text-gray-600 dark:text-gray-400"></i>
                    <?php echo e(t('Employee List')); ?> (<?php echo e($employees->total()); ?> <?php echo e(t('total')); ?>)
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                    <thead class="bg-gray-50 dark:bg-dark-900">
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
                                <?php echo e(t('Job Title')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Hire Date')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Salary')); ?>

                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <?php echo e(t('Status')); ?>

                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only"><?php echo e(t('Actions')); ?></span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full"
                                                src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($employee->first_name . ' ' . $employee->last_name)); ?>&background=c2410c&color=fff"
                                                alt="<?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>

                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php echo e($employee->employee_code); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($employee->department->name ?? 'No Department'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($employee->job_title); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($employee->hire_date->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e(number_format($employee->salary_amount)); ?> LAK
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($employee->status === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($employee->status === 'inactive'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php else: ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 <?php endif; ?>">
                                        <?php echo e(ucfirst($employee->status)); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="<?php echo e(route('employees.show', $employee)); ?>"
                                        class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7"
                                    class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <i class="bi bi-people text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                    <?php echo e(t('No employees found matching the criteria.')); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($employees->hasPages()): ?>
                <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                    <?php echo e($employees->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        /* Print Styles */
        @media print {

            /* Hide all sections by default when printing */
            .print-section {
                display: none !important;
            }

            /* Show only the sections marked for printing */
            .print-show {
                display: block !important;
            }

            /* Always hide certain elements */
            .no-print {
                display: none !important;
            }

            /* Hide page header actions when printing */
            .md\\:flex.md\\:items-center.md\\:justify-between .mt-4 {
                display: none !important;
            }

            /* Improve table printing */
            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            /* Adjust spacing for print */
            .space-y-6>*+* {
                margin-top: 1rem !important;
            }

            /* Ensure proper page breaks */
            .print-section {
                page-break-before: auto;
                page-break-after: auto;
                page-break-inside: avoid;
            }

            /* Adjust chart containers for print */
            .grid.grid-cols-1.gap-6.lg\\:grid-cols-2 {
                grid-template-columns: 1fr 1fr !important;
                gap: 1rem !important;
            }

            /* Make sure statistics cards print well */
            .grid.grid-cols-2.gap-5.sm\\:grid-cols-4.lg\\:grid-cols-7 {
                grid-template-columns: repeat(4, 1fr) !important;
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
            const exportDropdown = document.getElementById('exportDropdown');
            dropdown.classList.toggle('hidden');
            exportDropdown.classList.add('hidden'); // Close export dropdown
        }

        // Toggle export dropdown
        function toggleExportDropdown() {
            const dropdown = document.getElementById('exportDropdown');
            const printDropdown = document.getElementById('printDropdown');
            dropdown.classList.toggle('hidden');
            printDropdown.classList.add('hidden'); // Close print dropdown
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const printDropdown = document.getElementById('printDropdown');
            const exportDropdown = document.getElementById('exportDropdown');
            const printButton = event.target.closest('button[onclick="togglePrintDropdown()"]');
            const exportButton = event.target.closest('button[onclick="toggleExportDropdown()"]');

            if (!printDropdown.contains(event.target) && !printButton) {
                printDropdown.classList.add('hidden');
            }

            if (!exportDropdown.contains(event.target) && !exportButton) {
                exportDropdown.classList.add('hidden');
            }
        });

        // Print functions
        function printFullReport() {
            // Show all sections
            const sections = document.querySelectorAll('.print-section');
            sections.forEach(section => {
                section.classList.add('print-show');
            });

            // Hide dropdown
            document.getElementById('printDropdown').classList.add('hidden');

            // Print
            window.print();

            // Reset after printing
            setTimeout(() => {
                sections.forEach(section => {
                    section.classList.remove('print-show');
                });
            }, 100);
        }

        function printStatisticsOnly() {
            // Show only statistics section
            resetPrintSections();
            document.getElementById('statistics-section').classList.add('print-show');

            // Hide dropdown and print
            document.getElementById('printDropdown').classList.add('hidden');
            window.print();

            // Reset after printing
            setTimeout(() => {
                resetPrintSections();
            }, 100);
        }

        function printEmployeeListOnly() {
            // Show only employee list section
            resetPrintSections();
            document.getElementById('employee-list-section').classList.add('print-show');

            // Hide dropdown and print
            document.getElementById('printDropdown').classList.add('hidden');
            window.print();

            // Reset after printing
            setTimeout(() => {
                resetPrintSections();
            }, 100);
        }

        function printAnalyticsOnly() {
            // Show only analytics section
            resetPrintSections();
            document.getElementById('analytics-section').classList.add('print-show');

            // Hide dropdown and print
            document.getElementById('printDropdown').classList.add('hidden');
            window.print();

            // Reset after printing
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

        // Handle escape key to close dropdowns
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.getElementById('printDropdown').classList.add('hidden');
                document.getElementById('exportDropdown').classList.add('hidden');
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/reports/employees.blade.php ENDPATH**/ ?>