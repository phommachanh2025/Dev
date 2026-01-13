<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-4 py-6">
        <!-- Project Header -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <a href="<?php echo e(route('projects.index')); ?>"
                            class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($project->name); ?></h1>
                        <span
                            class="px-3 py-1 rounded text-sm font-medium
                        <?php if($project->status === 'active'): ?> bg-green-100 text-green-800
                        <?php elseif($project->status === 'completed'): ?> bg-purple-100 text-purple-800
                        <?php elseif($project->status === 'on_hold'): ?> bg-yellow-100 text-yellow-800
                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                            <?php echo e(ucfirst($project->status)); ?>

                        </span>
                        <?php if($project->priority === 'urgent'): ?>
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">URGENT</span>
                        <?php elseif($project->priority === 'high'): ?>
                            <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs">HIGH</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-mono"><?php echo e($project->project_code); ?></span>
                        <?php if($project->department): ?>
                            <span>• <?php echo e($project->department->name); ?></span>
                        <?php endif; ?>
                        <?php if($project->client_name): ?>
                            <span>• <?php echo e(__('ລູກຄ້າ')); ?>: <?php echo e($project->client_name); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if($project->description): ?>
                        <p class="text-gray-700 dark:text-gray-300 mt-3"><?php echo e($project->description); ?></p>
                    <?php endif; ?>
                </div>

                <div class="flex gap-2">
                    <a href="<?php echo e(route('projects.edit', $project)); ?>"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <?php echo e(__('ແກ້ໄຂ')); ?>

                    </a>
                    <button onclick="if(confirm('ຕ້ອງການລຶບໂຄງການນີ້?')) document.getElementById('delete-form').submit()"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <?php echo e(__('ລຶບ')); ?>

                    </button>
                    <form id="delete-form" action="<?php echo e(route('projects.destroy', $project)); ?>" method="POST"
                        class="hidden">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mt-4">
                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                    <span class="font-medium"><?php echo e(t('Project progress')); ?></span>
                    <span class="font-semibold"><?php echo e($project->progress_percentage); ?>%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-4 rounded-full transition-all flex items-center justify-end px-2"
                        style="width: <?php echo e($project->progress_percentage); ?>%">
                        <?php if($project->progress_percentage > 10): ?>
                            <span class="text-white text-xs font-semibold"><?php echo e($project->progress_percentage); ?>%</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Tasks -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(t('Work')); ?></p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            <?php echo e($stats['completed_tasks']); ?>/<?php echo e($stats['total_tasks']); ?>

                        </p>
                        <p class="text-xs text-green-600 mt-1">
                            <?php echo e($stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100) : 0); ?>%
                            <?php echo e(__('ສຳເລັດ')); ?>

                        </p>
                    </div>
                    <div class="bg-primary-100 dark:bg-primary-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-primary-600 dark:text-primary-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(t('Team')); ?></p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1"><?php echo e($stats['team_size']); ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?php echo e(t('members')); ?></p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Time Logged -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(t('Time Logged')); ?></p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            <?php echo e(number_format($stats['total_hours_logged'])); ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?php echo e(t('hours')); ?></p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Budget -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(t('Budget')); ?></p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            <?php echo e(number_format($stats['total_expenses'] / 1000000, 1)); ?>M
                        </p>
                        <p class="text-xs <?php echo e($project->is_over_budget ? 'text-red-600' : 'text-green-600'); ?> mt-1">
                            <?php echo e($project->budget > 0 ? round(($stats['total_expenses'] / $project->budget) * 100) : 0); ?>%
                            <?php echo e(t('of')); ?> <?php echo e(number_format($project->budget / 1000000, 1)); ?>M
                        </p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Recent Tasks -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                    <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e(t('Latest work')); ?></h2>
                            <a href="<?php echo e(route('projects.tasks.index', $project)); ?>"
                                class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                <?php echo e(t('View All')); ?> →
                            </a>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php $__empty_1 = true; $__currentLoopData = $project->tasks->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="px-2 py-0.5 rounded text-xs font-medium
                                            <?php if($task->status === 'completed'): ?> bg-green-100 text-green-800
                                            <?php elseif($task->status === 'in_progress'): ?> bg-primary-100 text-primary-800
                                            <?php elseif($task->status === 'blocked'): ?> bg-red-100 text-red-800
                                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                <?php echo e($task->status); ?>

                                            </span>
                                            <?php if($task->priority === 'high' || $task->priority === 'urgent'): ?>
                                                <span class="text-red-500 text-xs">!</span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="font-medium text-gray-900 dark:text-white mt-1"><?php echo e($task->title); ?>

                                        </h3>
                                        <?php if($task->assignedEmployee): ?>
                                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                                <?php echo e(t('Assigned To')); ?>: <?php echo e($task->assignedEmployee->first_name); ?>

                                                <?php echo e($task->assignedEmployee->last_name); ?>

                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($task->due_date): ?>
                                        <div class="text-xs text-gray-500">
                                            <?php echo e($task->due_date->format('d/m/Y')); ?>

                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="p-8 text-center text-gray-500">
                                <?php echo e(t('No tasks found')); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activities / Comments -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm" x-data="commentSection()">
                    <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e(t('Recent Activities')); ?></h2>
                    </div>

                    <div class="p-5 space-y-4">
                        <template x-for="comment in comments" :key="comment.id">
                            <div class="flex gap-3">
                                <div class="flex-shrink-0">
                                    <div
                                        class="w-8 h-8 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-medium text-primary-700 dark:text-primary-300"
                                            x-text="comment.user?.name?.substring(0, 2).toUpperCase()"></span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-sm text-gray-900 dark:text-white"
                                                x-text="comment.user?.name"></span>
                                            <span class="text-xs text-gray-500"
                                                x-text="formatDate(comment.created_at)"></span>
                                        </div>

                                        <!-- Edit/Delete buttons (if owner or admin) -->
                                        <div x-show="canEditComment(comment)" class="flex gap-1">
                                            <button @click="editComment(comment)"
                                                class="text-xs text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button @click="deleteComment(comment.id)"
                                                class="text-xs text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Edit mode -->
                                    <div x-show="editingCommentId === comment.id" class="mt-2">
                                        <textarea x-model="editCommentText"
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white"
                                            rows="3"></textarea>
                                        <div class="flex gap-2 mt-2">
                                            <button @click="updateComment(comment.id)"
                                                class="px-3 py-1 bg-primary-600 hover:bg-primary-700 text-white text-xs rounded-md">
                                                <?php echo e(t('Update')); ?>

                                            </button>
                                            <button @click="cancelEdit()"
                                                class="px-3 py-1 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs rounded-md">
                                                <?php echo e(t('Cancel')); ?>

                                            </button>
                                        </div>
                                    </div>

                                    <!-- View mode -->
                                    <p x-show="editingCommentId !== comment.id"
                                        class="text-sm text-gray-700 dark:text-gray-300 mt-1 whitespace-pre-wrap"
                                        x-text="comment.comment"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Empty state -->
                        <div x-show="comments.length === 0" class="text-center text-gray-500 py-4">
                            <?php echo e(t('No comments found')); ?>

                        </div>
                    </div>

                    <!-- Add Comment Form -->
                    <div class="p-5 border-t border-gray-200 dark:border-gray-700">
                        <form @submit.prevent="submitComment()">
                            <textarea x-model="newComment"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white resize-none"
                                rows="3" placeholder="<?php echo e(t('Add a comment')); ?>..." required></textarea>
                            <div class="flex justify-end mt-3">
                                <button type="submit" :disabled="submitting || !newComment.trim()"
                                    class="px-4 py-2 bg-primary-600 hover:bg-primary-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white text-sm rounded-lg transition-colors flex items-center gap-2">
                                    <i class="bi bi-send" x-show="!submitting"></i>
                                    <span x-show="submitting">
                                        <i class="bi bi-arrow-repeat animate-spin"></i>
                                    </span>
                                    <span
                                        x-text="submitting ? '<?php echo e(t('Submitting')); ?>...' : '<?php echo e(t('Submit Comment')); ?>'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column (1/3) -->
            <div class="space-y-6">
                <!-- Project Info -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4"><?php echo e(t('Project Information')); ?>

                    </h2>

                    <dl class="space-y-3 text-sm">
                        <?php if($project->projectManager): ?>
                            <div>
                                <dt class="text-gray-600 dark:text-gray-400"><?php echo e(t('Project Manager')); ?></dt>
                                <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                    <?php echo e($project->projectManager->first_name); ?> <?php echo e($project->projectManager->last_name); ?>

                                </dd>
                            </div>
                        <?php endif; ?>

                        <div>
                            <dt class="text-gray-600 dark:text-gray-400"><?php echo e(t('Start Date')); ?></dt>
                            <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                <?php echo e($project->start_date->format('d/m/Y')); ?></dd>
                        </div>

                        <div>
                            <dt class="text-gray-600 dark:text-gray-400"><?php echo e(t('End Date')); ?></dt>
                            <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                <?php echo e($project->end_date->format('d/m/Y')); ?></dd>
                        </div>

                        <?php if($project->days_remaining !== null): ?>
                            <div>
                                <dt class="text-gray-600 dark:text-gray-400"><?php echo e(t('Time Remaining')); ?></dt>
                                <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                    <?php
                                        // ປ່ຽນໃຫ້ເປັນຈຳນວນຖ້ວນ (Round to nearest integer)
                                        $days = round($project->days_remaining);
                                    ?>

                                    <?php if($days > 0): ?>
                                        <?php echo e($days); ?> <?php echo e(t('Days')); ?>

                                    <?php elseif($days == 0): ?>
                                        <span class="text-warning-600"><?php echo e(t('Today')); ?></span>
                                    <?php else: ?>
                                        <span class="text-danger-600 font-bold">
                                            <?php echo e(t('Overdue')); ?> <?php echo e(abs($days)); ?> <?php echo e(t('Days')); ?>

                                        </span>
                                    <?php endif; ?>
                                </dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>

                <!-- Team Members -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4"><?php echo e(t('Team Members')); ?></h2>

                    <div class="space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $project->activeTeamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-gray-200">
                                    <span class="text-sm font-medium text-gray-700">
                                        <?php
                                            // ຕັດຕົວອັກສອນທຳອິດຂອງຊື່
                                            $fInitial = $member->first_name
                                                ? mb_substr($member->first_name, 0, 1, 'UTF-8')
                                                : '';
                                            // ຕັດຕົວອັກສອນທຳອິດຂອງນາມສະກຸນ
                                            $lInitial = $member->last_name
                                                ? mb_substr($member->last_name, 0, 1, 'UTF-8')
                                                : '';

                                            // ລວມເຂົ້າກັນ ແລະ ເຮັດເປັນໂຕພິມໃຫຍ່ (ສຳລັບພາສາອັງກິດ)
                                            $initials = mb_strtoupper($fInitial . $lInitial, 'UTF-8');
                                        ?>

                                        <?php echo e($initials ?: '??'); ?>

                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                        <?php echo e($member->first_name); ?> <?php echo e($member->last_name); ?>

                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                        <?php echo e($member->pivot->role); ?>

                                    </p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500 text-center py-4"><?php echo e(t('No team members')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Milestones -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5" x-data="milestoneSection()">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e(__('Milestones')); ?></h2>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $project)): ?>
                            <button @click="showAddForm = !showAddForm"
                                class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                <i class="bi bi-plus-circle mr-1"></i>
                                <?php echo e(t('Add Milestone')); ?>

                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Add Milestone Form -->
                    <div x-show="showAddForm" x-cloak class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <form @submit.prevent="submitMilestone()">
                            <div class="space-y-3">
                                <input type="text" x-model="newMilestone.name"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-600 dark:text-white"
                                    placeholder="<?php echo e(t('Milestone Name')); ?>" required>

                                <textarea x-model="newMilestone.description"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-600 dark:text-white"
                                    rows="2" placeholder="<?php echo e(t('Description')); ?>"></textarea>

                                <div class="grid grid-cols-2 gap-3">
                                    <input type="date" x-model="newMilestone.due_date"
                                        class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-600 dark:text-white"
                                        required>

                                    <select x-model="newMilestone.status"
                                        class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 dark:bg-gray-600 dark:text-white">
                                        <option value="pending"><?php echo e(t('Pending')); ?></option>
                                        <option value="in_progress"><?php echo e(t('In Progress')); ?></option>
                                        <option value="completed"><?php echo e(t('Completed')); ?></option>
                                    </select>
                                </div>

                                <div class="flex gap-2">
                                    <button type="submit" :disabled="submitting"
                                        class="px-4 py-2 bg-primary-600 hover:bg-primary-700 disabled:bg-gray-400 text-white text-sm rounded-lg">
                                        <span x-show="!submitting"><?php echo e(t('Save')); ?></span>
                                        <span x-show="submitting"><?php echo e(t('Saving')); ?>...</span>
                                    </button>
                                    <button type="button" @click="cancelAddForm()"
                                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm rounded-lg">
                                        <?php echo e(t('Cancel')); ?>

                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Milestones List -->
                    <div class="space-y-3">
                        <template x-for="milestone in milestones" :key="milestone.id">
                            <div class="group hover:bg-gray-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors">
                                <!-- Edit Mode -->
                                <div x-show="editingMilestoneId === milestone.id" class="space-y-2">
                                    <input type="text" x-model="editMilestoneData.name"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm dark:bg-gray-600 dark:text-white">
                                    <textarea x-model="editMilestoneData.description"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm dark:bg-gray-600 dark:text-white"
                                        rows="2"></textarea>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="date" x-model="editMilestoneData.due_date"
                                            class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm dark:bg-gray-600 dark:text-white">
                                        <select x-model="editMilestoneData.status"
                                            class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm dark:bg-gray-600 dark:text-white">
                                            <option value="pending">Pending</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="completed">Completed</option>
                                        </select>
                                    </div>
                                    <div class="flex gap-2">
                                        <button @click="updateMilestone(milestone.id)"
                                            class="px-3 py-1 bg-primary-600 hover:bg-primary-700 text-white text-xs rounded-md">
                                            <?php echo e(t('Save')); ?>

                                        </button>
                                        <button @click="cancelEdit()"
                                            class="px-3 py-1 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-xs rounded-md">
                                            <?php echo e(t('Cancel')); ?>

                                        </button>
                                    </div>
                                </div>

                                <!-- View Mode -->
                                <div x-show="editingMilestoneId !== milestone.id" class="flex items-start gap-3">
                                    <div class="flex-shrink-0 mt-1">
                                        <template x-if="milestone.status === 'completed'">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </template>
                                        <template x-if="milestone.status !== 'completed'">
                                            <div
                                                class="w-5 h-5 border-2 border-gray-300 dark:border-gray-500 rounded-full">
                                            </div>
                                        </template>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white"
                                                    x-text="milestone.name"></p>
                                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1"
                                                    x-text="formatDate(milestone.due_date)"></p>
                                                <template x-if="milestone.description">
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"
                                                        x-text="milestone.description"></p>
                                                </template>
                                                <template x-if="milestone.completion_percentage > 0">
                                                    <div class="mt-2">
                                                        <div class="flex items-center gap-2">
                                                            <div
                                                                class="flex-1 bg-gray-200 dark:bg-gray-600 rounded-full h-1.5">
                                                                <div class="bg-primary-600 h-1.5 rounded-full transition-all"
                                                                    :style="`width: ${milestone.completion_percentage}%`">
                                                                </div>
                                                            </div>
                                                            <span class="text-xs text-gray-600 dark:text-gray-400"
                                                                x-text="`${milestone.completion_percentage}%`"></span>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $project)): ?>
                                                <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button @click="editMilestone(milestone)"
                                                        class="text-xs text-primary-600 hover:text-primary-700 dark:text-primary-400">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button @click="deleteMilestone(milestone.id)"
                                                        class="text-xs text-red-600 hover:text-red-700 dark:text-red-400">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div x-show="milestones.length === 0" class="text-center text-gray-500 py-4">
                            <?php echo e(t('No milestones yet')); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Comment Section Alpine Component
        function commentSection() {
            return {
                comments: <?php echo json_encode($project->comments->take(10)->load('user'), 15, 512) ?>,
                newComment: '',
                submitting: false,
                editingCommentId: null,
                editCommentText: '',
                currentUserId: <?php echo e(auth()->id()); ?>,
                userRoles: <?php echo json_encode(auth()->user()->roles->pluck('name'), 15, 512) ?>,

                init() {
                    // Sort comments by latest
                    this.comments.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                },

                canEditComment(comment) {
                    // User can edit if they own the comment or are admin/hr_manager
                    return comment.user_id === this.currentUserId ||
                        this.userRoles.includes('admin') ||
                        this.userRoles.includes('hr_manager');
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    const now = new Date();
                    const diffInSeconds = Math.floor((now - date) / 1000);

                    if (diffInSeconds < 60) return 'ຫາກໍ່';
                    if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' ນາທີກ່ອນ';
                    if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' ຊົ່ວໂມງກ່ອນ';
                    if (diffInSeconds < 604800) return Math.floor(diffInSeconds / 86400) + ' ມື້ກ່ອນ';

                    return date.toLocaleDateString('lo-LA', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                },

                async submitComment() {
                    if (!this.newComment.trim() || this.submitting) return;

                    this.submitting = true;

                    try {
                        const response = await fetch('<?php echo e(route('projects.comments.store', $project)); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                comment: this.newComment
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Add new comment to the top
                            this.comments.unshift(data.comment);
                            this.newComment = '';
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດເພີ່ມຄຳຄິດເຫັນໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການເພີ່ມຄຳຄິດເຫັນ');
                    } finally {
                        this.submitting = false;
                    }
                },

                editComment(comment) {
                    this.editingCommentId = comment.id;
                    this.editCommentText = comment.comment;
                },

                cancelEdit() {
                    this.editingCommentId = null;
                    this.editCommentText = '';
                },

                async updateComment(commentId) {
                    if (!this.editCommentText.trim()) return;

                    try {
                        const response = await fetch(`<?php echo e(route('projects.comments.index', $project)); ?>/${commentId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                comment: this.editCommentText
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Update comment in array
                            const index = this.comments.findIndex(c => c.id === commentId);
                            if (index !== -1) {
                                this.comments[index].comment = this.editCommentText;
                            }
                            this.cancelEdit();
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດອັບເດດຄຳຄິດເຫັນໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດຄຳຄິດເຫັນ');
                    }
                },

                async deleteComment(commentId) {
                    if (!confirm('ຕ້ອງການລຶບຄຳຄິດເຫັນນີ້ບໍ່?')) return;

                    try {
                        const response = await fetch(`<?php echo e(route('projects.comments.index', $project)); ?>/${commentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Remove comment from array
                            this.comments = this.comments.filter(c => c.id !== commentId);
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດລຶບຄຳຄິດເຫັນໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການລຶບຄຳຄິດເຫັນ');
                    }
                }
            }
        }

        // Milestone Section Alpine Component
        function milestoneSection() {
            return {
                milestones: <?php echo json_encode($project->milestones, 15, 512) ?>,
                showAddForm: false,
                submitting: false,
                editingMilestoneId: null,
                editMilestoneData: {},
                newMilestone: {
                    name: '',
                    description: '',
                    due_date: '',
                    status: 'pending',
                    completion_percentage: 0
                },

                init() {
                    // Sort milestones by due date
                    this.milestones.sort((a, b) => new Date(a.due_date) - new Date(b.due_date));
                },

                formatDate(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    return date.toLocaleDateString('lo-LA', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                },

                async submitMilestone() {
                    if (!this.newMilestone.name.trim() || this.submitting) return;

                    this.submitting = true;

                    try {
                        const response = await fetch('<?php echo e(route('projects.milestones.store', $project)); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.newMilestone)
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.milestones.push(data.milestone);
                            this.milestones.sort((a, b) => new Date(a.due_date) - new Date(b.due_date));
                            this.cancelAddForm();
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດເພີ່ມ Milestone ໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການເພີ່ມ Milestone');
                    } finally {
                        this.submitting = false;
                    }
                },

                cancelAddForm() {
                    this.showAddForm = false;
                    this.newMilestone = {
                        name: '',
                        description: '',
                        due_date: '',
                        status: 'pending',
                        completion_percentage: 0
                    };
                },

                editMilestone(milestone) {
                    this.editingMilestoneId = milestone.id;
                    this.editMilestoneData = {
                        name: milestone.name,
                        description: milestone.description || '',
                        due_date: milestone.due_date,
                        status: milestone.status,
                        completion_percentage: milestone.completion_percentage || 0
                    };
                },

                cancelEdit() {
                    this.editingMilestoneId = null;
                    this.editMilestoneData = {};
                },

                async updateMilestone(milestoneId) {
                    if (!this.editMilestoneData.name.trim()) return;

                    try {
                        const response = await fetch(
                            `<?php echo e(route('projects.milestones.index', $project)); ?>/${milestoneId}`, {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify(this.editMilestoneData)
                            });

                        const data = await response.json();

                        if (data.success) {
                            const index = this.milestones.findIndex(m => m.id === milestoneId);
                            if (index !== -1) {
                                this.milestones[index] = data.milestone;
                            }
                            this.cancelEdit();
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດອັບເດດ Milestone ໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດ Milestone');
                    }
                },

                async deleteMilestone(milestoneId) {
                    if (!confirm('ຕ້ອງການລຶບ Milestone ນີ້ບໍ່?')) return;

                    try {
                        const response = await fetch(
                            `<?php echo e(route('projects.milestones.index', $project)); ?>/${milestoneId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                    'Accept': 'application/json'
                                }
                            });

                        const data = await response.json();

                        if (data.success) {
                            this.milestones = this.milestones.filter(m => m.id !== milestoneId);
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດ: ' + (data.message || 'ບໍ່ສາມາດລຶບ Milestone ໄດ້'));
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການລຶບ Milestone');
                    }
                }
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/projects/show.blade.php ENDPATH**/ ?>