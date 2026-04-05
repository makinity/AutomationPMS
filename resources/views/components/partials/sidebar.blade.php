@php
    $role = auth()->user()?->role;
    $currentRole = $role instanceof \BackedEnum ? $role->value : $role;
@endphp

<!-- Sidebar - Role-Based Navigation -->
<aside class="sidebar" id="sidebar">
    <div class="brand d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-chart-line text-white fs-3"></i>
            <span class="text-white fw-bold fs-5">AutoPMS<span class="text-warning">&reg;</span></span>
        </div>
        <button type="button" class="btn btn-link text-white sidebar-close d-md-none" id="sidebarClose" aria-label="Close sidebar">
            <i class="fas fa-times fs-5"></i>
        </button>
    </div>

    @if ($currentRole === 'admin')
        <!-- ==================== ADMIN MODULE ==================== -->
        <div class="role-section" data-role="admin">
            <div class="role-header px-2 mt-3 mb-2">
                <small class="text-white-50 text-uppercase fw-semibold">Admin Panel</small>
            </div>
            <nav class="nav flex-column px-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('admin.manage-users.index') }}" class="nav-link"><i class="fas fa-users-cog"></i> Manage Users</a>
                <a href="{{ route('admin.manage-offices.index') }}" class="nav-link"><i class="fas fa-building"></i> Manage Offices</a>
                <a href="{{ route('admin.role-assignments.index') }}" class="nav-link"><i class="fas fa-user-tag"></i> Role Assignments</a>
                <a href="{{ route('admin.hrms-import-export.index') }}" class="nav-link"><i class="fas fa-file-import"></i> HRMS Import/Export</a>
                <a href="{{ route('admin.send-credentials.index') }}" class="nav-link"><i class="fas fa-envelope"></i> Send Credentials</a>
                <a href="{{ route('admin.audit-trails.index') }}" class="nav-link"><i class="fas fa-history"></i> Audit Trails</a>
                <a href="{{ route('admin.generate-pms-reports.index') }}" class="nav-link"><i class="fas fa-file-alt"></i> Generate PMS Reports</a>
                <a href="{{ route('admin.database-security.index') }}" class="nav-link"><i class="fas fa-database"></i> Database Security</a>
            </nav>
        </div>
    @endif

    @if ($currentRole === 'supervisor')
        <!-- ==================== SUPERVISOR MODULE ==================== -->
        <div class="role-section" data-role="supervisor">
            <div class="role-header px-2 mt-3 mb-2">
                <small class="text-white-50 text-uppercase fw-semibold">Supervisor Panel</small>
            </div>
            <nav class="nav flex-column px-2">
                <a href="{{ route('supervisor.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('supervisor.activate-accounts.index') }}" class="nav-link"><i class="fas fa-user-check"></i> Activate Accounts</a>
                <a href="{{ route('supervisor.unit-work-plan.index') }}" class="nav-link"><i class="fas fa-clipboard-list"></i> Unit Work Plan</a>
                <a href="{{ route('supervisor.assign-monitor-tasks.index') }}" class="nav-link"><i class="fas fa-tasks"></i> Assign/Monitor Tasks</a>
                <a href="{{ route('supervisor.evaluate-tasks.index') }}" class="nav-link"><i class="fas fa-chart-line"></i> Evaluate Tasks (Q/Q/T)</a>
                <a href="{{ route('supervisor.review-opcr.index') }}" class="nav-link"><i class="fas fa-file-alt"></i> Review OPCR</a>
                <a href="{{ route('supervisor.approve-mpor.index') }}" class="nav-link"><i class="fas fa-check-double"></i> Approve MPOR</a>
                <a href="{{ route('supervisor.endorse-smpor-ipcr.index') }}" class="nav-link"><i class="fas fa-file-signature"></i> Endorse SMPOR/IPCR</a>
                <a href="{{ route('supervisor.final-ratings-feedback.index') }}" class="nav-link"><i class="fas fa-star"></i> Final Ratings & Feedback</a>
            </nav>
        </div>
    @endif

    @if ($currentRole === 'dept_head')
        <!-- ==================== DEPARTMENT HEAD MODULE ==================== -->
        <div class="role-section" data-role="dept-head">
            <div class="role-header px-2 mt-3 mb-2">
                <small class="text-white-50 text-uppercase fw-semibold">Department Head Panel</small>
            </div>
            <nav class="nav flex-column px-2">
                <a href="{{ route('dept-head.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('dept-head.activate-accounts.index') }}" class="nav-link"><i class="fas fa-user-check"></i> Activate Accounts</a>
                <a href="{{ route('dept-head.consolidate-unit-plans.index') }}" class="nav-link"><i class="fas fa-layer-group"></i> Consolidate Unit Plans</a>
                <a href="{{ route('dept-head.office-unit-work-plan.index') }}" class="nav-link"><i class="fas fa-file-contract"></i> Office Unit Work Plan</a>
                <a href="{{ route('dept-head.review-opcr.index') }}" class="nav-link"><i class="fas fa-chart-bar"></i> Review OPCR</a>
                <a href="{{ route('dept-head.submit-opcr-to-pmt.index') }}" class="nav-link"><i class="fas fa-paper-plane"></i> Submit OPCR to PMT</a>
                <a href="{{ route('dept-head.consolidate-mpor-qar.index') }}" class="nav-link"><i class="fas fa-file-excel"></i> Consolidate MPOR -&gt; QAR</a>
                <a href="{{ route('dept-head.endorse-smpor-ipcr.index') }}" class="nav-link"><i class="fas fa-check-circle"></i> Endorse SMPOR/IPCR</a>
                <a href="{{ route('dept-head.development-interventions.index') }}" class="nav-link"><i class="fas fa-graduation-cap"></i> Development Interventions</a>
            </nav>
        </div>
    @endif

    @if ($currentRole === 'pmt')
        <!-- ==================== PMT MODULE ==================== -->
        <div class="role-section" data-role="pmt">
            <div class="role-header px-2 mt-3 mb-2">
                <small class="text-white-50 text-uppercase fw-semibold">PMT Panel</small>
            </div>
            <nav class="nav flex-column px-2">
                <a href="{{ route('pmt.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('pmt.activate-accounts.index') }}" class="nav-link"><i class="fas fa-user-check"></i> Activate Accounts</a>
                <a href="{{ route('pmt.approve-unit-work-plans.index') }}" class="nav-link"><i class="fas fa-check-square"></i> Approve Unit Work Plans</a>
                <a href="{{ route('pmt.approve-opcrs.index') }}" class="nav-link"><i class="fas fa-check-double"></i> Approve OPCRs</a>
                <a href="{{ route('pmt.approve-qars.index') }}" class="nav-link"><i class="fas fa-check-circle"></i> Approve QARs</a>
                <a href="{{ route('pmt.validate-accomplishments.index') }}" class="nav-link"><i class="fas fa-clipboard-check"></i> Validate Accomplishments</a>
                <a href="{{ route('pmt.calibrate-ratings.index') }}" class="nav-link"><i class="fas fa-sliders-h"></i> Calibrate Ratings</a>
                <a href="{{ route('pmt.release-finalized-ratings.index') }}" class="nav-link"><i class="fas fa-trophy"></i> Release Finalized Ratings</a>
                <a href="{{ route('pmt.performance-gaps.index') }}" class="nav-link"><i class="fas fa-chart-line"></i> Performance Gaps</a>
                <a href="{{ route('pmt.top-performers-praise.index') }}" class="nav-link"><i class="fas fa-medal"></i> Top Performers -&gt; PRAISE</a>
            </nav>
        </div>
    @endif

    @if ($currentRole === 'employee')
        <!-- ==================== EMPLOYEE MODULE ==================== -->
        <div class="role-section" data-role="employee">
            <div class="role-header px-2 mt-3 mb-2">
                <small class="text-white-50 text-uppercase fw-semibold">Employee Panel</small>
            </div>
            <nav class="nav flex-column px-2">
                <a href="{{ route('employee.dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('employee.accomplishments.index') }}" class="nav-link"><i class="fas fa-bullseye"></i> Accomplishments</a>
                <a href="{{ route('employee.ipcr-targets.index') }}" class="nav-link"><i class="fas fa-bullseye"></i> IPCR Targets</a>
                <a href="{{ route('employee.my-tasks.index') }}" class="nav-link"><i class="fas fa-list-check"></i> My Tasks</a>
                <a href="{{ route('employee.ors-task.index') }}" class="nav-link"><i class="fas fa-clock"></i> ORS Task</a>
                <a href="{{ route('employee.logs.index') }}" class="nav-link"><i class="fas fa-play"></i> Logs</a>
                <a href="{{ route('employee.mpor.index') }}" class="nav-link"><i class="fas fa-file-alt"></i> MPOR</a>
                <a href="{{ route('employee.view-final-ratings.index') }}" class="nav-link"><i class="fas fa-star"></i> View Final Ratings</a>
                <a href="{{ route('employee.feedbacks.index') }}" class="nav-link"><i class="fas fa-comment-dots"></i> Feedbacks</a>
            </nav>
        </div>
    @endif
</aside>
