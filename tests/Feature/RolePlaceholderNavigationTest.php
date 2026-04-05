<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeUserForRole(UserRole $role): User
{
    return $role === UserRole::Admin
        ? User::factory()->admin()->create()
        : User::factory()->create(['role' => $role]);
}

dataset('role screen routes', [
    [UserRole::Admin, 'admin.dashboard', 'Admin Dashboard'],
    [UserRole::Admin, 'admin.manage-users.index', 'Manage Users'],
    [UserRole::Admin, 'admin.manage-offices.index', 'Manage Offices'],
    [UserRole::Admin, 'admin.role-assignments.index', 'Role Assignments'],
    [UserRole::Admin, 'admin.hrms-import-export.index', 'HRMS Import/Export'],
    [UserRole::Admin, 'admin.send-credentials.index', 'Send Credentials'],
    [UserRole::Admin, 'admin.audit-trails.index', 'Audit Trails'],
    [UserRole::Admin, 'admin.generate-pms-reports.index', 'Generate PMS Reports'],
    [UserRole::Admin, 'admin.database-security.index', 'Database Security'],
    [UserRole::Supervisor, 'supervisor.dashboard', 'Supervisor Dashboard'],
    [UserRole::Supervisor, 'supervisor.activate-accounts.index', 'Activate Accounts'],
    [UserRole::Supervisor, 'supervisor.unit-work-plan.index', 'Unit Work Plan'],
    [UserRole::Supervisor, 'supervisor.assign-monitor-tasks.index', 'Assign/Monitor Tasks'],
    [UserRole::Supervisor, 'supervisor.evaluate-tasks.index', 'Evaluate Tasks'],
    [UserRole::Supervisor, 'supervisor.review-opcr.index', 'Review OPCR'],
    [UserRole::Supervisor, 'supervisor.approve-mpor.index', 'Approve MPOR'],
    [UserRole::Supervisor, 'supervisor.endorse-smpor-ipcr.index', 'Endorse SMPOR/IPCR'],
    [UserRole::Supervisor, 'supervisor.final-ratings-feedback.index', 'Final Ratings'],
    [UserRole::DeptHead, 'dept-head.dashboard', 'Department Head Dashboard'],
    [UserRole::DeptHead, 'dept-head.activate-accounts.index', 'Activate Accounts'],
    [UserRole::DeptHead, 'dept-head.consolidate-unit-plans.index', 'Consolidate Unit Plans'],
    [UserRole::DeptHead, 'dept-head.office-unit-work-plan.index', 'Office Unit Work Plan'],
    [UserRole::DeptHead, 'dept-head.review-opcr.index', 'Review OPCR'],
    [UserRole::DeptHead, 'dept-head.submit-opcr-to-pmt.index', 'Submit OPCR to PMT'],
    [UserRole::DeptHead, 'dept-head.consolidate-mpor-qar.index', 'Consolidate MPOR'],
    [UserRole::DeptHead, 'dept-head.endorse-smpor-ipcr.index', 'Endorse SMPOR/IPCR'],
    [UserRole::DeptHead, 'dept-head.development-interventions.index', 'Development Interventions'],
    [UserRole::Pmt, 'pmt.dashboard', 'PMT Dashboard'],
    [UserRole::Pmt, 'pmt.activate-accounts.index', 'Activate Accounts'],
    [UserRole::Pmt, 'pmt.approve-unit-work-plans.index', 'Approve Unit Work Plans'],
    [UserRole::Pmt, 'pmt.approve-opcrs.index', 'Approve OPCRs'],
    [UserRole::Pmt, 'pmt.approve-qars.index', 'Approve QARs'],
    [UserRole::Pmt, 'pmt.validate-accomplishments.index', 'Validate Accomplishments'],
    [UserRole::Pmt, 'pmt.calibrate-ratings.index', 'Calibrate Ratings'],
    [UserRole::Pmt, 'pmt.release-finalized-ratings.index', 'Release Finalized Ratings'],
    [UserRole::Pmt, 'pmt.performance-gaps.index', 'Performance Gaps'],
    [UserRole::Pmt, 'pmt.top-performers-praise.index', 'Top Performers'],
    [UserRole::Employee, 'employee.dashboard', 'Employee Dashboard'],
    [UserRole::Employee, 'employee.accomplishments.index', 'Accomplishments'],
    [UserRole::Employee, 'employee.ipcr-targets.index', 'IPCR Targets'],
    [UserRole::Employee, 'employee.my-tasks.index', 'My Tasks'],
    [UserRole::Employee, 'employee.ors-task.index', 'ORS Task'],
    [UserRole::Employee, 'employee.logs.index', 'Logs'],
    [UserRole::Employee, 'employee.mpor.index', 'MPOR'],
    [UserRole::Employee, 'employee.view-final-ratings.index', 'View Final Ratings'],
    [UserRole::Employee, 'employee.feedbacks.index', 'Feedbacks'],
]);

dataset('role dashboard redirects', [
    [UserRole::Admin, 'admin.dashboard'],
    [UserRole::Supervisor, 'supervisor.dashboard'],
    [UserRole::DeptHead, 'dept-head.dashboard'],
    [UserRole::Pmt, 'pmt.dashboard'],
    [UserRole::Employee, 'employee.dashboard'],
]);

dataset('wrong role routes', [
    [UserRole::Employee, 'admin.manage-users.index'],
    [UserRole::Admin, 'supervisor.unit-work-plan.index'],
    [UserRole::Supervisor, 'dept-head.review-opcr.index'],
    [UserRole::DeptHead, 'pmt.approve-qars.index'],
    [UserRole::Pmt, 'employee.accomplishments.index'],
]);

it('renders each explicit placeholder screen for the correct role', function (UserRole $role, string $routeName, string $expectedText) {
    $user = makeUserForRole($role);

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertOk()
        ->assertSee($expectedText);
})->with('role screen routes');

it('redirects dashboard to the authenticated users role dashboard', function (UserRole $role, string $expectedRoute) {
    $user = makeUserForRole($role);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route($expectedRoute));
})->with('role dashboard redirects');

it('forbids explicit role routes for the wrong role', function (UserRole $role, string $routeName) {
    $user = makeUserForRole($role);

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertForbidden();
})->with('wrong role routes');

it('returns not found for unknown old catch all screen paths', function () {
    $admin = makeUserForRole(UserRole::Admin);

    $this->actingAs($admin)
        ->get('/admin/not-a-real-screen')
        ->assertNotFound();
});
