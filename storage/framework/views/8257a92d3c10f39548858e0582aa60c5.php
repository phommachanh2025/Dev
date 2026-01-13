<?php $__env->startSection('title', t('Warehouses')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-building mr-3"></i><?php echo e(t('Warehouses')); ?>

                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Manage all warehouses')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Warehouse::class)): ?>
                    <a href="<?php echo e(route('warehouses.create')); ?>"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-plus-lg mr-2"></i>
                        <?php echo e(t('Create Warehouse')); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg border border-slate-200 dark:border-dark-700 p-4">
            <form method="GET" action="<?php echo e(route('warehouses.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Search')); ?>

                    </label>
                    <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>"
                        placeholder="ຊື່, ລະຫັດ, ທີ່ຢູ່..."
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Status')); ?>

                    </label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        <option value="">
                            <?php echo e(t('All')); ?>

                        </option>
                        <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>
                            <?php echo e(t('Active')); ?>

                        </option>
                        <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>
                            <?php echo e(t('Inactive')); ?>

                        </option>
                        <option value="maintenance" <?php echo e(request('status') == 'maintenance' ? 'selected' : ''); ?>>
                            <?php echo e(t('Maintenance')); ?>

                        </option>
                    </select>
                </div>

                <!-- Type Filter -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Type')); ?>

                    </label>
                    <select name="type" id="type"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        <option value=""><?php echo e(t('All')); ?></option>
                        <option value="main" <?php echo e(request('type') == 'main' ? 'selected' : ''); ?>><?php echo e(t('Main')); ?>

                        </option>
                        <option value="branch" <?php echo e(request('type') == 'branch' ? 'selected' : ''); ?>><?php echo e(t('Branch')); ?>

                        </option>
                        <option value="transit" <?php echo e(request('type') == 'transit' ? 'selected' : ''); ?>><?php echo e(t('Transit')); ?>

                        </option>
                        <option value="returns" <?php echo e(request('type') == 'returns' ? 'selected' : ''); ?>><?php echo e(t('Returns')); ?>

                        </option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white text-sm font-medium rounded-md">
                        <i class="bi bi-search mr-1"></i> <?php echo e(t('Search')); ?>

                    </button>
                    <a href="<?php echo e(route('warehouses.index')); ?>"
                        class="px-4 py-2 bg-gray-200 dark:bg-dark-700 hover:bg-gray-300 dark:hover:bg-dark-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-md">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Warehouses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__empty_1 = true; $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div
                    class="bg-white dark:bg-dark-800 shadow-md rounded-lg border border-slate-200 dark:border-dark-700 overflow-hidden hover:shadow-lg transition-shadow">
                    <!-- Header -->
                    <div class="p-5 border-b border-slate-200 dark:border-dark-700">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        <?php echo e($warehouse->name); ?>

                                    </h3>
                                    <?php if($warehouse->is_main): ?>
                                        <span
                                            class="px-2 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 rounded">
                                            <?php echo e(t('Main')); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if($warehouse->name_lo): ?>
                                    <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($warehouse->name_lo); ?></p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                    <i class="bi bi-tag mr-1"></i><?php echo e($warehouse->code); ?>

                                </p>
                            </div>
                            <!-- Status Badge -->
                            <span
                                class="px-2.5 py-1 text-xs font-medium rounded-full
                                <?php if($warehouse->status === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                <?php elseif($warehouse->status === 'inactive'): ?> bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                <?php else: ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 <?php endif; ?>">
                                <?php if($warehouse->status === 'active'): ?>
                                    <?php echo e(t('Active')); ?>

                                <?php elseif($warehouse->status === 'inactive'): ?>
                                    <?php echo e(t('Inactive')); ?>

                                <?php else: ?>
                                    <?php echo e(t('Maintenance')); ?>

                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-5 space-y-3">
                        <!-- Type -->
                        <div class="flex items-center text-sm">
                            <i class="bi bi-building text-gray-400 mr-2"></i>
                            <span class="text-gray-600 dark:text-gray-400">
                                <?php if($warehouse->type === 'main'): ?>
                                    <?php echo e(t('Main Warehouse')); ?>

                                <?php elseif($warehouse->type === 'branch'): ?>
                                    <?php echo e(t('Branch Warehouse')); ?>

                                <?php elseif($warehouse->type === 'transit'): ?>
                                    <?php echo e(t('Transit Warehouse')); ?>

                                <?php else: ?>
                                    <?php echo e(t('Returns Warehouse')); ?>

                                <?php endif; ?>
                            </span>
                        </div>

                        <!-- Address -->
                        <div class="flex items-start text-sm">
                            <i class="bi bi-geo-alt text-gray-400 mr-2 mt-0.5"></i>
                            <span class="text-gray-600 dark:text-gray-400 line-clamp-2"><?php echo e($warehouse->address); ?></span>
                        </div>

                        <!-- Manager -->
                        <?php if($warehouse->manager): ?>
                            <div class="flex items-center text-sm">
                                <i class="bi bi-person-badge text-gray-400 mr-2"></i>
                                <span class="text-gray-600 dark:text-gray-400"><?php echo e($warehouse->manager->name); ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Capacity -->
                        <?php if($warehouse->total_capacity): ?>
                            <div class="mt-3 pt-3 border-t border-slate-200 dark:border-dark-700">
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    <span>
                                        <?php echo e(t('Capacity Usage')); ?>

                                    </span>
                                    <span><?php echo e(number_format($warehouse->getCapacityPercentage(), 1)); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all
                                        <?php if($warehouse->getCapacityPercentage() >= 90): ?> bg-red-500
                                        <?php elseif($warehouse->getCapacityPercentage() >= 75): ?> bg-yellow-500
                                        <?php else: ?> bg-green-500 <?php endif; ?>"
                                        style="width: <?php echo e(min($warehouse->getCapacityPercentage(), 100)); ?>%">
                                    </div>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <span><?php echo e(number_format($warehouse->used_capacity, 0)); ?> m²</span>
                                    <span><?php echo e(number_format($warehouse->total_capacity, 0)); ?> m²</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Footer -->
                    <div
                        class="px-5 py-3 bg-gray-50 dark:bg-dark-700 border-t border-slate-200 dark:border-dark-600 flex justify-between items-center">
                        <div class="flex gap-2">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $warehouse)): ?>
                                <a href="<?php echo e(route('warehouses.show', $warehouse)); ?>"
                                    class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                    <i class="bi bi-eye mr-1"></i>
                                    <?php echo e(t('View')); ?>

                                </a>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $warehouse)): ?>
                                <a href="<?php echo e(route('warehouses.edit', $warehouse)); ?>"
                                    class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    <i class="bi bi-pencil mr-1"></i>
                                    <?php echo e(t('Edit')); ?>

                                </a>
                            <?php endif; ?>
                        </div>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $warehouse)): ?>
                            <form method="POST" action="<?php echo e(route('warehouses.destroy', $warehouse)); ?>"
                                onsubmit="return confirm('ແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບສາງນີ້? / Are you sure you want to delete this warehouse?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                    <i class="bi bi-trash mr-1"></i>
                                    <?php echo e(t('Delete')); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full">
                    <div
                        class="text-center py-12 bg-white dark:bg-dark-800 rounded-lg border border-slate-200 dark:border-dark-700">
                        <i class="bi bi-building text-gray-400 text-5xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                            <?php echo e(t('No warehouses found')); ?>

                        </h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">
                            <?php echo e(t('There are no warehouses to display. Please create a new warehouse to get started.')); ?>

                        </p>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Warehouse::class)): ?>
                            <a href="<?php echo e(route('warehouses.create')); ?>"
                                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500">
                                <i class="bi bi-plus-lg mr-2"></i>
                                <?php echo e(t('Create Warehouse')); ?>

                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if($warehouses->hasPages()): ?>
            <div class="mt-6">
                <?php echo e($warehouses->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/warehouses/index.blade.php ENDPATH**/ ?>