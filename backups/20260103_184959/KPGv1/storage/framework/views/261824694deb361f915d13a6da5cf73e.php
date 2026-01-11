<?php $__env->startSection('title', 'Leave Requests - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2
                class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-calendar-x mr-2"></i>
                <?php echo e(t('Leave Requests')); ?>

            </h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                <i class="bi bi-info-circle mr-1"></i>
                <?php echo e(t('Manage employee leave requests and approvals')); ?>

            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:ml-4 md:mt-0">
            <a href="<?php echo e(route('leave-requests.approvers')); ?>" 
               class="inline-flex items-center rounded-md bg-purple-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-purple-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-600">
                <i class="bi bi-diagram-3 mr-2"></i>
                <?php echo e(t('View Approvers')); ?>

            </a>
            <a href="<?php echo e(route('leave-requests.create')); ?>" 
               class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                <i class="bi bi-plus-lg mr-2"></i>
                <?php echo e(t('Request Leave')); ?>

            </a>
        </div>
    </div>

    <!-- Stats cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">
        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-clock-history text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                <?php echo e(t('Pending Manager')); ?>

                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($stats['pending_manager'] ?? 0); ?>

                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-hourglass-split text-primary-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                <?php echo e(t('Pending Admin')); ?>

                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($stats['pending_admin'] ?? 0); ?>

                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                <?php echo e(t('Approved')); ?>

                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($stats['approved'] ?? 0); ?>

                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-x-circle text-red-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                <?php echo e(t('Rejected')); ?>

                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($stats['rejected'] ?? 0); ?>

                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-calendar-event text-primary-400 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                <?php echo e(t('On Leave Today')); ?>

                            </dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($stats['on_leave_today'] ?? 0); ?>

                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div>
                <select name="status" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value=""><?php echo e(t('All Status')); ?></option>
                    <option value="pending_manager" <?php echo e(request('status') == 'pending_manager' ? 'selected' : ''); ?>><?php echo e(t('Pending Manager')); ?></option>
                    <option value="pending_admin" <?php echo e(request('status') == 'pending_admin' ? 'selected' : ''); ?>><?php echo e(t('Pending Admin')); ?></option>
                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>><?php echo e(t('Approved')); ?></option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>><?php echo e(t('Rejected')); ?></option>
                </select>
            </div>
            <div>
                <select name="leave_type" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value=""><?php echo e(t('All Leave Types')); ?></option>
                    <?php $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type->id); ?>" <?php echo e(request('leave_type') == $type->id ? 'selected' : ''); ?>>
                            <?php echo e($type->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <select name="department" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value=""><?php echo e(t('All Departments')); ?></option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($department->id); ?>" <?php echo e(request('department') == $department->id ? 'selected' : ''); ?>>
                            <?php echo e($department->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <input type="text" name="search" placeholder="<?php echo e(t('Search employees...')); ?>" 
                       value="<?php echo e(request('search')); ?>"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
            </div>
            <div>
                <select name="overall_status" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                    <option value=""><?php echo e(t('All Overall Status')); ?></option>
                    <option value="pending" <?php echo e(request('overall_status') == 'pending' ? 'selected' : ''); ?>><?php echo e(t('Pending')); ?></option>
                    <option value="approved" <?php echo e(request('overall_status') == 'approved' ? 'selected' : ''); ?>><?php echo e(t('Approved')); ?></option>
                    <option value="on_leave" <?php echo e(request('overall_status') == 'on_leave' ? 'selected' : ''); ?>><?php echo e(t('On Leave')); ?></option>
                    <option value="rejected" <?php echo e(request('overall_status') == 'rejected' ? 'selected' : ''); ?>><?php echo e(t('Rejected')); ?></option>
                </select>
            </div>
            <div>
                <button type="submit" 
                        class="w-full inline-flex justify-center items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                    <i class="bi bi-search mr-2"></i>
                    <?php echo e(t('Filter')); ?>

                </button>
            </div>
        </form>
    </div>

    <!-- Leave Requests Table -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                <?php echo e(t('Leave Requests')); ?> (<?php echo e($leaveRequests->total()); ?> <?php echo e(t('total')); ?>)
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-700">
                <thead class="bg-gray-50 dark:bg-dark-600">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-person-lines-fill mr-1"></i>
                            <?php echo e(t('Employee')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar2 mr-1"></i>
                            <?php echo e(t('Leave Type')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-clock mr-1"></i>
                            <?php echo e(t('Duration')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar-range mr-1"></i>
                            <?php echo e(t('Dates')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-clipboard-check mr-1"></i>
                            <?php echo e(t('Approval Status')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-calendar-check mr-1"></i>
                            <?php echo e(t('Applied')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-flag-checkered mr-1"></i>
                            <?php echo e(t('Status')); ?>

                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <i class="bi bi-gear-fill"></i>
                            <?php echo e(t('Actions')); ?>

                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-700">
                    <?php $__empty_1 = true; $__currentLoopData = $leaveRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full" 
                                             src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($request->employee->first_name . ' ' . $request->employee->last_name)); ?>&background=6366f1&color=fff" 
                                             alt="<?php echo e($request->employee->first_name); ?> <?php echo e($request->employee->last_name); ?>">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            <?php echo e($request->employee->first_name); ?> <?php echo e($request->employee->last_name); ?>

                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <?php echo e($request->employee->department->name ?? t('No Department')); ?>

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-gray-100"><?php echo e($request->leaveType->name); ?></div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <?php echo e($request->leaveType->is_paid ? t('Paid') : t('Unpaid')); ?>

                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                <?php echo e($request->days_requested); ?> <?php echo e($request->days_requested == 1 ? t('day') : t('days')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-gray-100">
                                    <?php echo e($request->start_date->format('M d, Y')); ?>

                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    <?php echo e(t('to')); ?> <?php echo e($request->end_date->format('M d, Y')); ?>

                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($request->approval_status === 'pending_manager'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php elseif($request->approval_status === 'pending_admin'): ?> bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                                    <?php elseif($request->approval_status === 'approved'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($request->approval_status === 'rejected'): ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 <?php endif; ?>">
                                    <?php if($request->approval_status === 'pending_manager'): ?>
                                        <i class="bi bi-clock mr-1"></i><?php echo e(t('Pending Manager')); ?>

                                    <?php elseif($request->approval_status === 'pending_admin'): ?>
                                        <i class="bi bi-hourglass-split mr-1"></i><?php echo e(t('Pending Admin')); ?>

                                    <?php elseif($request->approval_status === 'approved'): ?>
                                        <i class="bi bi-check-circle mr-1"></i><?php echo e(t('Approved')); ?>

                                    <?php elseif($request->approval_status === 'rejected'): ?>
                                        <i class="bi bi-x-circle mr-1"></i><?php echo e(t('Rejected')); ?>

                                    <?php else: ?>
                                        <?php echo e(ucfirst($request->approval_status)); ?>

                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                <?php echo e($request->created_at->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                    // Determine overall status based on approval_status
                                    $overallStatus = match($request->approval_status) {
                                        'pending_manager', 'pending_admin' => 'pending',
                                        'approved' => 'active',
                                        'rejected' => 'rejected',
                                        default => 'unknown'
                                    };
                                    
                                    // Check if leave is currently active (ongoing)
                                    $isActive = $request->approval_status === 'approved' && 
                                               now()->between($request->start_date, $request->end_date);
                                    
                                    if ($isActive) {
                                        $overallStatus = 'on_leave';
                                    }
                                ?>
                                
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    <?php if($overallStatus === 'pending'): ?> bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                                    <?php elseif($overallStatus === 'active'): ?> bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                                    <?php elseif($overallStatus === 'on_leave'): ?> bg-primary-100 text-primary-800 dark:bg-primary-900/50 dark:text-primary-300
                                    <?php elseif($overallStatus === 'rejected'): ?> bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300
                                    <?php else: ?> bg-gray-100 text-gray-800 dark:bg-gray-900/50 dark:text-gray-300 <?php endif; ?>">
                                    
                                    <?php if($overallStatus === 'pending'): ?>
                                        <i class="bi bi-hourglass mr-1"></i><?php echo e(t('Pending')); ?>

                                    <?php elseif($overallStatus === 'active'): ?>
                                        <i class="bi bi-check-circle mr-1"></i><?php echo e(t('Approved')); ?>

                                        <?php if($request->start_date > now()): ?>
                                            <small class="block text-gray-500 dark:text-gray-400 mt-0.5">
                                                <?php echo e(t('Starts in')); ?> <?php echo e(now()->diffInDays($request->start_date)); ?> <?php echo e(t('days')); ?>

                                            </small>
                                        <?php endif; ?>
                                    <?php elseif($overallStatus === 'on_leave'): ?>
                                        <i class="bi bi-person-walking mr-1"></i><?php echo e(t('On Leave')); ?>

                                        <small class="block text-gray-500 dark:text-gray-400 mt-0.5">
                                            <?php echo e(t('Ends in')); ?> <?php echo e(now()->diffInDays($request->end_date)); ?> <?php echo e(t('days')); ?>

                                        </small>
                                    <?php elseif($overallStatus === 'rejected'): ?>
                                        <i class="bi bi-x-circle mr-1"></i><?php echo e(t('Rejected')); ?>

                                    <?php else: ?>
                                        <i class="bi bi-question-circle mr-1"></i><?php echo e(t('Unknown')); ?>

                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <!-- View Button -->
                                    <a href="<?php echo e(route('leave-requests.show', $request)); ?>" 
                                       class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-50 hover:bg-primary-100 dark:bg-primary-900/50 dark:text-primary-300 dark:hover:bg-primary-900/75"
                                       title="<?php echo e(t('View Details')); ?>">
                                        <i class="bi bi-eye mr-1"></i>
                                        <?php echo e(t('View')); ?>

                                    </a>

                                    <!-- Edit Button (only for pending requests by owner) -->
                                    <?php if(in_array($request->approval_status, ['pending_manager']) && auth()->user()->employee && $request->employee_id === auth()->user()->employee->id): ?>
                                        <a href="<?php echo e(route('leave-requests.edit', $request)); ?>" 
                                           class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-indigo-700 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/50 dark:text-indigo-300 dark:hover:bg-indigo-900/75"
                                           title="<?php echo e(t('Edit Request')); ?>">
                                            <i class="bi bi-pencil mr-1"></i>
                                            <?php echo e(t('Edit')); ?>

                                        </a>
                                    <?php endif; ?>

                                    <!-- Manager Approval Buttons -->
                                    <?php if($request->approval_status === 'pending_manager' && 
                                        ((auth()->user()->role === 'hr_manager') || 
                                         (auth()->user()->employee && 
                                          $request->employee->department && 
                                          $request->employee->department->manager_id && 
                                          $request->employee->department->manager_id == auth()->user()->employee->id))): ?>
                                        <button onclick="approveByManager(<?php echo e($request->id); ?>)" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-green-700 bg-green-50 hover:bg-green-100 dark:bg-green-900/50 dark:text-green-300 dark:hover:bg-green-900/75"
                                                title="<?php echo e(t('Approve as Manager')); ?>">
                                            <i class="bi bi-check-lg mr-1"></i>
                                            <?php echo e(t('Approve')); ?>

                                        </button>
                                        <button onclick="rejectRequest(<?php echo e($request->id); ?>)" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900/75"
                                                title="<?php echo e(t('Reject Request')); ?>">
                                            <i class="bi bi-x-lg mr-1"></i>
                                            <?php echo e(t('Reject')); ?>

                                        </button>
                                    <?php endif; ?>

                                    <!-- Admin Approval Buttons -->
                                    <?php if($request->approval_status === 'pending_admin' && 
                                        auth()->user()->role === 'admin'): ?>
                                        <button onclick="approveByAdmin(<?php echo e($request->id); ?>)" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-primary-700 bg-primary-50 hover:bg-primary-100 dark:bg-primary-900/50 dark:text-primary-300 dark:hover:bg-primary-900/75"
                                                title="<?php echo e(t('Final Approval')); ?>">
                                            <i class="bi bi-shield-check mr-1"></i>
                                            <?php echo e(t('Final Approve')); ?>

                                        </button>
                                        <button onclick="rejectRequest(<?php echo e($request->id); ?>)" 
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900/75"
                                                title="<?php echo e(t('Reject Request')); ?>">
                                            <i class="bi bi-x-lg mr-1"></i>
                                            <?php echo e(t('Reject')); ?>

                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <i class="bi bi-calendar-event text-4xl mb-4 block text-gray-300 dark:text-gray-600"></i>
                                <?php echo e(t('No leave requests found.')); ?>

                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($leaveRequests->hasPages()): ?>
            <div class="px-6 py-3 border-t border-gray-200 dark:border-dark-700">
                <?php echo e($leaveRequests->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Include approval modals -->
<?php echo $__env->make('leave-requests.partials.approval-modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
// Functions for Manager approval workflow
function approveByManager(leaveRequestId) {
    const modal = document.getElementById('managerApprovalModal');
    const form = document.getElementById('managerApprovalForm');
    form.action = `/leave-requests/${leaveRequestId}/approve-manager`;
    modal.classList.remove('hidden');
}

function approveByAdmin(leaveRequestId) {
    const modal = document.getElementById('adminApprovalModal');
    const form = document.getElementById('adminApprovalForm');
    form.action = `/leave-requests/${leaveRequestId}/approve-admin`;
    modal.classList.remove('hidden');
}

function rejectRequest(leaveRequestId) {
    const modal = document.getElementById('rejectionModal');
    const form = document.getElementById('rejectionForm');
    form.action = `/leave-requests/${leaveRequestId}/reject`;
    modal.classList.remove('hidden');
}

function closeManagerModal() {
    document.getElementById('managerApprovalModal').classList.add('hidden');
    document.getElementById('manager_comments').value = '';
}

function closeAdminModal() {
    document.getElementById('adminApprovalModal').classList.add('hidden');
    document.getElementById('admin_comments').value = '';
}

function closeRejectionModal() {
    document.getElementById('rejectionModal').classList.add('hidden');
    document.getElementById('rejection_reason').value = '';
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    const modals = ['managerApprovalModal', 'adminApprovalModal', 'rejectionModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/leave-requests/index.blade.php ENDPATH**/ ?>