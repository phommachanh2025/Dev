<?php $__env->startSection('title', t('Suppliers') . ' - ' . t('Asset Management')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-shop mr-2 text-primary-600"></i>
                    <?php echo e(t('Suppliers')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Manage suppliers and vendors')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="<?php echo e(route('suppliers.create')); ?>"
                    class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    <i class="bi bi-plus-lg mr-2"></i>
                    <?php echo e(t('Add New Supplier')); ?>

                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" placeholder="<?php echo e(t('Search suppliers...')); ?>"
                        value="<?php echo e(request('search')); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                </div>
                <div>
                    <select name="is_active"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                        <option value=""><?php echo e(t('All Statuses')); ?></option>
                        <option value="1" <?php echo e(request('is_active') == '1' ? 'selected' : ''); ?>><?php echo e(t('Active')); ?></option>
                        <option value="0" <?php echo e(request('is_active') == '0' ? 'selected' : ''); ?>><?php echo e(t('Inactive')); ?></option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-2"></i>
                        <?php echo e(t('Search')); ?>

                    </button>
                </div>
            </form>
        </div>

        <!-- Suppliers table -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <?php echo e(t('Supplier List')); ?> (<?php echo e($suppliers->total()); ?> <?php echo e(t('entries')); ?>)
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-800">
                    <thead class="bg-gray-50 dark:bg-dark-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-building mr-2"></i>
                                <?php echo e(t('Company Name')); ?>

                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-person mr-2"></i>
                                <?php echo e(t('Contact Person')); ?>

                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-telephone mr-2"></i>
                                <?php echo e(t('Contact Information')); ?>

                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-geo-alt mr-2"></i>
                                <?php echo e(t('Address')); ?>

                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-toggle-on mr-2"></i>
                                <?php echo e(t('Status')); ?>

                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <i class="bi bi-gear mr-2"></i>
                                <?php echo e(t('Actions')); ?>

                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                        <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        <i class="bi bi-shop-window text-primary-600 mr-2"></i>
                                        <?php echo e($supplier->name); ?>

                                    </div>
                                    <?php if($supplier->tax_id): ?>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="bi bi-card-list mr-1"></i><?php echo e($supplier->tax_id); ?>

                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($supplier->contact_person): ?>
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            <?php echo e($supplier->contact_person); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($supplier->phone): ?>
                                        <div class="text-sm text-gray-900 dark:text-gray-100">
                                            <i class="bi bi-telephone mr-1"></i><?php echo e($supplier->phone); ?>

                                        </div>
                                    <?php endif; ?>
                                    <?php if($supplier->email): ?>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="bi bi-envelope mr-1"></i><?php echo e($supplier->email); ?>

                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($supplier->address): ?>
                                        <span class="text-sm text-gray-900 dark:text-gray-100">
                                            <?php echo e(Str::limit($supplier->address, 50)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($supplier->is_active): ?>
                                        <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-200">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            <?php echo e(t('Active')); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-300">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            <?php echo e(t('Inactive')); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="<?php echo e(route('suppliers.edit', $supplier)); ?>"
                                        class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300 mr-3">
                                        <i class="bi bi-pencil-square"></i>
                                        <?php echo e(t('Edit')); ?>

                                    </a>
                                    <button onclick="deleteSupplier(<?php echo e($supplier->id); ?>)"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                        <i class="bi bi-trash"></i>
                                        <?php echo e(t('Delete')); ?>

                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="bi bi-inbox text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                        <p class="text-gray-500 dark:text-gray-400 text-lg"><?php echo e(t('No suppliers found')); ?></p>
                                        <a href="<?php echo e(route('suppliers.create')); ?>"
                                            class="mt-4 inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                                            <i class="bi bi-plus-lg mr-2"></i>
                                            <?php echo e(t('Add New Supplier')); ?>

                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($suppliers->hasPages()): ?>
                <div class="bg-white dark:bg-dark-800 px-4 py-3 border-t border-gray-200 dark:border-dark-700 sm:px-6">
                    <?php echo e($suppliers->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function deleteSupplier(id) {
            if (confirm('<?php echo e(t("Are you sure you want to delete this supplier?")); ?>')) {
                fetch(`/suppliers/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert(data.message || '<?php echo e(t("Operation failed")); ?>');
                    }
                })
                .catch(error => {
                    alert('<?php echo e(t("Operation failed")); ?>');
                    console.error('Error:', error);
                });
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/suppliers/index.blade.php ENDPATH**/ ?>