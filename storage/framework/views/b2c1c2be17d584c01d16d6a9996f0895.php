<?php $__env->startSection('title', t('Edit Location') . ' - ' . t('Asset Management')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-2 text-primary-600"></i>
                    <?php echo e(t('Edit Location')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Edit Location Information')); ?>: <?php echo e($assetLocation->name); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="<?php echo e(route('asset-locations.index')); ?>"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    <?php echo e(t('Back')); ?>

                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="<?php echo e(route('asset-locations.update', $assetLocation)); ?>" method="POST" class="space-y-6 p-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Location Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2"></i>
                        <?php echo e(t('Location Information')); ?>

                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Location Name')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                value="<?php echo e(old('name', $assetLocation->name)); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['name'];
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

                        <div>
                            <label for="building" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Building')); ?>

                            </label>
                            <input type="text" name="building" id="building"
                                value="<?php echo e(old('building', $assetLocation->building)); ?>" placeholder="<?php echo e(t('eg: Main Building')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="floor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Floor')); ?>

                            </label>
                            <input type="text" name="floor" id="floor"
                                value="<?php echo e(old('floor', $assetLocation->floor)); ?>" placeholder="<?php echo e(t('eg: Floor 3')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="room" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Room')); ?>

                            </label>
                            <input type="text" name="room" id="room"
                                value="<?php echo e(old('room', $assetLocation->room)); ?>" placeholder="<?php echo e(t('eg: Room 301')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Department')); ?>

                            </label>
                            <select name="department_id" id="department_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- <?php echo e(t('Select Department')); ?> --</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept->id); ?>"
                                        <?php echo e(old('department_id', $assetLocation->department_id) == $dept->id ? 'selected' : ''); ?>>
                                        <?php echo e($dept->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label for="responsible_person_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Responsible Person')); ?>

                            </label>
                            <select name="responsible_person_id" id="responsible_person_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- <?php echo e(t('Select Employee')); ?> --</option>
                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($emp->id); ?>"
                                        <?php echo e(old('responsible_person_id', $assetLocation->responsible_person_id) == $emp->id ? 'selected' : ''); ?>>
                                        <?php echo e($emp->first_name); ?> <?php echo e($emp->last_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            <?php echo e(old('is_active', $assetLocation->is_active) ? 'checked' : ''); ?>

                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded dark:bg-dark-700 dark:border-dark-600">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Active')); ?>

                        </label>
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="<?php echo e(route('asset-locations.index')); ?>"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            <?php echo e(t('Cancel')); ?>

                        </a>
                        <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-save mr-2"></i>
                            <?php echo e(t('Save Changes')); ?>

                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/asset-locations/edit.blade.php ENDPATH**/ ?>