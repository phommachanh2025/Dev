<?php $__env->startSection('title', t('Role Management')); ?>
<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-shield-fill-check text-primary-600 mr-3"></i>
                    <?php echo e(t('Role Management')); ?>

                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-2">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create_roles')): ?>
                    <a href="<?php echo e(route('roles.create')); ?>"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-shield-plus mr-2"></i>
                        <?php echo e(t('Create Role')); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Roles table -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-shield-fill-check mr-1"></i>
                                    <?php echo e(t('Role Name')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-key-fill mr-1"></i>
                                    <?php echo e(t('Permissions')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-people-fill mr-1"></i>
                                    <?php echo e(t('Users Count')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-calendar-fill mr-1"></i>
                                    <?php echo e(t('Created')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-gear-fill mr-1"></i>
                                    <?php echo e(t('Actions')); ?>

                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="ml-4">
                                                <div
                                                    class="text-sm font-medium text-gray-900 dark:text-white flex items-center">
                                                    <?php echo e($role->name); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?php echo e($role->permissions_count); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?php echo e($role->users_count); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?php echo e($role->created_at ? $role->created_at->format('M d, Y') : '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex space-x-1">
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_roles')): ?>
                                                <a href="<?php echo e(route('roles.show', $role->id)); ?>"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="View Role">
                                                    <i class="bi bi-eye mr-1"></i>
                                                    <?php echo e(t('View')); ?>

                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit_roles')): ?>
                                                <a href="<?php echo e(route('roles.edit', $role->id)); ?>"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="Edit Role">
                                                    <i class="bi bi-pencil mr-1"></i>
                                                    <?php echo e(t('Edit')); ?>

                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete_roles')): ?>
                                                <?php if($role->name !== 'admin'): ?>
                                                    <form method="POST" action="<?php echo e(route('roles.destroy', $role->id)); ?>"
                                                        class="inline"
                                                        onsubmit="return confirm('<?php echo e(t('confirm_delete_role')); ?>')">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 dark:text-red-400 dark:bg-red-900 dark:hover:bg-red-800"
                                                            title="Delete Role">
                                                            <i class="bi bi-trash mr-1"></i>
                                                            <?php echo e(t('Delete')); ?>

                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-gray-500 bg-gray-100 dark:text-gray-400 dark:bg-gray-800"
                                                        title="System Role - Cannot Delete">
                                                        <i class="bi bi-shield-lock mr-1"></i>
                                                        <?php echo e(t('Protected')); ?>

                                                    </span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5"
                                        class="px-6 py-4 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                        <?php echo e(t('No roles found.')); ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <?php echo e($roles->links()); ?>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/roles/index.blade.php ENDPATH**/ ?>