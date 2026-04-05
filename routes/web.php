<?php

use App\Http\Controllers\Admin\AuditTrailsController;
use App\Http\Controllers\Admin\DatabaseSecurityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoleAssignmentsController;
use App\Http\Controllers\Admin\GeneratePmsReportsController;
use App\Http\Controllers\Admin\HrmsImportExportController;
use App\Http\Controllers\Admin\ManageOfficesController;
use App\Http\Controllers\Admin\ManageUsersController;
use App\Http\Controllers\Admin\SendCredentialsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeptHead\ActivateAccountsController as DeptHeadActivateAccountsController;
use App\Http\Controllers\DeptHead\ConsolidateMporQarController;
use App\Http\Controllers\DeptHead\ConsolidateUnitPlansController;
use App\Http\Controllers\DeptHead\DashboardController as DeptHeadDashboardController;
use App\Http\Controllers\DeptHead\DevelopmentInterventionsController;
use App\Http\Controllers\DeptHead\EndorseSmporIpcrController as DeptHeadEndorseSmporIpcrController;
use App\Http\Controllers\DeptHead\OfficeUnitWorkPlanController;
use App\Http\Controllers\DeptHead\ReviewOpcrController as DeptHeadReviewOpcrController;
use App\Http\Controllers\DeptHead\SubmitOpcrToPmtController;
use App\Http\Controllers\Employee\AccomplishmentsController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\FeedbacksController;
use App\Http\Controllers\Employee\IpcrTargetsController;
use App\Http\Controllers\Employee\LogsController;
use App\Http\Controllers\Employee\MporController;
use App\Http\Controllers\Employee\MyTasksController;
use App\Http\Controllers\Employee\OrsTaskController;
use App\Http\Controllers\Employee\ViewFinalRatingsController;
use App\Http\Controllers\Pmt\ActivateAccountsController as PmtActivateAccountsController;
use App\Http\Controllers\Pmt\ApproveOpcrsController;
use App\Http\Controllers\Pmt\ApproveQarsController;
use App\Http\Controllers\Pmt\ApproveUnitWorkPlansController;
use App\Http\Controllers\Pmt\CalibrateRatingsController;
use App\Http\Controllers\Pmt\DashboardController as PmtDashboardController;
use App\Http\Controllers\Pmt\PerformanceGapsController;
use App\Http\Controllers\Pmt\ReleaseFinalizedRatingsController;
use App\Http\Controllers\Pmt\TopPerformersPraiseController;
use App\Http\Controllers\Pmt\ValidateAccomplishmentsController;
use App\Http\Controllers\Supervisor\ActivateAccountsController as SupervisorActivateAccountsController;
use App\Http\Controllers\Supervisor\ApproveMporController;
use App\Http\Controllers\Supervisor\AssignMonitorTasksController;
use App\Http\Controllers\Supervisor\DashboardController as SupervisorDashboardController;
use App\Http\Controllers\Supervisor\EndorseSmporIpcrController as SupervisorEndorseSmporIpcrController;
use App\Http\Controllers\Supervisor\EvaluateTasksController;
use App\Http\Controllers\Supervisor\FinalRatingsFeedbackController;
use App\Http\Controllers\Supervisor\ReviewOpcrController as SupervisorReviewOpcrController;
use App\Http\Controllers\Supervisor\UnitWorkPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');




Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/manage-users', [ManageUsersController::class, 'index'])->name('manage-users.index');
    Route::put('/manage-users/{employee}', [ManageUsersController::class, 'update'])->name('manage-users.update');
    Route::get('/manage-offices', [ManageOfficesController::class, 'index'])->name('manage-offices.index');
    Route::post('/manage-offices', [ManageOfficesController::class, 'store'])->name('manage-offices.store');
    Route::put('/manage-offices/{office}', [ManageOfficesController::class, 'update'])->name('manage-offices.update');
    Route::get('/role-assignments', [RoleAssignmentsController::class, 'index'])->name('role-assignments.index');
    Route::put('/role-assignments/{employee}', [RoleAssignmentsController::class, 'update'])->name('role-assignments.update');
    Route::get('/hrms-import-export', [HrmsImportExportController::class, 'index'])->name('hrms-import-export.index');
    Route::get('/send-credentials', [SendCredentialsController::class, 'index'])->name('send-credentials.index');
    Route::get('/audit-trails', [AuditTrailsController::class, 'index'])->name('audit-trails.index');
    Route::get('/generate-pms-reports', [GeneratePmsReportsController::class, 'index'])->name('generate-pms-reports.index');
    Route::get('/database-security', [DatabaseSecurityController::class, 'index'])->name('database-security.index');
});



