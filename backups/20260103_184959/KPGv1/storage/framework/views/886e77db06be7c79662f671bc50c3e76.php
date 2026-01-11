<!-- Manager Approval Modal -->
<div id="managerApprovalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 dark:bg-green-900">
                <i class="bi bi-check-lg text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100"><?php echo e(t('Manager Approval')); ?></h3>
                <div class="mt-4">
                    <form id="managerApprovalForm" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-4">
                            <label for="manager_comments" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <?php echo e(t('Comments (Optional)')); ?>

                            </label>
                            <textarea id="manager_comments" name="manager_comments" rows="3" 
                                    class="block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"
                                    placeholder="<?php echo e(t('Add any comments about this approval...')); ?>"></textarea>
                        </div>
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                                <i class="bi bi-check-lg mr-2"></i>
                                <?php echo e(t('Approve')); ?>

                            </button>
                            <button type="button" onclick="closeManagerModal()"
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                                <?php echo e(t('Cancel')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Approval Modal -->
<div id="adminApprovalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-primary-100 dark:bg-primary-900">
                <i class="bi bi-shield-check text-primary-600 dark:text-primary-400 text-xl"></i>
            </div>
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100"><?php echo e(t('Final Approval')); ?></h3>
                <div class="mt-4">
                    <form id="adminApprovalForm" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-4">
                            <label for="admin_comments" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <?php echo e(t('Comments (Optional)')); ?>

                            </label>
                            <textarea id="admin_comments" name="admin_comments" rows="3" 
                                    class="block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"
                                    placeholder="<?php echo e(t('Add any comments about this final approval...')); ?>"></textarea>
                        </div>
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                                <i class="bi bi-shield-check mr-2"></i>
                                <?php echo e(t('Final Approve')); ?>

                            </button>
                            <button type="button" onclick="closeAdminModal()"
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                                <?php echo e(t('Cancel')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejectionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900">
                <i class="bi bi-x-lg text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100"><?php echo e(t('Reject Leave Request')); ?></h3>
                <div class="mt-4">
                    <form id="rejectionForm" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-4">
                            <label for="rejection_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <?php echo e(t('Rejection Reason')); ?> <span class="text-red-500">*</span>
                            </label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                    class="block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 dark:bg-dark-700 dark:text-gray-100"
                                    placeholder="<?php echo e(t('Please provide a reason for rejecting this leave request...')); ?>"></textarea>
                        </div>
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                                <i class="bi bi-x-lg mr-2"></i>
                                <?php echo e(t('Reject')); ?>

                            </button>
                            <button type="button" onclick="closeRejectionModal()"
                                    class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                                <?php echo e(t('Cancel')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
</script><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/leave-requests/partials/approval-modals.blade.php ENDPATH**/ ?>