<?php $__env->startSection('title', t('Manage work') . ' - ' . $project->name . ' - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-kanban mr-3"></i><?php echo e(t('Manage work')); ?>

                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e($project->name); ?> (<?php echo e($project->project_code); ?>)
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                <a href="<?php echo e(route('projects.show', $project)); ?>"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    <?php echo e(t('Back to Project')); ?>

                </a>
                <button @click="$dispatch('open-task-modal')"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <i class="bi bi-plus-lg mr-2"></i>
                    <?php echo e(t('Add New Task')); ?>

                </button>
            </div>
        </div>

        <!-- Kanban Board -->
        <div
            class="bg-white dark:bg-dark-800 shadow-lg dark:shadow-2xl rounded-xl border border-slate-200 dark:border-dark-700 p-6">
            <div class="flex gap-4 overflow-x-auto pb-4" x-data="kanbanBoard()">
                <!-- To Do Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-gray-100 dark:bg-gray-800 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-list-check mr-1"></i>
                                <span class="w-3 h-3 bg-gray-500 rounded-full"></span>
                                <?php echo e(t('To Do')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'todo')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'todo'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- In Progress Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-hourglass-split mr-1"></i>
                                <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                                <?php echo e(t('In Progress')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'in_progress')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'in_progress'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Review Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-purple-50 dark:bg-purple-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-search mr-1"></i>
                                <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                                <?php echo e(t('Review')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'review')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'review'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Testing Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-yellow-50 dark:bg-yellow-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-wrench mr-1"></i>
                                <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                                <?php echo e(t('Testing')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'testing')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'testing'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Completed Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-check-circle-fill mr-1"></i>
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                                <?php echo e(t('Completed')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'completed')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'completed'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Blocked Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-red-50 dark:bg-red-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-slash-circle-fill mr-1"></i>
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                                <?php echo e(t('Blocked')); ?>

                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">(<?php echo e($tasks->where('status', 'blocked')->count()); ?>)</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]">
                            <?php $__currentLoopData = $tasks->where('status', 'blocked'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('projects.tasks.partials.task-card', ['task' => $task], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Task Modal -->
        <div x-data="{ open: false }" @open-task-modal.window="open = true" @close-task-modal.window="open = false"
            x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div @click="open = false" class="fixed inset-0 bg-black opacity-50"></div>

                <div
                    class="relative bg-white dark:bg-dark-800 rounded-xl shadow-xl max-w-2xl w-full border border-slate-200 dark:border-dark-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <i class="bi bi-plus-circle mr-2 text-primary-600 dark:text-primary-400"></i>
                                <?php echo e(t('New Task')); ?>

                            </h3>
                            <button @click="open = false"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <i class="bi bi-x-lg w-5 h-5"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form action="<?php echo e(route('projects.tasks.store', $project)); ?>" method="POST" class="space-y-4">
                            <?php echo csrf_field(); ?>

                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    <?php echo e(t('Job title')); ?> <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    <?php echo e(t('Description')); ?>

                                </label>
                                <textarea name="description" rows="3"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <!-- Status -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Status')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <select name="status" required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                        <option value="todo">To Do</option>
                                        <option value="in_progress">In Progress</option>
                                        <option value="review">Review</option>
                                        <option value="testing">Testing</option>
                                        <option value="completed">Completed</option>
                                        <option value="blocked">Blocked</option>
                                    </select>
                                </div>

                                <!-- Priority -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Priority')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <select name="priority" required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>

                                <!-- Assigned To -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Assigned To')); ?>

                                    </label>
                                    <select name="assigned_to"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                        <option value=""><?php echo e(t('Select Employee')); ?></option>
                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($employee->id); ?>">
                                                <?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <!-- Estimated Hours -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Estimated Hours')); ?>

                                    </label>
                                    <input type="number" name="estimated_hours" min="0" step="0.5"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>

                                <!-- Start Date -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Start date')); ?>

                                    </label>
                                    <input type="date" name="start_date"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>

                                <!-- Due Date -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Due date')); ?>

                                    </label>
                                    <input type="date" name="due_date"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    <?php echo e(t('Notes')); ?>

                                </label>
                                <textarea name="notes" rows="2"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"></textarea>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3 pt-4">
                                <button type="submit"
                                    class="bg-primary-600 hover:bg-primary-500 text-white px-6 py-2 rounded-md font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    <?php echo e(t('Create Task')); ?>

                                </button>
                                <button type="button" @click="open = false"
                                    class="bg-white dark:bg-dark-800 border border-gray-300 dark:border-dark-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-700 px-6 py-2 rounded-md font-medium shadow-sm">
                                    <?php echo e(t('Cancel')); ?>

                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function kanbanBoard() {
            return {
                // Future: Add drag and drop functionality
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/projects/tasks/index.blade.php ENDPATH**/ ?>