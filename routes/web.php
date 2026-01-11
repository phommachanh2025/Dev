<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Lang;
use App\Http\Controllers\{
    DashboardController,
    EmployeeController,
    DepartmentController,
    LeaveRequestController,
    AttendanceController,
    PayrollController,
    PerformanceReviewController,
    PerformanceAppraisalController,
    UserController,
    RoleController,
    ReportController,
    HealthCheckController,
    SettingsController,
    AuthController,
    ResignationController,
    ExitInterviewController,
    FinalSettlementController,
    BenefitController,
    DeductionController,
    JobPostingController,
    CandidateController,
    JobApplicationController,
    JobTitleController,
    EmploymentTypeController,
    BankController,
    LeaveTypeController,
    AssetController,
    AssetCategoryController,
    AssetLocationController,
    SupplierController,
    TrainingProgramController,
    ProjectController,
    ProjectTaskController,
    ProjectTimeLogController,
    ProjectExpenseController,
    ProjectDocumentController,
    ProjectMilestoneController,
    ProjectCommentController
};

// Health Check (Public - for monitoring tools)
Route::get('/health', [HealthCheckController::class, 'check'])->name('health.check');

// Authentication Routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
})->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:'.config('app.max_login_attempts', 5).',1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Alternative logout method (GET) for fallback cases
Route::get('/logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login')->with('success', 'Logged out successfully');
})->name('logout.get');

// CSRF Token Refresh Route (requires authentication)
Route::middleware('auth')->get('/refresh-csrf', function () {
    return response()->json([
        'csrf_token' => csrf_token(),
        'authenticated' => true
    ]);
})->name('refresh-csrf');

// Theme API Routes (using regular web routes for session auth)
Route::middleware(['auth', 'web'])->prefix('settings')->group(function () {
    Route::get('/api/theme', [App\Http\Controllers\Api\SettingsController::class, 'getTheme'])->name('api.settings.theme.get');
    Route::put('/api/theme', [App\Http\Controllers\Api\SettingsController::class, 'updateTheme'])->name('api.settings.theme.update');
});

