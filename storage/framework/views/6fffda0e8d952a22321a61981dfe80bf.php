<?php $__env->startSection('title', __('ສ້າງການປະເມີນຜົນການເຮັດວຽກ')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="dark:bg-dark-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3
                            class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                            <i class="bi bi-plus-circle mr-2"></i>
                            <?php echo e(__('ສ້າງການປະເມີນຜົນການເຮັດວຽກໃໝ່')); ?>

                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="bi bi-info-circle mr-2"></i>
                            <?php echo e(__('ກະລຸນາຕື່ມຂໍ້ມູນການປະເມີນຜົນການເຮັດວຽກ')); ?>

                        </p>
                    </div>
                    <a href="<?php echo e(route('performance-reviews.index')); ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                        <i class="bi bi-arrow-left mr-2"></i>
                        <?php echo e(__('ກັບໄປ')); ?>

                    </a>
                </div>

                <form method="POST" action="<?php echo e(route('performance-reviews.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Employee Selection -->
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ພະນັກງານ')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="employee_id" id="employee_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['employee_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(__('ເລືອກພະນັກງານ')); ?></option>
                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($employee->id); ?>"
                                        <?php echo e(old('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                        <?php echo e($employee->employee_code); ?> - <?php echo e($employee->first_name); ?>

                                        <?php echo e($employee->last_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['employee_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Reviewer Selection -->
                        <div>
                            <label for="reviewer_id" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ຜູ້ປະເມີນ')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="reviewer_id" id="reviewer_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['reviewer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(__('ເລືອກຜູ້ປະເມີນ')); ?></option>
                                <?php $__currentLoopData = $reviewers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reviewer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($reviewer->id); ?>"
                                        <?php echo e(old('reviewer_id') == $reviewer->id ? 'selected' : ''); ?>>
                                        <?php echo e($reviewer->first_name); ?> <?php echo e($reviewer->last_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['reviewer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Review Period Start -->
                        <div>
                            <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ວັນທີເລີ່ມຕົ້ນ')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="review_period_start" id="review_period_start"
                                value="<?php echo e(old('review_period_start')); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['review_period_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> ">
                            <?php $__errorArgs = ['review_period_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Review Period End -->
                        <div>
                            <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ວັນທີສິ້ນສຸດ')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="review_period_end" id="review_period_end"
                                value="<?php echo e(old('review_period_end')); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['review_period_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> ">
                            <?php $__errorArgs = ['review_period_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-gray-500">
                                    <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                                    <?php echo e($message); ?>

                                </p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Rating Section -->
                    <div class="mt-8">
                        <h4
                            class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                            <i class="bi bi-star-fill mr-2"></i>
                            <?php echo e(__('ການປະເມີນຄະແນນ')); ?>

                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Overall Rating -->
                            <div class="md:col-span-2">
                                <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                    <i class="bi bi-info-circle mr-2"></i>
                                    <?php echo e(__('ຄະແນນລວມ')); ?>

                                </label>
                                <select name="overall_rating" id="overall_rating"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 ">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('overall_rating') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('overall_rating') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('overall_rating') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('overall_rating') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('overall_rating') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Goals Achievement -->
                            <div>
                                <label for="goals_achievement" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ການບັນລຸເປົ້າໝາຍ')); ?>

                                </label>
                                <select name="goals_achievement" id="goals_achievement"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('goals_achievement') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('goals_achievement') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('goals_achievement') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('goals_achievement') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('goals_achievement') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Technical Skills -->
                            <div>
                                <label for="technical_skills" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ທັກສະດ້ານເທັກນິກ')); ?>

                                </label>
                                <select name="technical_skills" id="technical_skills"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('technical_skills') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('technical_skills') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('technical_skills') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('technical_skills') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('technical_skills') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Communication Skills -->
                            <div>
                                <label for="communication_skills" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ທັກສະການສື່ສານ')); ?>

                                </label>
                                <select name="communication_skills" id="communication_skills"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('communication_skills') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('communication_skills') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('communication_skills') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('communication_skills') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('communication_skills') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Teamwork -->
                            <div>
                                <label for="teamwork" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ການເຮັດວຽກເປັນທີມ')); ?>

                                </label>
                                <select name="teamwork" id="teamwork"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('teamwork') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('teamwork') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('teamwork') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('teamwork') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('teamwork') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Leadership -->
                            <div>
                                <label for="leadership" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ຄວາມເປັນຜູ້ນຳ')); ?>

                                </label>
                                <select name="leadership" id="leadership"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('leadership') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('leadership') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('leadership') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('leadership') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('leadership') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>

                            <!-- Initiative -->
                            <div>
                                <label for="initiative" class="block text-sm font-medium text-gray-500">
                                    <?php echo e(__('ຄວາມກ້າວຫນ້າ')); ?>

                                </label>
                                <select name="initiative" id="initiative"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value=""><?php echo e(__('ເລືອກຄະແນນ')); ?></option>
                                    <option value="1" <?php echo e(old('initiative') == '1' ? 'selected' : ''); ?>>1 -
                                        <?php echo e(__('ບໍ່ດີ')); ?></option>
                                    <option value="2" <?php echo e(old('initiative') == '2' ? 'selected' : ''); ?>>2 -
                                        <?php echo e(__('ປານກາງ')); ?></option>
                                    <option value="3" <?php echo e(old('initiative') == '3' ? 'selected' : ''); ?>>3 -
                                        <?php echo e(__('ດີ')); ?></option>
                                    <option value="4" <?php echo e(old('initiative') == '4' ? 'selected' : ''); ?>>4 -
                                        <?php echo e(__('ດີຫຼາຍ')); ?></option>
                                    <option value="5" <?php echo e(old('initiative') == '5' ? 'selected' : ''); ?>>5 -
                                        <?php echo e(__('ດີເລີດ')); ?></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <div class="mt-8 space-y-6">
                        <h4 class="text-lg font-medium text-gray-500">
                            <i class="bi bi-chat-dots-fill mr-2"></i>
                            <?php echo e(__('ຄຳເຫັນແລະຂໍ້ແນະນຳ')); ?>

                        </h4>

                        <div>
                            <label for="strengths" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ຈຸດແຂງ')); ?>

                            </label>
                            <textarea name="strengths" id="strengths" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="<?php echo e(__('ຈຸດແຂງຂອງພະນັກງານ...')); ?>"><?php echo e(old('strengths')); ?></textarea>
                        </div>

                        <div>
                            <label for="areas_for_improvement" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ຈຸດທີ່ຄວນປັບປຸງ')); ?>

                            </label>
                            <textarea name="areas_for_improvement" id="areas_for_improvement" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="<?php echo e(__('ຈຸດທີ່ຄວນປັບປຸງ...')); ?>"><?php echo e(old('areas_for_improvement')); ?></textarea>
                        </div>

                        <div>
                            <label for="goals_next_period" class="block text-sm font-medium text-gray-500">
                                <?php echo e(__('ເປົ້າໝາຍໄລຍະຕໍ່ໄປ')); ?>

                            </label>
                            <textarea name="goals_next_period" id="goals_next_period" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="<?php echo e(__('ເປົ້າໝາຍສຳລັບໄລຍະຕໍ່ໄປ...')); ?>"><?php echo e(old('goals_next_period')); ?></textarea>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mt-8">
                        <label for="status" class="block text-sm font-medium text-gray-500">
                            <?php echo e(__('ສະຖານະ')); ?> <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="draft" <?php echo e(old('status') == 'draft' ? 'selected' : ''); ?>><?php echo e(__('ຮ່າງ')); ?>

                            </option>
                            <option value="pending_employee" <?php echo e(old('status') == 'pending_employee' ? 'selected' : ''); ?>>
                                <?php echo e(__('ສົ່ງໃຫ້ພະນັກງານ')); ?></option>
                            <option value="pending_manager" <?php echo e(old('status') == 'pending_manager' ? 'selected' : ''); ?>>
                                <?php echo e(__('ສົ່ງໃຫ້ຜູ້ຈັດການ')); ?></option>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="<?php echo e(route('performance-reviews.index')); ?>"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                            <?php echo e(__('ຍົກເລີກ')); ?>

                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                            <i class="bi bi-check-circle mr-2"></i>
                            <?php echo e(__('ບັນທຶກການປະເມີນ')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/performance-reviews/create.blade.php ENDPATH**/ ?>