Route::middleware(['auth', 'role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function (): void {
    Route::get('/dashboard', [SupervisorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/activate-accounts', [SupervisorActivateAccountsController::class, 'index'])->name('activate-accounts.index');
    Route::get('/unit-work-plan', [UnitWorkPlanController::class, 'index'])->name('unit-work-plan.index');
    Route::get('/assign-monitor-tasks', [AssignMonitorTasksController::class, 'index'])->name('assign-monitor-tasks.index');
    Route::get('/evaluate-tasks', [EvaluateTasksController::class, 'index'])->name('evaluate-tasks.index');
    Route::get('/review-opcr', [SupervisorReviewOpcrController::class, 'index'])->name('review-opcr.index');
    Route::get('/approve-mpor', [ApproveMporController::class, 'index'])->name('approve-mpor.index');
    Route::get('/endorse-smpor-ipcr', [SupervisorEndorseSmporIpcrController::class, 'index'])->name('endorse-smpor-ipcr.index');
    Route::get('/final-ratings-feedback', [FinalRatingsFeedbackController::class, 'index'])->name('final-ratings-feedback.index');
});

Route::middleware(['auth', 'role:dept_head'])->prefix('dept-head')->name('dept-head.')->group(function (): void {
    Route::get('/dashboard', [DeptHeadDashboardController::class, 'index'])->name('dashboard');
    Route::get('/activate-accounts', [DeptHeadActivateAccountsController::class, 'index'])->name('activate-accounts.index');
    Route::get('/consolidate-unit-plans', [ConsolidateUnitPlansController::class, 'index'])->name('consolidate-unit-plans.index');
    Route::get('/office-unit-work-plan', [OfficeUnitWorkPlanController::class, 'index'])->name('office-unit-work-plan.index');
    Route::get('/review-opcr', [DeptHeadReviewOpcrController::class, 'index'])->name('review-opcr.index');
    Route::get('/submit-opcr-to-pmt', [SubmitOpcrToPmtController::class, 'index'])->name('submit-opcr-to-pmt.index');
    Route::get('/consolidate-mpor-qar', [ConsolidateMporQarController::class, 'index'])->name('consolidate-mpor-qar.index');
    Route::get('/endorse-smpor-ipcr', [DeptHeadEndorseSmporIpcrController::class, 'index'])->name('endorse-smpor-ipcr.index');
    Route::get('/development-interventions', [DevelopmentInterventionsController::class, 'index'])->name('development-interventions.index');
});

Route::middleware(['auth', 'role:pmt'])->prefix('pmt')->name('pmt.')->group(function (): void {
    Route::get('/dashboard', [PmtDashboardController::class, 'index'])->name('dashboard');
    Route::get('/activate-accounts', [PmtActivateAccountsController::class, 'index'])->name('activate-accounts.index');
    Route::get('/approve-unit-work-plans', [ApproveUnitWorkPlansController::class, 'index'])->name('approve-unit-work-plans.index');
    Route::get('/approve-opcrs', [ApproveOpcrsController::class, 'index'])->name('approve-opcrs.index');
    Route::get('/approve-qars', [ApproveQarsController::class, 'index'])->name('approve-qars.index');
    Route::get('/validate-accomplishments', [ValidateAccomplishmentsController::class, 'index'])->name('validate-accomplishments.index');
    Route::get('/calibrate-ratings', [CalibrateRatingsController::class, 'index'])->name('calibrate-ratings.index');
    Route::get('/release-finalized-ratings', [ReleaseFinalizedRatingsController::class, 'index'])->name('release-finalized-ratings.index');
    Route::get('/performance-gaps', [PerformanceGapsController::class, 'index'])->name('performance-gaps.index');
    Route::get('/top-performers-praise', [TopPerformersPraiseController::class, 'index'])->name('top-performers-praise.index');
});

Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function (): void {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
    Route::get('/accomplishments', [AccomplishmentsController::class, 'index'])->name('accomplishments.index');
    Route::get('/ipcr-targets', [IpcrTargetsController::class, 'index'])->name('ipcr-targets.index');
    Route::get('/my-tasks', [MyTasksController::class, 'index'])->name('my-tasks.index');
    Route::get('/ors-task', [OrsTaskController::class, 'index'])->name('ors-task.index');
    Route::get('/logs', [LogsController::class, 'index'])->name('logs.index');
    Route::get('/mpor', [MporController::class, 'index'])->name('mpor.index');
    Route::get('/view-final-ratings', [ViewFinalRatingsController::class, 'index'])->name('view-final-ratings.index');
    Route::get('/feedbacks', [FeedbacksController::class, 'index'])->name('feedbacks.index');
});
