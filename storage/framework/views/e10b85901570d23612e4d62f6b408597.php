<?php $__env->startSection('title', t('Add New Asset') . ' - Asset Management'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-box-seam-fill mr-2 text-primary-600"></i>
                    <?php echo e(t('Add New Asset')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('Create Asset')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="<?php echo e(route('assets.index')); ?>"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    <?php echo e(t('Back')); ?>

                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="<?php echo e(route('assets.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
                <?php echo csrf_field(); ?>

                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2"></i>
                        <?php echo e(t('Asset Information')); ?>

                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="asset_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Asset Number')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="asset_number" id="asset_number"
                                value="<?php echo e(old('asset_number', $assetNumber)); ?>" required readonly
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-gray-100 dark:bg-dark-700 text-gray-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500"><?php echo e(t('Asset Number')); ?> <?php echo e(t('Created')); ?> <?php echo e(t('automatic')); ?></p>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Category')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- <?php echo e(t('Select')); ?> <?php echo e(t('Category')); ?> --</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
                                        <?php echo e($cat->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Asset Name')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Description')); ?>

                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"><?php echo e(old('description')); ?></textarea>
                        </div>

                        <div>
                            <label for="brand" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Brand')); ?>

                            </label>
                            <input type="text" name="brand" id="brand" value="<?php echo e(old('brand')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="model" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Model')); ?>

                            </label>
                            <input type="text" name="model" id="model" value="<?php echo e(old('model')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="serial_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Serial Number')); ?>

                            </label>
                            <input type="text" name="serial_number" id="serial_number" value="<?php echo e(old('serial_number')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Purchase Information -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-receipt mr-2"></i>
                        <?php echo e(t('Purchase Information')); ?>

                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="purchase_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Purchase Date')); ?>

                            </label>
                            <input type="date" name="purchase_date" id="purchase_date" value="<?php echo e(old('purchase_date')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Supplier')); ?>

                            </label>
                            <select name="supplier_id" id="supplier_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- <?php echo e(t('Select')); ?> <?php echo e(t('Supplier')); ?> --</option>
                                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sup->id); ?>" <?php echo e(old('supplier_id') == $sup->id ? 'selected' : ''); ?>>
                                        <?php echo e($sup->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label for="purchase_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Purchase Price')); ?>

                            </label>
                            <input type="number" name="purchase_price" id="purchase_price" value="<?php echo e(old('purchase_price')); ?>" step="0.01" min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Currency')); ?>

                            </label>
                            <select name="currency" id="currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="LAK" <?php echo e(old('currency', 'LAK') == 'LAK' ? 'selected' : ''); ?>>LAK (<?php echo e(t('LAK')); ?>)</option>
                                <option value="USD" <?php echo e(old('currency') == 'USD' ? 'selected' : ''); ?>>USD ($)</option>
                                <option value="THB" <?php echo e(old('currency') == 'THB' ? 'selected' : ''); ?>>THB (฿)</option>
                            </select>
                        </div>

                        <div>
                            <label for="warranty_expiry" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Warranty End Date')); ?>

                            </label>
                            <input type="date" name="warranty_expiry" id="warranty_expiry" value="<?php echo e(old('warranty_expiry')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Location & Status -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-geo-alt mr-2"></i>
                        <?php echo e(t('Location')); ?> <?php echo e(t('and')); ?> <?php echo e(t('Status')); ?>

                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="location_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Storage Locations')); ?>

                            </label>
                            <select name="location_id" id="location_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- <?php echo e(t('Select')); ?> <?php echo e(t('Location')); ?> --</option>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($loc->id); ?>" <?php echo e(old('location_id') == $loc->id ? 'selected' : ''); ?>>
                                        <?php echo e($loc->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Status')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="available" <?php echo e(old('status', 'available') == 'available' ? 'selected' : ''); ?>><?php echo e(t('Available')); ?></option>
                                <option value="in_use" <?php echo e(old('status') == 'in_use' ? 'selected' : ''); ?>><?php echo e(t('In Use')); ?></option>
                                <option value="maintenance" <?php echo e(old('status') == 'maintenance' ? 'selected' : ''); ?>><?php echo e(t('Maintenance')); ?></option>
                                <option value="retired" <?php echo e(old('status') == 'retired' ? 'selected' : ''); ?>><?php echo e(t('Retired')); ?></option>
                                <option value="disposed" <?php echo e(old('status') == 'disposed' ? 'selected' : ''); ?>><?php echo e(t('Disposed')); ?></option>
                            </select>
                        </div>

                        <div>
                            <label for="condition" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Condition')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="condition" id="condition" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="excellent" <?php echo e(old('condition', 'good') == 'excellent' ? 'selected' : ''); ?>><?php echo e(t('Excellent')); ?></option>
                                <option value="good" <?php echo e(old('condition', 'good') == 'good' ? 'selected' : ''); ?>><?php echo e(t('Good')); ?></option>
                                <option value="fair" <?php echo e(old('condition') == 'fair' ? 'selected' : ''); ?>><?php echo e(t('Fair')); ?></option>
                                <option value="poor" <?php echo e(old('condition') == 'poor' ? 'selected' : ''); ?>><?php echo e(t('Poor')); ?></option>
                                <option value="damaged" <?php echo e(old('condition') == 'damaged' ? 'selected' : ''); ?>><?php echo e(t('Damaged')); ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Photo & Notes -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-image mr-2"></i>
                        <?php echo e(t('Asset Photo')); ?> <?php echo e(t('and')); ?> <?php echo e(t('Notes')); ?>

                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Asset Photo')); ?>

                            </label>
                            <input type="file" name="photo" id="photo" accept="image/*"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG, JPEG (<?php echo e(t('max')); ?> 2MB)</p>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Notes')); ?>

                            </label>
                            <textarea name="notes" id="notes" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="<?php echo e(route('assets.index')); ?>"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            <?php echo e(t('Cancel')); ?>

                        </a>
                        <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-save mr-2"></i>
                            <?php echo e(t('Save')); ?>

                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/assets/create.blade.php ENDPATH**/ ?>