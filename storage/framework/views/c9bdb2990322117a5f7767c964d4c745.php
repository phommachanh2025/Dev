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
                        <div class="space-y-3 min-h-[200px]" data-status="todo" @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'todo')">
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
                        <div class="space-y-3 min-h-[200px]" data-status="in_progress"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'in_progress')">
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
                        <div class="space-y-3 min-h-[200px]" data-status="review" @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'review')">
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
                        <div class="space-y-3 min-h-[200px]" data-status="testing"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'testing')">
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
                        <div class="space-y-3 min-h-[200px]" data-status="completed"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'completed')">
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
                        <div class="space-y-3 min-h-[200px]" data-status="blocked"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'blocked')">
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

                                        
                                        <option value="todo"><?php echo e(t('To Do')); ?></option>
                                        <option value="in_progress"><?php echo e(t('In Progress')); ?></option>
                                        <option value="review"><?php echo e(t('Review')); ?></option>
                                        <option value="testing"><?php echo e(t('Testing')); ?></option>
                                        <option value="completed"><?php echo e(t('Completed')); ?></option>
                                        <option value="blocked"><?php echo e(t('Blocked')); ?></option>
                                    </select>
                                </div>

                                <!-- Priority -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        <?php echo e(t('Priority')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <select name="priority" required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">

                                        <option value="low"><?php echo e(t('Low')); ?></option>
                                        <option value="medium" selected><?php echo e(t('Medium')); ?></option>
                                        <option value="high"><?php echo e(t('High')); ?></option>
                                        <option value="urgent"><?php echo e(t('Urgent')); ?></option>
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

        <!-- Task Detail Modal -->
        <div x-data="taskDetailModal()" @open-task-detail.window="openModal($event.detail)" x-show="showTaskDetail" x-cloak
            class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
                <div @click="showTaskDetail = false" class="fixed inset-0 bg-black opacity-50"></div>

                <div
                    class="relative bg-white dark:bg-dark-800 rounded-xl shadow-2xl max-w-4xl w-full border border-slate-200 dark:border-dark-700">
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                <i class="bi bi-card-checklist mr-2 text-primary-600 dark:text-primary-400"></i>
                                <span x-text="taskData?.title || '<?php echo e(t('Task Details')); ?>'"></span>
                            </h3>
                            <button @click="showTaskDetail = false"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <i class="bi bi-x-lg w-5 h-5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6" x-show="!loading">
                        <template x-if="taskData">
                            <div class="space-y-6">
                                <!-- Task Info Grid -->
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Status -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Status')); ?>

                                        </label>
                                        <span class="inline-block px-3 py-1 rounded-md text-sm font-medium"
                                            :class="{
                                                'bg-gray-100 text-gray-800': taskData.status === 'todo',
                                                'bg-blue-100 text-blue-800': taskData.status === 'in_progress',
                                                'bg-purple-100 text-purple-800': taskData.status === 'review',
                                                'bg-yellow-100 text-yellow-800': taskData.status === 'testing',
                                                'bg-green-100 text-green-800': taskData.status === 'completed',
                                                'bg-red-100 text-red-800': taskData.status === 'blocked'
                                            }"
                                            x-text="taskData.status?.toUpperCase()"></span>
                                    </div>

                                    <!-- Priority -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Priority')); ?>

                                        </label>
                                        <span class="inline-block px-3 py-1 rounded-md text-sm font-medium"
                                            :class="{
                                                'bg-red-100 text-red-800': taskData.priority === 'urgent',
                                                'bg-orange-100 text-orange-800': taskData.priority === 'high',
                                                'bg-yellow-100 text-yellow-800': taskData.priority === 'medium',
                                                'bg-gray-100 text-gray-800': taskData.priority === 'low'
                                            }"
                                            x-text="taskData.priority?.toUpperCase()"></span>
                                    </div>

                                    <!-- Assigned To -->
                                    <div x-show="taskData.assigned_employee">
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Assigned To')); ?>

                                        </label>
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center text-white text-sm font-medium">
                                                <span x-text="taskData.assigned_employee?.first_name?.charAt(0)"></span>
                                            </div>
                                            <span class="text-gray-700 dark:text-gray-300"
                                                x-text="`${taskData.assigned_employee?.first_name || ''} ${taskData.assigned_employee?.last_name || ''}`"></span>
                                        </div>
                                    </div>

                                    <!-- Progress -->
                                    <div x-show="taskData.progress_percentage > 0">
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Progress')); ?>

                                        </label>
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                                <div class="bg-primary-600 h-2 rounded-full transition-all"
                                                    :style="`width: ${taskData.progress_percentage}%`"></div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"
                                                x-text="`${taskData.progress_percentage}%`"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div x-show="taskData.description">
                                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                                        <?php echo e(t('Description')); ?>

                                    </label>
                                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"
                                        x-text="taskData.description"></p>
                                </div>

                                <!-- Dates -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div x-show="taskData.start_date">
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Start date')); ?>

                                        </label>
                                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                                            <i class="bi bi-calendar-event"></i>
                                            <span x-text="taskData.start_date"></span>
                                        </div>
                                    </div>

                                    <div x-show="taskData.due_date">
                                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            <?php echo e(t('Due date')); ?>

                                        </label>
                                        <div class="flex items-center gap-2"
                                            :class="taskData.is_overdue ? 'text-red-600 dark:text-red-400 font-semibold' :
                                                'text-gray-700 dark:text-gray-300'">
                                            <i class="bi bi-calendar3"></i>
                                            <span x-text="taskData.due_date"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subtasks -->
                                <div x-show="taskData.sub_tasks && taskData.sub_tasks.length > 0">
                                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                                        <?php echo e(t('Subtasks')); ?>

                                        <span class="text-xs"
                                            x-text="`(${taskData.sub_tasks?.filter(st => st.status === 'completed').length || 0}/${taskData.sub_tasks?.length || 0})`"></span>
                                    </label>
                                    <div class="space-y-2">
                                        <template x-for="subtask in taskData.sub_tasks" :key="subtask.id">
                                            <div
                                                class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                                <i class="bi"
                                                    :class="subtask.status === 'completed' ?
                                                        'bi-check-circle-fill text-green-600' :
                                                        'bi-circle text-gray-400'"></i>
                                                <span class="flex-1"
                                                    :class="subtask.status === 'completed' ? 'line-through text-gray-500' :
                                                        'text-gray-700 dark:text-gray-300'"
                                                    x-text="subtask.title"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div x-show="taskData.notes">
                                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                                        <?php echo e(t('Notes')); ?>

                                    </label>
                                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap bg-gray-50 dark:bg-gray-700 p-3 rounded-lg"
                                        x-text="taskData.notes"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Loading State -->
                    <div x-show="loading" class="p-12 text-center">
                        <div
                            class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-primary-600">
                        </div>
                        <p class="mt-4 text-gray-600 dark:text-gray-400"><?php echo e(t('Loading')); ?>...</p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-4 border-t border-slate-200 dark:border-dark-700 flex justify-end gap-3"
                        x-show="!loading">
                        <button @click="showTaskDetail = false"
                            class="px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-700">
                            <?php echo e(t('Close')); ?>

                        </button>
                        <a :href="`<?php echo e(route('projects.tasks.index', $project)); ?>/${taskData?.id}/edit`"
                            class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                            <i class="bi bi-pencil mr-1"></i>
                            <?php echo e(t('Edit')); ?>

                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function kanbanBoard() {
            return {
                draggedTaskId: null,

                handleDragOver(event) {
                    event.preventDefault();
                    event.currentTarget.classList.add('bg-blue-50', 'dark:bg-blue-900/10');
                },

                handleDrop(event, newStatus) {
                    event.preventDefault();
                    event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10');

                    const taskId = event.dataTransfer.getData('text/plain');
                    if (!taskId) return;

                    // Find the task card element
                    const taskCard = document.querySelector(`[data-task-id="${taskId}"]`);
                    const oldStatus = taskCard.dataset.taskStatus;

                    // Don't update if status hasn't changed
                    if (oldStatus === newStatus) return;

                    // Send AJAX request to update task status
                    fetch(`<?php echo e(route('projects.tasks.index', $project)); ?>/${taskId}/status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload page to update counts and positions
                                window.location.reload();
                            } else {
                                alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດສະຖານະ');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດສະຖານະ');
                        });
                }
            }
        }

        // Task Detail Modal Component
        function taskDetailModal() {
            return {
                showTaskDetail: false,
                taskData: null,
                loading: false,

                openModal(detail) {
                    this.showTaskDetail = true;
                    this.taskData = detail;
                    this.loadTaskDetail(detail.taskId);
                },

                loadTaskDetail(taskId) {
                    this.loading = true;

                    fetch(`<?php echo e(route('projects.tasks.index', $project)); ?>/${taskId}`, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.taskData = data.task;
                            } else {
                                alert('ເກີດຂໍ້ຜິດພາດໃນການດຶງຂໍ້ມູນ');
                                this.showTaskDetail = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('ເກີດຂໍ້ຜິດພາດໃນການດຶງຂໍ້ມູນ');
                            this.showTaskDetail = false;
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                }
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/projects/tasks/index.blade.php ENDPATH**/ ?>