<?php $__env->startSection('title', t('Edit Role')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square text-primary-600 mr-3"></i>
                    <?php echo e(t('Edit Role')); ?>: <?php echo e($role->name); ?>

                </h2>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <form action="<?php echo e(route('roles.update', $role->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e(t('Role Name')); ?></label>
                            <input type="text" name="name" id="name" value="<?php echo e(old('name', $role->name)); ?>"
                                class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                                required <?php if($role->name === 'admin'): ?> readonly <?php endif; ?>>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                             <?php if($role->name === 'admin'): ?>
                                <p class="mt-2 text-sm text-yellow-600"><?php echo e(t('The admin role name cannot be changed.')); ?></p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white"><?php echo e(t('Permissions')); ?></h3>
                            <div class="mt-2 space-y-2">
                                <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $permissionGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <fieldset class="border rounded-lg p-4">
                                        <legend class="text-base font-medium text-gray-900 dark:text-white"><?php echo e(ucfirst($group)); ?></legend>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-2">
                                            <?php $__currentLoopData = $permissionGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="flex items-start">
                                                    <div class="flex items-center h-5">
                                                        <input id="permission-<?php echo e($permission->id); ?>" name="permissions[]"
                                                            value="<?php echo e($permission->id); ?>" type="checkbox"
                                                            class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded"
                                                            <?php echo e(in_array($permission->id, $rolePermissions) ? 'checked' : ''); ?>>
                                                    </div>
                                                    <div class="ml-3 text-sm">
                                                        <label for="permission-<?php echo e($permission->id); ?>"
                                                            class="font-medium text-gray-700 dark:text-gray-300"><?php echo e($permission->name); ?></label>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </fieldset>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                             <?php $__errorArgs = ['permissions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="<?php echo e(route('roles.index')); ?>"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                                <?php echo e(t('Cancel')); ?>

                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <?php echo e(t('Update Role')); ?>

                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/roles/edit.blade.php ENDPATH**/ ?>