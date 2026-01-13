<?php $__env->startSection('title', t('User Management')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-people-fill text-primary-600 mr-3"></i>
                    <?php echo e(t('User Management')); ?>

                </h2>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create_users')): ?>
                    <a href="<?php echo e(route('users.create')); ?>"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-person-plus mr-2"></i>
                        <?php echo e(t('Add New User')); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Search Users')); ?>

                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" id="search"
                            placeholder="<?php echo e(t('Search by name, email, or employee code...')); ?>"
                            value="<?php echo e(request('search')); ?>"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Role')); ?>

                    </label>
                    <select name="role" id="role"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                        <option value=""><?php echo e(t('All Roles')); ?></option>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role); ?>" <?php echo e(request('role') == $role ? 'selected' : ''); ?>>
                                <?php echo e(ucfirst($role)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?php echo e(t('Status')); ?>

                    </label>
                    <select name="status" id="status"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                        <option value=""><?php echo e(t('All Status')); ?></option>
                        <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>><?php echo e(t('Active')); ?>

                        </option>
                        <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>
                            <?php echo e(t('Inactive')); ?></option>
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="flex-1 inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                        <i class="bi bi-search mr-1"></i>
                        <?php echo e(t('Search')); ?>

                    </button>
                    <?php if(request()->hasAny(['search', 'role', 'status'])): ?>
                        <a href="<?php echo e(route('users.index')); ?>"
                            class="inline-flex justify-center items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                            <i class="bi bi-x-lg mr-1"></i>
                            <?php echo e(t('Clear')); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Users table -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <!-- Results header -->
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            <?php echo e(t('Users')); ?>

                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                                (<?php echo e($users->total()); ?> <?php echo e(t('total')); ?>

                                <?php if(request()->hasAny(['search', 'role', 'status'])): ?>
                                    , <?php echo e($users->count()); ?> <?php echo e(t('shown')); ?>

                                <?php endif; ?>
                                )
                            </span>
                        </h3>
                        <?php if(request('search')): ?>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                <?php echo e(t('Search results for')); ?>: "<strong><?php echo e(request('search')); ?></strong>"
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-person mr-1"></i>
                                    <?php echo e(t('User')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-shield-check mr-1"></i>
                                    <?php echo e(t('Role')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-card-text mr-1"></i>
                                    <?php echo e(t('Employee ID')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-toggle-on mr-1"></i>
                                    <?php echo e(t('Status')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-calendar-event mr-1"></i>
                                    <?php echo e(t('Hire Date')); ?>

                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <i class="bi bi-gear mr-1"></i>
                                    <?php echo e(t('Actions')); ?>

                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full"
                                                    src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($user->full_name)); ?>&background=ea580c&color=fff"
                                                    alt="<?php echo e($user->full_name); ?>">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    <?php echo e($user->full_name); ?>

                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    <?php echo e($user->email); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">
                                            <?php if(!empty($user->getRoleNames())): ?>
                                                <?php $__currentLoopData = $user->getRoleNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <label class="badge badge-success"><?php echo e($v); ?></label>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?php echo e($user->employee ? $user->employee->employee_code : t('N/A')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($user->is_active): ?>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                                <?php echo e(t('Active')); ?>

                                            </span>
                                        <?php else: ?>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">
                                                <?php echo e(t('Inactive')); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?php echo e($user->employee && $user->employee->hire_date ? $user->employee->hire_date->format('M d, Y') : t('N/A')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex space-x-1">
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_users')): ?>
                                                <a href="<?php echo e(route('users.show', $user)); ?>"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="View User">
                                                    <i class="bi bi-eye mr-1"></i>
                                                    <?php echo e(t('View')); ?>

                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit_users')): ?>
                                                <a href="<?php echo e(route('users.edit', $user)); ?>"
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-100 hover:bg-primary-200 dark:text-primary-400 dark:bg-primary-900 dark:hover:bg-primary-800"
                                                    title="Edit User">
                                                    <i class="bi bi-pencil mr-1"></i>
                                                    <?php echo e(t('Edit')); ?>

                                                </a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete_users')): ?>
                                                <?php if($user->id !== auth()->id()): ?>
                                                    <form method="POST" action="<?php echo e(route('users.toggle-status', $user)); ?>"
                                                        class="inline">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md <?php echo e($user->is_active ? 'text-yellow-700 bg-yellow-100 hover:bg-yellow-200 dark:text-yellow-400 dark:bg-yellow-900 dark:hover:bg-yellow-800' : 'text-green-700 bg-green-100 hover:bg-green-200 dark:text-green-400 dark:bg-green-900 dark:hover:bg-green-800'); ?>"
                                                            title="<?php echo e($user->is_active ? 'Deactivate' : 'Activate'); ?> User">
                                                            <i
                                                                class="bi bi-toggle-<?php echo e($user->is_active ? 'on' : 'off'); ?> mr-1"></i>
                                                            <?php echo e($user->is_active ? t('Disable') : t('Enable')); ?>

                                                        </button>
                                                    </form>

                                                    <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>"
                                                        class="inline"
                                                        onsubmit="return confirm('<?php echo e(t('confirm_delete_user')); ?>')">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 dark:text-red-400 dark:bg-red-900 dark:hover:bg-red-800"
                                                            title="Delete User">
                                                            <i class="bi bi-trash mr-1"></i>
                                                            <?php echo e(t('Delete')); ?>

                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-4 whitespace-nowrap text-center text-gray-500 dark:text-gray-400">
                                        <?php echo e(t('No users found.')); ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($users->links()); ?>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Focus on search input when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');

            // Focus search input on Ctrl+F or Cmd+F
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.select();
                }

                // Clear search on Escape when input is focused
                if (e.key === 'Escape' && document.activeElement === searchInput) {
                    searchInput.value = '';
                }
            });

            // Auto-submit form after typing stops (debounced search)
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const form = this.closest('form');

                searchTimeout = setTimeout(function() {
                    form.submit();
                }, 800); // Wait 800ms after user stops typing
            });

            // Highlight search terms in results
            const searchTerm = '<?php echo e(request('search')); ?>';
            if (searchTerm) {
                highlightSearchTerms(searchTerm);
            }
        });

        function highlightSearchTerms(term) {
            if (!term || term.length < 2) return;

            const tableRows = document.querySelectorAll('tbody tr');
            const regex = new RegExp(`(${term})`, 'gi');

            tableRows.forEach(row => {
                const textNodes = [];
                const walker = document.createTreeWalker(
                    row,
                    NodeFilter.SHOW_TEXT,
                    null,
                    false
                );

                let node;
                while (node = walker.nextNode()) {
                    if (node.parentElement.tagName !== 'SCRIPT' &&
                        node.parentElement.tagName !== 'STYLE') {
                        textNodes.push(node);
                    }
                }

                textNodes.forEach(textNode => {
                    if (regex.test(textNode.textContent)) {
                        const highlightedHTML = textNode.textContent.replace(regex,
                            '<span class="bg-yellow-200 dark:bg-yellow-900 text-yellow-900 dark:text-yellow-200 px-1 rounded font-medium">$1</span>'
                        );
                        const wrapper = document.createElement('span');
                        wrapper.innerHTML = highlightedHTML;
                        textNode.parentNode.replaceChild(wrapper, textNode);
                    }
                });
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/resources/views/users/index.blade.php ENDPATH**/ ?>