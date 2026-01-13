<?php $__env->startSection('title', t('Purchase Requisitions')); ?>
<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-600 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-file-text mr-2 text-primary-600"></i>
                    <?php echo e(t('Purchase Requisitions')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-gray-300">
                    <?php echo e(t('Manage purchase requisitions and approvals')); ?>

                </p>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\PurchaseRequisition::class)): ?>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="<?php echo e(route('procurement.requisitions.create')); ?>"
                        class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-plus-lg"></i>
                        <?php echo e(t('Add New Purchase Requisition')); ?>

                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Stats Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                <i class="bi bi-graph-up mr-2 text-primary-300"></i><?php echo e(t('Requisition Statistics')); ?>

            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total -->
                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-primary-600 p-3">
                            <i class="bi bi-file-text h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Total Requisitions')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($requisitions->total())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <span class="font-medium text-primary-600 dark:text-primary-400"><?php echo e(t('All Requisitions')); ?></span>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Draft -->
                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-gray-600 p-3">
                            <i class="bi bi-file-earmark h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Draft Requisitions')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($requisitions->where('status', 'draft')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-gray-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('procurement.requisitions.index', ['status' => 'draft'])); ?>"
                                    class="font-medium text-gray-600 hover:text-gray-500 dark:text-gray-400"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Pending -->
                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-yellow-500 p-3">
                            <i class="bi bi-clock-history h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Pending Approval')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($requisitions->where('status', 'pending')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-yellow-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('procurement.requisitions.index', ['status' => 'pending'])); ?>"
                                    class="font-medium text-yellow-600 hover:text-yellow-500 dark:text-yellow-400"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>

                <!-- Approved -->
                <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                    <dt>
                        <div class="absolute rounded-md bg-green-600 p-3">
                            <i class="bi bi-check-circle h-6 w-6 text-white"></i>
                        </div>
                        <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                            <?php echo e(t('Approved Requisitions')); ?></p>
                    </dt>
                    <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                        <p class="text-2xl font-semibold text-slate-500 dark:text-gray-100">
                            <?php echo e(number_format($requisitions->where('status', 'approved')->count())); ?></p>
                        <div class="absolute inset-x-0 bottom-0 bg-green-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                            <div class="text-sm">
                                <a href="<?php echo e(route('procurement.requisitions.index', ['status' => 'approved'])); ?>"
                                    class="font-medium text-green-600 hover:text-green-500 dark:text-green-400"><?php echo e(t('View All')); ?></a>
                            </div>
                        </div>
                    </dd>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="mb-8">
            <div class="rounded-lg bg-white dark:bg-dark-800 p-6 shadow-lg dark:shadow-2xl">
                <h4 class="text-lg font-medium text-slate-500 dark:text-gray-100 mb-4">
                    <i class="bi bi-funnel mr-2 text-primary-600"></i><?php echo e(t('Filter Requisitions')); ?>

                </h4>
                <form method="GET" action="<?php echo e(route('procurement.requisitions.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Search')); ?>

                        </label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                            placeholder="<?php echo e(t('PR number, title...')); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Status')); ?>

                        </label>
                        <select name="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                    <?php echo e(t(ucfirst($status))); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Priority')); ?>

                        </label>
                        <select name="priority"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($priority); ?>" <?php echo e(request('priority') == $priority ? 'selected' : ''); ?>>
                                    <?php echo e(t(ucfirst($priority))); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">
                            <?php echo e(t('Department')); ?>

                        </label>
                        <select name="department_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('All')); ?></option>
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department_id') == $dept->id ? 'selected' : ''); ?>>
                                    <?php echo e($dept->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                            <i class="bi bi-search"></i>
                            <?php echo e(t('Search')); ?>

                        </button>
                        <a href="<?php echo e(route('procurement.requisitions.index')); ?>"
                            class="inline-flex items-center gap-2 rounded-md bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 text-sm font-semibold shadow-sm">
                            <i class="bi bi-x-lg"></i>
                            <?php echo e(t('Clear')); ?>

                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Requisitions List -->
        <?php if($requisitions->count() > 0): ?>
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100 mb-4">
                    <i class="bi bi-grid mr-2 text-primary-300"></i><?php echo e(t('All Requisitions')); ?>

                </h3>
                <div class="grid grid-cols-1 gap-6">
                    <?php $__currentLoopData = $requisitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requisition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white dark:bg-dark-800 rounded-lg shadow-lg dark:shadow-2xl hover:shadow-xl transition-shadow overflow-hidden">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-lg font-semibold text-slate-600 dark:text-gray-100">
                                                <a href="<?php echo e(route('procurement.requisitions.show', $requisition)); ?>"
                                                    class="hover:text-primary-600 dark:hover:text-primary-400">
                                                    <?php echo e($requisition->title); ?>

                                                </a>
                                            </h3>
                                            <?php if($requisition->priority === 'urgent'): ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                    <i class="bi bi-exclamation-triangle mr-1"></i><?php echo e(t('URGENT')); ?>

                                                </span>
                                            <?php elseif($requisition->priority === 'high'): ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200">
                                                    <?php echo e(t('HIGH')); ?>

                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-gray-400">
                                            <span class="font-mono"><?php echo e($requisition->pr_number); ?></span>
                                            <span>•</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                <?php if($requisition->status === 'draft'): ?> bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                <?php elseif($requisition->status === 'pending'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                <?php elseif($requisition->status === 'approved'): ?> bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                <?php elseif($requisition->status === 'rejected'): ?> bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 <?php endif; ?>">
                                                <?php echo e(t(ucfirst($requisition->status))); ?>

                                            </span>
                                            <span>•</span>
                                            <span><i class="bi bi-person"></i> <?php echo e($requisition->requester->name); ?></span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                                            <?php echo e(number_format($requisition->estimated_total)); ?>

                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400"><?php echo e($requisition->currency); ?></div>
                                    </div>
                                </div>

                                <?php if($requisition->description): ?>
                                    <p class="text-sm text-slate-600 dark:text-gray-400 mb-4">
                                        <?php echo e($requisition->description); ?>

                                    </p>
                                <?php endif; ?>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 p-4 bg-gray-50 dark:bg-dark-700/50 rounded-lg">
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400"><?php echo e(t('Items')); ?></div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            <?php echo e($requisition->items->count()); ?>

                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400"><?php echo e(t('Type')); ?></div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            <?php echo e(t(ucfirst($requisition->requisition_type))); ?>

                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400"><?php echo e(t('Required Date')); ?></div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            <?php echo e($requisition->required_date ? $requisition->required_date->format('d/m/Y') : '-'); ?>

                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500 dark:text-gray-400"><?php echo e(t('Created')); ?></div>
                                        <div class="text-sm font-semibold text-slate-700 dark:text-gray-200">
                                            <?php echo e($requisition->created_at->format('d/m/Y')); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('procurement.requisitions.show', $requisition)); ?>"
                                        class="flex-1 text-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                        <?php echo e(t('View Details')); ?>

                                    </a>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $requisition)): ?>
                                        <?php if($requisition->canBeEdited()): ?>
                                            <a href="<?php echo e(route('procurement.requisitions.edit', $requisition)); ?>"
                                                class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-slate-700 dark:text-gray-300 px-4 py-2 rounded text-sm font-medium transition-colors">
                                                <?php echo e(t('Edit')); ?>

                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($requisitions->links()); ?>

                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-lg bg-white dark:bg-dark-800 p-12 text-center shadow-lg dark:shadow-2xl">
                <i class="bi bi-file-text text-6xl text-gray-400 dark:text-gray-500 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-600 dark:text-gray-100 mb-2"><?php echo e(t('No requisitions found')); ?></h3>
                <p class="text-slate-600 dark:text-gray-400 mb-4">
                    <?php echo e(t('Get started by creating your first purchase requisition')); ?>

                </p>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\PurchaseRequisition::class)): ?>
                    <a href="<?php echo e(route('procurement.requisitions.create')); ?>"
                        class="inline-flex items-center gap-2 rounded-md bg-primary-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-plus-lg"></i>
                        <?php echo e(t('Add New Purchase Requisition')); ?>

                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/procurement/requisitions/index.blade.php ENDPATH**/ ?>