<?php $__env->startSection('title', t('Projects')); ?>
<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-kanban mr-2 text-primary-600"></i>
                    <?php echo e(t('Project Management')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-gray-300">
                    <?php echo e(t('Manage and track all your projects')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="<?php echo e(route('projects.create')); ?>"
                    class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg"></i>
                    <?php echo e(t('Create New Project')); ?>

                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-graph-up mr-2 text-primary-300"></i><?php echo e(t('Project Statistics')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Projects -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-600 p-3">
                            <i class="bi bi-kanban h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Total Projects')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($projects->total())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span
                                    class="font-medium text-primary-600 dark:text-primary-400"><?php echo e(t('All Projects')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Active Projects -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-600 p-3">
                            <i class="bi bi-play-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Active Projects')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($projects->where('status', 'active')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('projects.index', ['status' => 'active'])); ?>"
                                    class="font-medium text-green-600 hover:text-green-500 dark:text-green-400 dark:hover:text-green-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- On Hold Projects -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-pause-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('On Hold')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($projects->where('status', 'on_hold')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('projects.index', ['status' => 'on_hold'])); ?>"
                                    class="font-medium text-yellow-600 hover:text-yellow-500 dark:text-yellow-400 dark:hover:text-yellow-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Completed Projects -->
                <div
                    class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-purple-600 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Completed')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($projects->where('status', 'completed')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-purple-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('projects.index', ['status' => 'completed'])); ?>"
                                    class="font-medium text-purple-600 hover:text-purple-500 dark:text-purple-400 dark:hover:text-purple-300"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="mb-8">
            <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                    <i class="bi bi-funnel mr-2 text-primary-600"></i><?php echo e(t('Filter Projects')); ?>

                </h4>
                <form method="GET" action="<?php echo e(route('projects.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Search')); ?>

                        </label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="<?php echo e(t('Project name, code, client...')); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Status')); ?>

                        </label>
                        <select name="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($status)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Priority')); ?>

                        </label>
                        <select name="priority"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($priority); ?>"
                                    <?php echo e(request('priority') == $priority ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($priority)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Department')); ?>

                        </label>
                        <select name="department_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>"
                                    <?php echo e(request('department_id') == $dept->id ? 'selected' : ''); ?>>
                                    <?php echo e($dept->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                            <i class="bi bi-search"></i>
                            <?php echo e(t('Search')); ?>

                        </button>
                        <a href="<?php echo e(route('projects.index')); ?>"
                            class="inline-flex items-center gap-2 rounded-md bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 text-sm font-semibold shadow-sm">
                            <i class="bi bi-x-lg"></i>
                            <?php echo e(t('Clear')); ?>

                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Projects Grid -->
        <?php if($projects->count() > 0): ?>
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                    <i class="bi bi-grid mr-2 text-primary-300"></i><?php echo e(t('All Projects')); ?>

                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div
                            class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl hover:shadow-xl transition-shadow overflow-hidden">
                            <!-- Project Header -->
                            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                                        <a href="<?php echo e(route('projects.show', $project)); ?>"
                                            class="hover:text-primary-600 dark:hover:text-primary-400">
                                            <?php echo e($project->name); ?>

                                        </a>
                                    </h3>
                                    <?php if($project->priority === 'urgent'): ?>
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                            <?php echo e(t('URGENT')); ?>

                                        </span>
                                    <?php elseif($project->priority === 'high'): ?>
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                                            <?php echo e(t('HIGH')); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400">
                                    <span class="font-mono"><?php echo e($project->project_code); ?></span>
                                    <span>•</span>
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        <?php if($project->status === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        <?php elseif($project->status === 'completed'): ?> bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                        <?php elseif($project->status === 'on_hold'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 <?php endif; ?>">
                                        <?php echo e(ucfirst($project->status)); ?>

                                    </span>
                                </div>

                                <?php if($project->description): ?>
                                    <p class="text-sm text-slate-600 dark:text-gray-400 mt-2 line-clamp-2">
                                        <?php echo e($project->description); ?>

                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- Progress Bar -->
                            <div class="px-5 py-3 bg-gray-50 dark:bg-dark-700/50">
                                <div class="flex justify-between text-xs text-slate-600 dark:text-gray-400 mb-1">
                                    <span><?php echo e(t('Progress')); ?></span>
                                    <span class="font-semibold"><?php echo e($project->progress_percentage); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                    <div class="bg-primary-600 h-2 rounded-full transition-all"
                                        style="width: <?php echo e($project->progress_percentage); ?>%"></div>
                                </div>
                            </div>

                            <!-- Project Stats -->
                            <div class="p-5 space-y-3">
                                <!-- Dates -->
                                <div class="flex items-center gap-2 text-sm">
                                    <i class="bi bi-calendar3 text-slate-400 dark:text-gray-500"></i>
                                    <span class="text-slate-600 dark:text-gray-400">
                                        <?php echo e($project->start_date->format('d/m/Y')); ?> -
                                        <?php echo e($project->end_date->format('d/m/Y')); ?>

                                    </span>
                                </div>

                                <!-- Budget -->
                                <?php if($project->budget > 0): ?>
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="bi bi-cash-stack text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            <?php echo e(number_format($project->actual_cost)); ?> /
                                            <?php echo e(number_format($project->budget)); ?> LAK
                                            <span
                                                class="text-xs <?php echo e($project->is_over_budget ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'); ?>">
                                                (<?php echo e($project->budget_utilization); ?>%)
                                            </span>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <!-- Team & Tasks -->
                                <div
                                    class="flex items-center justify-between text-sm pt-2 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-people text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            <?php echo e($project->activeTeamMembers->count()); ?> <?php echo e(t('members')); ?>

                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-list-check text-slate-400 dark:text-gray-500"></i>
                                        <span class="text-slate-600 dark:text-gray-400">
                                            <?php echo e($project->completed_tasks_count); ?>/<?php echo e($project->total_tasks_count); ?>

                                            <?php echo e(t('tasks')); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div
                                class="px-5 py-3 bg-gray-50 dark:bg-dark-700/50 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('projects.show', $project)); ?>"
                                        class="flex-1 text-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                        <?php echo e(t('View Details')); ?>

                                    </a>
                                    <a href="<?php echo e(route('projects.edit', $project)); ?>"
                                        class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-slate-700 dark:text-gray-300 px-4 py-2 rounded text-sm font-medium transition-colors">
                                        <?php echo e(t('Edit')); ?>

                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($projects->links()); ?>

                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-lg bg-white dark:bg-dark-800 p-12 text-center shadow-lg dark:shadow-2xl">
                <i class="bi bi-kanban text-6xl text-gray-400 dark:text-gray-500 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-2"><?php echo e(t('No projects found')); ?></h3>
                <p class="text-slate-600 dark:text-gray-400 mb-4">
                    <?php echo e(t('Get started by creating your first project')); ?>

                </p>
                <a href="<?php echo e(route('projects.create')); ?>"
                    class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg"></i>
                    <?php echo e(t('Create New Project')); ?>

                </a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/projects/index.blade.php ENDPATH**/ ?>