// Language switching
Route::post('/set-language', function (Illuminate\Http\Request $request) {
    $locale = $request->input('locale');
    if (in_array($locale, ['lo', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('set-language');

// Authenticated Routes
Route::middleware(['auth', 'web'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Employee Management
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/{employee}/employees.edit', [EmployeeController::class, 'edit'])->name('employees.edit');

    // Department Management
    Route::resource('departments', DepartmentController::class);

    // Master Data Management
    Route::resource('job-titles', JobTitleController::class);
    Route::resource('employment-types', EmploymentTypeController::class);
    Route::resource('banks', BankController::class);
    Route::resource('leave-types', LeaveTypeController::class);

    // Leave Management
    Route::resource('leave-requests', LeaveRequestController::class);
    Route::get('/leave-requests-approvers', [LeaveRequestController::class, 'approvers'])->name('leave-requests.approvers');

    // Critical leave request actions with audit logging
    Route::middleware(['audit'])->group(function () {
        Route::get('/leave-requests/create', [LeaveRequestController::class, 'create'])->name('leave-requests.create');
        Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
        Route::post('/leave-requests/{leaveRequest}/approve-manager', [LeaveRequestController::class, 'approveByManager'])->name('leave-requests.approve-manager');
        Route::post('/leave-requests/{leaveRequest}/approve-admin', [LeaveRequestController::class, 'approveByAdmin'])->name('leave-requests.approve-admin');
        Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    });

    // Attendance Management
    Route::get('/attendance/dashboard', [AttendanceController::class, 'dashboard'])->name('attendance.dashboard');
    Route::resource('attendance', AttendanceController::class);
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');


    // Payroll Management
    Route::resource('payroll', PayrollController::class);

    // Critical payroll actions with audit logging
    Route::middleware(['audit'])->group(function () {
        Route::post('/payroll/{payroll}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
        Route::post('/payroll/{payroll}/mark-as-paid', [PayrollController::class, 'markAsPaid'])->name('payroll.mark-as-paid');
        Route::post('/payroll/generate-monthly', [PayrollController::class, 'generateMonthly'])->name('payroll.generate-monthly');
    });

    // Payslip Routes
    Route::get('/payroll/{payroll}/payslip', [PayrollController::class, 'downloadPayslip'])->name('payroll.payslip');
    Route::get('/payroll/payslips/generate', [PayrollController::class, 'generatePayslips'])->name('payroll.payslips.generate');

    // Performance Reviews
    Route::resource('performance-reviews', PerformanceReviewController::class);
    Route::patch('/performance-reviews/{performanceReview}/status', [PerformanceReviewController::class, 'updateStatus'])->name('performance-reviews.update-status');
    Route::get('/performance-reviews/{performanceReview}/export', [PerformanceReviewController::class, 'exportPdf'])->name('performance-reviews.export');

    // User Management (Admin only)
    Route::group(['middleware' => ['auth']], function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // Role Management (Admin only)
    Route::group(['middleware' => ['auth']], function () {
        Route::get('roles/permissions', [RoleController::class, 'permissions'])->name('roles.permissions');
        Route::resource('roles', RoleController::class);
    });
    Route::group(['middleware' => ['auth']], function () {
        Route::get('reports', [ReportController::class, 'index']);
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/employees', [ReportController::class, 'employees'])->name('employees');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/payroll', [ReportController::class, 'payroll'])->name('payroll');
        Route::get('/leaves', [ReportController::class, 'leaves'])->name('leaves');
        Route::get('/departments', [ReportController::class, 'departments'])->name('departments');
        Route::get('/employee-analytics', [ReportController::class, 'employeeAnalytics'])->name('employee-analytics');
    });

    // Data Export Routes
    Route::get('/export/employees', [EmployeeController::class, 'export'])->name('export.employees');
    Route::get('/export/employees-pdf', [ReportController::class, 'exportEmployeesPdf'])->name('export.employees-pdf');
    Route::get('/export/employees-excel', [ReportController::class, 'exportEmployeesExcel'])->name('export.employees-excel');
    Route::get('/export/attendance', [AttendanceController::class, 'export'])->name('export.attendance');
    Route::get('/export/payroll', [PayrollController::class, 'export'])->name('export.payroll');
    Route::get('/export/leaves', [ReportController::class, 'exportLeaves'])->name('export.leaves');

    // Phase 1: Exit Management Routes
    // Place specific routes BEFORE resource route to prevent conflict
    Route::get('/resignations/exit-interviews', [ExitInterviewController::class, 'index'])->name('exit-interviews.index');
    Route::get('/resignations/exit-interviews/pending', [ExitInterviewController::class, 'pending'])->name('exit-interviews.pending');
    Route::get('/resignations/final-settlements', [FinalSettlementController::class, 'index'])->name('final-settlements.index');
    Route::get('/resignations/final-settlements/pending', [FinalSettlementController::class, 'pending'])->name('final-settlements.pending');

    Route::resource('resignations', ResignationController::class);
    Route::post('/resignations/{resignation}/approve', [ResignationController::class, 'approve'])->name('resignations.approve');
    Route::post('/resignations/{resignation}/reject', [ResignationController::class, 'reject'])->name('resignations.reject');
    Route::post('/resignations/{resignation}/complete', [ResignationController::class, 'complete'])->name('resignations.complete');
    Route::get('/resignations/{resignation}/export', [ResignationController::class, 'export'])->name('resignations.export');

    // Exit Interview Routes - Create for specific resignation
    Route::get('/resignations/{resignation}/exit-interview/create', [ExitInterviewController::class, 'create'])->name('exit-interviews.create');
    Route::post('/resignations/{resignation}/exit-interview', [ExitInterviewController::class, 'store'])->name('exit-interviews.store');
    Route::get('/exit-interviews/{exitInterview}', [ExitInterviewController::class, 'show'])->name('exit-interviews.show');
    Route::get('/exit-interviews/{exitInterview}/edit', [ExitInterviewController::class, 'edit'])->name('exit-interviews.edit');
    Route::put('/exit-interviews/{exitInterview}', [ExitInterviewController::class, 'update'])->name('exit-interviews.update');
    Route::delete('/exit-interviews/{exitInterview}', [ExitInterviewController::class, 'destroy'])->name('exit-interviews.destroy');

    // Final Settlement Routes
    Route::post('/resignations/{resignation}/final-settlements', [FinalSettlementController::class, 'store'])->name('final-settlements.store');
    Route::get('/resignations/{resignation}/final-settlements/create', [FinalSettlementController::class, 'create'])->name('final-settlements.create');
    Route::get('/final-settlements/{finalSettlement}', [FinalSettlementController::class, 'show'])->name('final-settlements.show');
    Route::get('/final-settlements/{finalSettlement}/edit', [FinalSettlementController::class, 'edit'])->name('final-settlements.edit');
    Route::put('/final-settlements/{finalSettlement}', [FinalSettlementController::class, 'update'])->name('final-settlements.update');
    Route::post('/final-settlements/{finalSettlement}/mark-as-paid', [FinalSettlementController::class, 'markAsPaid'])->name('final-settlements.mark-as-paid');
    Route::delete('/final-settlements/{finalSettlement}', [FinalSettlementController::class, 'destroy'])->name('final-settlements.destroy');

    // Benefits Management Routes
    Route::resource('benefits', BenefitController::class);
    Route::post('/benefits/{benefit}/toggle-active', [BenefitController::class, 'toggleActive'])->name('benefits.toggle-active');

    // Deductions Management Routes
    Route::resource('deductions', DeductionController::class);
    Route::post('/deductions/{deduction}/toggle-active', [DeductionController::class, 'toggleActive'])->name('deductions.toggle-active');

    // Phase 2: Recruitment Management Routes
    Route::resource('job-postings', JobPostingController::class);
    Route::post('/job-postings/{jobPosting}/close', [JobPostingController::class, 'close'])->name('job-postings.close');
    Route::post('/job-postings/{jobPosting}/reopen', [JobPostingController::class, 'reopen'])->name('job-postings.reopen');

    Route::resource('candidates', CandidateController::class);
    Route::post('/candidates/{candidate}/update-status', [CandidateController::class, 'updateStatus'])->name('candidates.update-status');

    Route::resource('job-applications', JobApplicationController::class)->only(['index', 'show', 'destroy']);
    Route::post('/job-applications/{jobApplication}/approve', [JobApplicationController::class, 'approve'])->name('job-applications.approve');
    Route::post('/job-applications/{jobApplication}/reject', [JobApplicationController::class, 'reject'])->name('job-applications.reject');
    Route::post('/job-applications/{jobApplication}/schedule-interview', [JobApplicationController::class, 'scheduleInterview'])->name('job-applications.schedule-interview');
    Route::post('/job-applications/{jobApplication}/update-status', [JobApplicationController::class, 'updateStatus'])->name('job-applications.update-status');

    // PDF Export Routes
    Route::get('/export/top-earners-pdf', [ReportController::class, 'exportTopEarnersPdf'])->name('export.top-earners-pdf');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/initialize', [SettingsController::class, 'initializeDefaults'])->name('settings.initialize');

    // Phase 3: Training & Development
    Route::resource('training-programs', TrainingProgramController::class);
    Route::post('/training-programs/{trainingProgram}/enroll', [TrainingProgramController::class, 'enroll'])->name('training-programs.enroll');
    Route::post('/training-programs/{trainingProgram}/unenroll', [TrainingProgramController::class, 'unenroll'])->name('training-programs.unenroll');

    // Phase 3: Performance Management
    Route::resource('performance-appraisals', PerformanceAppraisalController::class);
    Route::post('/performance-appraisals/{performanceAppraisal}/submit', [PerformanceAppraisalController::class, 'submit'])->name('performance-appraisals.submit');
    Route::post('/performance-appraisals/{performanceAppraisal}/approve', [PerformanceAppraisalController::class, 'approve'])->name('performance-appraisals.approve');
    Route::post('/performance-appraisals/{performanceAppraisal}/reject', [PerformanceAppraisalController::class, 'reject'])->name('performance-appraisals.reject');

    // Phase 4: Project Management System
    Route::prefix('projects')->name('projects.')->group(function () {
        // Project Routes
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');

        // Team Management
        Route::post('/{project}/team/assign', [ProjectController::class, 'assignTeam'])->name('team.assign');
        Route::post('/{project}/team/remove', [ProjectController::class, 'removeTeam'])->name('team.remove');

        // Progress Update
        Route::post('/{project}/progress/update', [ProjectController::class, 'updateProgress'])->name('progress.update');

        // Task Routes (nested under project)
        Route::prefix('/{project}/tasks')->name('tasks.')->group(function () {
            Route::get('/', [ProjectTaskController::class, 'index'])->name('index');
            Route::post('/', [ProjectTaskController::class, 'store'])->name('store');
            Route::get('/{task}', [ProjectTaskController::class, 'show'])->name('show');
            Route::put('/{task}', [ProjectTaskController::class, 'update'])->name('update');
            Route::delete('/{task}', [ProjectTaskController::class, 'destroy'])->name('destroy');
            Route::post('/{task}/assign', [ProjectTaskController::class, 'assign'])->name('assign');
            Route::post('/{task}/complete', [ProjectTaskController::class, 'complete'])->name('complete');
            Route::post('/{task}/status', [ProjectTaskController::class, 'updateStatus'])->name('update-status');
            Route::get('/status/{status}', [ProjectTaskController::class, 'byStatus'])->name('by-status');
        });

        // Time Log Routes (nested under project)
        Route::prefix('/{project}/time-logs')->name('time-logs.')->group(function () {
            Route::get('/', [ProjectTimeLogController::class, 'index'])->name('index');
            Route::post('/', [ProjectTimeLogController::class, 'store'])->name('store');
            Route::put('/{timeLog}', [ProjectTimeLogController::class, 'update'])->name('update');
            Route::delete('/{timeLog}', [ProjectTimeLogController::class, 'destroy'])->name('destroy');
            Route::post('/{timeLog}/approve', [ProjectTimeLogController::class, 'approve'])->name('approve');
            Route::post('/{timeLog}/reject', [ProjectTimeLogController::class, 'reject'])->name('reject');
        });

        // Expense Routes (nested under project)
        Route::prefix('/{project}/expenses')->name('expenses.')->group(function () {
            Route::get('/', [ProjectExpenseController::class, 'index'])->name('index');
            Route::post('/', [ProjectExpenseController::class, 'store'])->name('store');
            Route::put('/{expense}', [ProjectExpenseController::class, 'update'])->name('update');
            Route::delete('/{expense}', [ProjectExpenseController::class, 'destroy'])->name('destroy');
            Route::post('/{expense}/approve', [ProjectExpenseController::class, 'approve'])->name('approve');
            Route::post('/{expense}/reject', [ProjectExpenseController::class, 'reject'])->name('reject');
        });

        // Document Routes (nested under project)
        Route::prefix('/{project}/documents')->name('documents.')->group(function () {
            Route::get('/', [ProjectDocumentController::class, 'index'])->name('index');
            Route::post('/', [ProjectDocumentController::class, 'store'])->name('store');
            Route::delete('/{document}', [ProjectDocumentController::class, 'destroy'])->name('destroy');
            Route::get('/{document}/download', [ProjectDocumentController::class, 'download'])->name('download');
            Route::get('/versions/{title}', [ProjectDocumentController::class, 'versions'])->name('versions');
        });

        // Milestone Routes (nested under project)
        Route::prefix('/{project}/milestones')->name('milestones.')->group(function () {
            Route::get('/', [ProjectMilestoneController::class, 'index'])->name('index');
            Route::post('/', [ProjectMilestoneController::class, 'store'])->name('store');
            Route::get('/{milestone}', [ProjectMilestoneController::class, 'show'])->name('show');
            Route::put('/{milestone}', [ProjectMilestoneController::class, 'update'])->name('update');
            Route::delete('/{milestone}', [ProjectMilestoneController::class, 'destroy'])->name('destroy');
            Route::post('/{milestone}/complete', [ProjectMilestoneController::class, 'complete'])->name('complete');
            Route::post('/{milestone}/progress', [ProjectMilestoneController::class, 'updateProgress'])->name('progress');
        });

        // Comment Routes (nested under project)
        Route::prefix('/{project}/comments')->name('comments.')->group(function () {
            Route::get('/', [ProjectCommentController::class, 'index'])->name('index');
            Route::post('/', [ProjectCommentController::class, 'store'])->name('store');
            Route::put('/{comment}', [ProjectCommentController::class, 'update'])->name('update');
            Route::delete('/{comment}', [ProjectCommentController::class, 'destroy'])->name('destroy');
        });
    });

    // Phase 3: Leave Management
    Route::resource('leave-requests', LeaveRequestController::class);
    Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');

    // Phase 3: Compliance
    Route::get('/compliance', [ComplianceController::class, 'index'])->name('compliance.index');
    Route::get('/compliance/checklists', [ComplianceController::class, 'checklists'])->name('compliance.checklists');
    Route::post('/compliance/checklists/{checklist}/update', [ComplianceController::class, 'updateChecklist'])->name('compliance.checklists.update');
    Route::get('/compliance/audit-logs', [ComplianceController::class, 'auditLogs'])->name('compliance.audit-logs');

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // Asset Management System
    Route::resource('assets', AssetController::class);
    Route::resource('asset-categories', AssetCategoryController::class);
    Route::resource('asset-locations', AssetLocationController::class);
    Route::resource('suppliers', SupplierController::class);
});

// Debug route for testing translations
Route::get('/test-translation', function () {
    $enTranslations = include base_path('lang/en/app.php');
    $loTranslations = include base_path('lang/lo/app.php');

    return [
        'current_locale' => app()->getLocale(),
        'test_translation' => __('app.customer_management'),
        'test_direct_key' => __('dashboard'),
        'test_messages' => __('messages.customer_management'),
        'test_lang_function' => Lang::get('messages.customer_management'),
        'test_trans_function' => trans('messages.customer_management'),
        'test_manual_load' => app('translator')->get('messages.customer_management', [], app()->getLocale()),
        'test_helper_function' => t('customer_management'),
        'direct_translations' => [
            'en_direct' => $enTranslations['customer_management'] ?? 'NOT FOUND',
            'lo_direct' => $loTranslations['customer_management'] ?? 'NOT FOUND',
        ],
        'trans_helper' => [
            'en' => trans('app.customer_management', [], 'en'),
            'lo' => trans('app.customer_management', [], 'lo'),
        ],
        'session_locale' => session('locale'),
        'config_locale' => config('app.locale'),
        'fallback_locale' => config('app.fallback_locale'),
        'lang_files_exist' => [
            'en' => file_exists(base_path('lang/en/app.php')),
            'lo' => file_exists(base_path('lang/lo/app.php')),
        ],
        'laravel_lang_path' => base_path('lang'),
        'file_contents_sample' => [
            'en_keys' => array_slice(array_keys($enTranslations), 0, 5),
            'lo_keys' => array_slice(array_keys($loTranslations), 0, 5),
        ]
    ];
});
