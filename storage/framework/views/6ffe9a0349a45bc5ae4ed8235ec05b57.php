<div
    class="bg-white dark:bg-gray-700 rounded-lg p-4 shadow-sm hover:shadow-md transition-shadow cursor-pointer border border-gray-200 dark:border-gray-600">
    <!-- Priority & Task Code -->
    <div class="flex items-center justify-between mb-2">
        <span
            class="text-xs font-medium px-2 py-1 rounded
            <?php if($task->priority === 'urgent'): ?> bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
            <?php elseif($task->priority === 'high'): ?> bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400
            <?php elseif($task->priority === 'medium'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
            <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400 <?php endif; ?>">
            <?php echo e(strtoupper($task->priority)); ?>

        </span>
        <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($task->task_code); ?></span>
    </div>

    <!-- Task Title -->
    <h4 class="font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
        <?php echo e($task->title); ?>

    </h4>

    <!-- Description (if exists) -->
    <?php if($task->description): ?>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
            <?php echo e($task->description); ?>

        </p>
    <?php endif; ?>

    <!-- Assigned Employee -->
    <?php if($task->assignedEmployee): ?>
        <div class="flex items-center gap-2 mb-3">
            <div
                class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-medium shadow-sm">
                
                <?php
                    $firstName = $task->assignedEmployee->first_name;
                    $initial = mb_strtoupper(mb_substr($firstName, 0, 1, 'UTF-8'), 'UTF-8');
                ?>

                <?php echo e($initial); ?>

            </div>
            <span class="text-sm text-gray-700 dark:text-gray-300">
                <?php echo e($task->assignedEmployee->first_name); ?> <?php echo e($task->assignedEmployee->last_name); ?>

            </span>
        </div>
    <?php endif; ?>

    <!-- Progress Bar (if > 0) -->
    <?php if($task->progress_percentage > 0): ?>
        <div class="mb-3">
            <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400 mb-1">
                <span><?php echo e(__('Progress')); ?></span>
                <span><?php echo e($task->progress_percentage); ?>%</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
                <div class="bg-blue-600 h-1.5 rounded-full" style="width: <?php echo e($task->progress_percentage); ?>%"></div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Footer: Due Date & Sub-tasks Count -->
    <div
        class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 pt-3 border-t border-gray-200 dark:border-gray-600">
        <?php if($task->due_date): ?>
            <div class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="<?php echo e($task->isOverdue ? 'text-red-600 dark:text-red-400 font-semibold' : ''); ?>">
                    <?php echo e(\Carbon\Carbon::parse($task->due_date)->format('M d')); ?>

                </span>
            </div>
        <?php else: ?>
            <div></div>
        <?php endif; ?>

        <?php if($task->subTasks && $task->subTasks->count() > 0): ?>
            <div class="flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span><?php echo e($task->subTasks->where('status', 'completed')->count()); ?>/<?php echo e($task->subTasks->count()); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions (show on hover) -->
    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600 flex gap-2">
        <a href="<?php echo e(route('projects.show', $task->project_id)); ?>#task-<?php echo e($task->id); ?>"
            class="flex-1 text-center text-xs bg-gray-100 hover:bg-gray-200 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 py-1 rounded transition-colors">
            <?php echo e(__('See details')); ?>

        </a>
        <?php if($task->status !== 'completed'): ?>
            <form action="<?php echo e(route('projects.tasks.complete', [$task->project_id, $task->id])); ?>" method="POST"
                class="flex-1">
                <?php echo csrf_field(); ?>
                <button type="submit"
                    class="w-full text-xs bg-green-100 hover:bg-green-200 dark:bg-green-900/30 dark:hover:bg-green-900/50 text-green-700 dark:text-green-400 py-1 rounded transition-colors">
                    <?php echo e(__('Complete')); ?>

                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/projects/tasks/partials/task-card.blade.php ENDPATH**/ ?>