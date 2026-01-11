<!-- Approval Workflow Section -->
<div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            <i class="bi bi-diagram-3 mr-2 text-purple-600 dark:text-purple-400"></i>
            {{ t('Approval Workflow') }}
        </h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
            {{ t('Multi-step approval process tracking') }}
        </p>
    </div>
    <div class="p-6">
        <!-- Workflow Steps -->
        <div class="flex items-center justify-between mb-8">
            <!-- Step 1: Manager Approval -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if($leaveRequest->approval_status === 'pending_manager')
                        <div class="flex items-center justify-center w-8 h-8 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                            <i class="bi bi-clock text-yellow-600 dark:text-yellow-400"></i>
                        </div>
                    @elseif(in_array($leaveRequest->approval_status, ['pending_admin', 'approved']))
                        <div class="flex items-center justify-center w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full">
                            <i class="bi bi-check-lg text-green-600 dark:text-green-400"></i>
                        </div>
                    @else
                        <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-700 rounded-full">
                            <i class="bi bi-person text-gray-400"></i>
                        </div>
                    @endif
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ t('Manager Approval') }}</p>
                    @if($leaveRequest->manager_approved_by)
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ t('Approved by') }}: {{ $leaveRequest->managerApprovedBy->first_name ?? 'Unknown' }} {{ $leaveRequest->managerApprovedBy->last_name ?? '' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ t('On') }}: {{ $leaveRequest->manager_approved_at?->format('M d, Y H:i') }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Arrow -->
            <div class="flex-1 mx-4">
                <div class="h-px bg-gray-200 dark:bg-gray-600"></div>
            </div>

            <!-- Step 2: Admin Approval -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if($leaveRequest->approval_status === 'pending_admin')
                        <div class="flex items-center justify-center w-8 h-8 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                            <i class="bi bi-clock text-yellow-600 dark:text-yellow-400"></i>
                        </div>
                    @elseif($leaveRequest->approval_status === 'approved')
                        <div class="flex items-center justify-center w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full">
                            <i class="bi bi-check-lg text-green-600 dark:text-green-400"></i>
                        </div>
                    @else
                        <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-700 rounded-full">
                            <i class="bi bi-shield-check text-gray-400"></i>
                        </div>
                    @endif
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ t('Admin Approval') }}</p>
                    @if($leaveRequest->admin_approved_by)
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ t('Approved by') }}: {{ $leaveRequest->adminApprovedBy->first_name ?? 'Unknown' }} {{ $leaveRequest->adminApprovedBy->last_name ?? '' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ t('On') }}: {{ $leaveRequest->admin_approved_at?->format('M d, Y H:i') }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Arrow -->
            <div class="flex-1 mx-4">
                <div class="h-px bg-gray-200 dark:bg-gray-600"></div>
            </div>

            <!-- Final Status -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    @if($leaveRequest->approval_status === 'approved')
                        <div class="flex items-center justify-center w-8 h-8 bg-green-100 dark:bg-green-900 rounded-full">
                            <i class="bi bi-check-circle text-green-600 dark:text-green-400"></i>
                        </div>
                    @elseif($leaveRequest->approval_status === 'rejected')
                        <div class="flex items-center justify-center w-8 h-8 bg-red-100 dark:bg-red-900 rounded-full">
                            <i class="bi bi-x-circle text-red-600 dark:text-red-400"></i>
                        </div>
                    @else
                        <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-700 rounded-full">
                            <i class="bi bi-hourglass text-gray-400"></i>
                        </div>
                    @endif
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        @if($leaveRequest->approval_status === 'approved')
                            {{ t('Approved') }}
                        @elseif($leaveRequest->approval_status === 'rejected')
                            {{ t('Rejected') }}
                        @else
                            {{ t('Pending') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Debug Info (remove in production) -->
        @if(config('app.debug'))
            <div class="border-t border-gray-200 dark:border-dark-600 pt-4 mb-4">
                <small class="text-xs text-gray-500">
                    Debug: Current User Role: {{ auth()->user()->role ?? 'null' }} | 
                    Request Status: {{ $leaveRequest->approval_status }} |
                    User Has Employee: {{ auth()->user()->employee ? 'Yes' : 'No' }}
                </small>
            </div>
        @endif

        <!-- Action Buttons -->
        @if(auth()->user()->employee)
            <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                <!-- Manager Approval Button -->
                @if($leaveRequest->approval_status === 'pending_manager' && 
                    ((auth()->user()->role === 'hr_manager') || 
                     ($leaveRequest->employee->department && 
                      $leaveRequest->employee->department->manager_id == auth()->user()->employee->id)))
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">{{ t('Manager Action Required') }}</h4>
                        <div class="flex space-x-3">
                            <button onclick="approveByManager({{ $leaveRequest->id }})" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                                <i class="bi bi-check-lg mr-2"></i>
                                {{ t('Approve as Manager') }}
                            </button>
                            <button onclick="rejectRequest({{ $leaveRequest->id }})" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                                <i class="bi bi-x-lg mr-2"></i>
                                {{ t('Reject') }}
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Admin Approval Button -->
                @if($leaveRequest->approval_status === 'pending_admin' && 
                    auth()->user()->role === 'admin')
                    <div class="mb-4">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">{{ t('Admin Action Required') }}</h4>
                        <div class="flex space-x-3">
                            <button onclick="approveByAdmin({{ $leaveRequest->id }})" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                                <i class="bi bi-shield-check mr-2"></i>
                                {{ t('Final Approval') }}
                            </button>
                            <button onclick="rejectRequest({{ $leaveRequest->id }})" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                                <i class="bi bi-x-lg mr-2"></i>
                                {{ t('Reject') }}
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Comments Section -->
        @if($leaveRequest->manager_comments || $leaveRequest->admin_comments || $leaveRequest->rejection_reason)
            <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">{{ t('Comments & Notes') }}</h4>
                
                @if($leaveRequest->manager_comments)
                    <div class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                        <p class="text-xs font-medium text-green-800 dark:text-green-300">{{ t('Manager Comments') }}:</p>
                        <p class="text-sm text-green-700 dark:text-green-400 mt-1">{{ $leaveRequest->manager_comments }}</p>
                    </div>
                @endif
                
                @if($leaveRequest->admin_comments)
                    <div class="mb-3 p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                        <p class="text-xs font-medium text-primary-800 dark:text-primary-300">{{ t('Admin Comments') }}:</p>
                        <p class="text-sm text-primary-700 dark:text-primary-400 mt-1">{{ $leaveRequest->admin_comments }}</p>
                    </div>
                @endif
                
                @if($leaveRequest->rejection_reason)
                    <div class="mb-3 p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                        <p class="text-xs font-medium text-red-800 dark:text-red-300">{{ t('Rejection Reason') }}:</p>
                        <p class="text-sm text-red-700 dark:text-red-400 mt-1">{{ $leaveRequest->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Approval Modals -->
@include('leave-requests.partials.approval-modals')