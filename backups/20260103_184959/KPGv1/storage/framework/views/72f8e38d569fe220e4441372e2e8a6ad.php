<?php $__env->startSection('title', __('ການປະເມີນຜົນການເຮັດວຽກ')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">

            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-700">
                            <i class="bi bi-graph-up mr-2"></i>
                            <?php echo e(__('ການປະເມີນຜົນການເຮັດວຽກ')); ?>

                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="bi bi-info-circle mr-2"></i>
                            <?php echo e(__('ຈັດການການປະເມີນຜົນການເຮັດວຽກຂອງພະນັກງານ')); ?>

                        </p>
                    </div>
                    <?php if(auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager', 'hr_staff', 'manager'])): ?>
                        <div class="flex space-x-3">
                            <a href="<?php echo e(route('performance-reviews.create')); ?>"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <i class="bi bi-plus-circle mr-2"></i>
                                <?php echo e(__('ສ້າງການປະເມີນໃໝ່')); ?>

                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-4">
            <div class="px-2 py-3 sm:p-4">
                <form method="GET" action="<?php echo e(route('performance-reviews.index')); ?>"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="employee_id"
                            class="block text-sm font-medium text-gray-500"><?php echo e(__('ພະນັກງານ')); ?></label>
                        <select name="employee_id" id="employee_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(__('ທັງໝົດ')); ?></option>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($employee->id); ?>"
                                    <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                    <?php echo e($employee->employee_code); ?> - <?php echo e($employee->first_name); ?>

                                    <?php echo e($employee->last_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-500"><?php echo e(__('ສະຖານະ')); ?></label>
                        <select name="status" id="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(__('ທັງໝົດ')); ?></option>
                            <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>
                                <?php echo e(__('ຮ່າງ')); ?></option>
                            <option value="pending_employee"
                                <?php echo e(request('status') == 'pending_employee' ? 'selected' : ''); ?>><?php echo e(__('ລໍຖ້າພະນັກງານ')); ?>

                            </option>
                            <option value="pending_manager" <?php echo e(request('status') == 'pending_manager' ? 'selected' : ''); ?>>
                                <?php echo e(__('ລໍຖ້າຜູ້ຈັດການ')); ?></option>
                            <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>
                                <?php echo e(__('ສຳເລັດແລ້ວ')); ?></option>
                        </select>
                    </div>

                    <div>
                        <label for="period" class="block text-sm font-medium text-gray-500"><?php echo e(__('ປີ')); ?></label>
                        <select name="period" id="period"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(__('ທັງໝົດ')); ?></option>
                            <?php for($year = date('Y'); $year >= 2020; $year--): ?>
                                <option value="<?php echo e($year); ?>" <?php echo e(request('period') == $year ? 'selected' : ''); ?>>
                                    <?php echo e($year); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            <i class="bi bi-search mr-2"></i>
                            <?php echo e(__('ຄົ້ນຫາ')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 ">
            <ul role="list" class="divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li>
                        <div class="px-4 py-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                        <i class="bi bi-person-check text-primary-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-gray-900">
                                            <?php echo e($review->employee->first_name); ?> <?php echo e($review->employee->last_name); ?>

                                        </p>
                                        <span
                                            class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    <?php if($review->status === 'completed'): ?> bg-green-100 text-green-800
                                    <?php elseif($review->status === 'pending_employee'): ?> bg-yellow-100 text-yellow-800
                                    <?php elseif($review->status === 'pending_manager'): ?> bg-orange-100 text-orange-800
                                    <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                            <?php if($review->status === 'draft'): ?>
                                                <?php echo e(__('ຮ່າງ')); ?>

                                            <?php elseif($review->status === 'pending_employee'): ?>
                                                <?php echo e(__('ລໍຖ້າພະນັກງານ')); ?>

                                            <?php elseif($review->status === 'pending_manager'): ?>
                                                <?php echo e(__('ລໍຖ້າຜູ້ຈັດການ')); ?>

                                            <?php else: ?>
                                                <?php echo e(__('ສຳເລັດແລ້ວ')); ?>

                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            <?php echo e(__('ໄລຍະເວລາ')); ?>: <?php echo e($review->review_period); ?>

                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <?php echo e(__('ຜູ້ປະເມີນ')); ?>: <?php echo e($review->reviewer->first_name); ?>

                                            <?php echo e($review->reviewer->last_name); ?>

                                        </p>
                                        <?php if($review->average_rating > 0): ?>
                                            <div class="flex items-center mt-1">
                                                <span class="text-sm text-gray-500 mr-2"><?php echo e(__('ຄະແນນສະເລ່ຍ')); ?>:</span>
                                                <div class="flex items-center">
                                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                                        <i
                                                            class="bi bi-star<?php echo e($i <= $review->average_rating ? '-fill text-yellow-400' : ' text-gray-300'); ?> text-sm"></i>
                                                    <?php endfor; ?>
                                                    <span
                                                        class="ml-1 text-sm text-gray-600"><?php echo e(number_format($review->average_rating, 1)); ?>/5</span>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="<?php echo e(route('performance-reviews.show', $review)); ?>"
                                    class="text-primary-600 hover:text-primary-900 text-sm font-medium">
                                    <?php echo e(__('ເບິ່ງລາຍລະອຽດ')); ?>

                                </a>
                                <?php if(auth()->user() && (auth()->user()->role !== 'employee' || $review->employee_id == auth()->user()->employee->id)): ?>
                                    <?php if($review->status !== 'completed'): ?>
                                        <a href="<?php echo e(route('performance-reviews.edit', $review)); ?>"
                                            class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            <?php echo e(__('ແກ້ໄຂ')); ?>

                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if(auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager', 'hr_staff', 'manager'])): ?>
                                    <?php if($review->status !== 'completed'): ?>
                                        <form method="POST" action="<?php echo e(route('performance-reviews.destroy', $review)); ?>"
                                            class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                onclick="return confirm('<?php echo e(__('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບການປະເມີນນີ້?')); ?>')"
                                                class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                <?php echo e(__('ລຶບ')); ?>

                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="px-4 py-8 text-center">
                        <div class="text-gray-500">
                            <i class="bi bi-inbox text-4xl mb-4"></i>
                            <p><?php echo e(__('ບໍ່ມີການປະເມີນຜົນການເຮັດວຽກ')); ?></p>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Pagination -->
        <?php if($reviews->hasPages()): ?>
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <?php echo e($reviews->withQueryString()->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/performance-reviews/index.blade.php ENDPATH**/ ?>