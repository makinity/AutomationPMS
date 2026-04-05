@if (request()->routeIs('admin.role-assignments.*'))
    @foreach ($employees as $employee)
        @php
            $assignedRole = $employee->assigned_role;
            $isActivated = (bool) $employee->user;
        @endphp
        <div class="modal fade" id="viewAccessModal{{ $employee->id }}" tabindex="-1" aria-labelledby="viewAccessModalLabel{{ $employee->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <p class="modal-section-label mb-1">Access Overview</p>
                            <h2 class="modal-title fs-5 fw-bold mb-0" id="viewAccessModalLabel{{ $employee->id }}">{{ $employee->full_name }}</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Official Gmail</div>
                                    <div class="modal-detail-value">{{ $employee->official_email }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Assigned Role</div>
                                    <div class="modal-detail-value">{{ $assignedRole->label() }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Activation Mode</div>
                                    <div class="modal-detail-value">{{ $assignedRole->requiresActivationCode() ? 'Admin-issued role code' : 'Employee ID self-activation' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Activation Identifier</div>
                                    <div class="modal-detail-value">
                                        @if ($assignedRole->requiresActivationCode())
                                            {{ $employee->role_activation_code ?: 'Will generate on next save' }}
                                        @else
                                            {{ $employee->employee_number }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Account Status</div>
                                    <div class="modal-detail-value">{{ $isActivated ? 'Activated' : 'Pending Activation' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Runtime Role</div>
                                    <div class="modal-detail-value">{{ $employee->user?->role?->label() ?? 'Not created yet' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-custom rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#editAccessModal{{ $employee->id }}">Edit Access</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editAccessModal{{ $employee->id }}" tabindex="-1" aria-labelledby="editAccessModalLabel{{ $employee->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <form method="post" action="{{ route('admin.role-assignments.update', $employee) }}">
                        @csrf
                        @method('put')
                        <input type="hidden" name="modal_target" value="editAccessModal{{ $employee->id }}">

                        <div class="modal-header">
                            <div>
                                <p class="modal-section-label mb-1">Edit Access</p>
                                <h2 class="modal-title fs-5 fw-bold mb-0" id="editAccessModalLabel{{ $employee->id }}">{{ $employee->full_name }}</h2>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="assigned-role-{{ $employee->id }}" class="form-label fw-semibold">Assigned Role</label>
                                    <select name="assigned_role" id="assigned-role-{{ $employee->id }}" class="form-select">
                                        @foreach ($roles as $roleOption)
                                            <option value="{{ $roleOption->value }}" @selected($assignedRole === $roleOption)>{{ $roleOption->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="modal-detail-card">
                                        <div class="modal-section-label">Current Activation Identifier</div>
                                        <div class="modal-detail-value">
                                            @if ($assignedRole->requiresActivationCode())
                                                {{ $employee->role_activation_code ?: 'Will generate on save' }}
                                            @else
                                                {{ $employee->employee_number }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="modal-detail-card">
                                        <div class="modal-section-label">Current Account Status</div>
                                        <div class="modal-detail-value">{{ $isActivated ? 'Activated' : 'Pending Activation' }}</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="small text-secondary">
                                        Managerial roles automatically use one-time activation codes. Regular employees continue to use their employee number and official Gmail.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer d-flex justify-content-between flex-wrap gap-2">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                            <div class="d-flex flex-wrap gap-2">
                                @if ($assignedRole->requiresActivationCode() && ! $isActivated)
                                    <button type="submit" name="regenerate_code" value="1" class="btn btn-outline-secondary rounded-pill px-4">Reset Code</button>
                                @endif
                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Save Access</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif

@if (request()->routeIs('admin.manage-users.*'))
    @foreach ($employees as $employee)
        <div class="modal fade" id="viewEmployeeModal{{ $employee->id }}" tabindex="-1" aria-labelledby="viewEmployeeModalLabel{{ $employee->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <p class="modal-section-label mb-1">Employee Overview</p>
                            <h2 class="modal-title fs-5 fw-bold mb-0" id="viewEmployeeModalLabel{{ $employee->id }}">{{ $employee->full_name }}</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Employee ID</div>
                                    <div class="modal-detail-value">{{ $employee->employee_number }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Official Gmail</div>
                                    <div class="modal-detail-value">{{ $employee->official_email }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Office</div>
                                    <div class="modal-detail-value">{{ $employee->office?->name ?? 'Unassigned' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Position Title</div>
                                    <div class="modal-detail-value">{{ $employee->position_title ?: 'Not set' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Employment Status</div>
                                    <div class="modal-detail-value">{{ str($employee->employment_status)->replace('_', ' ')->title() }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Assigned Role</div>
                                    <div class="modal-detail-value">{{ $employee->assigned_role->label() }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Runtime Account</div>
                                    <div class="modal-detail-value">
                                        @if ($employee->user)
                                            {{ $employee->user->is_active ? 'Active' : 'Inactive' }}
                                        @else
                                            Pending Activation
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Activated At</div>
                                    <div class="modal-detail-value">{{ $employee->user?->activated_at?->format('M d, Y g:i A') ?? 'Not activated yet' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Last Login</div>
                                    <div class="modal-detail-value">{{ $employee->user?->last_login_at?->format('M d, Y g:i A') ?? 'Never logged in' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">HRMS Sync</div>
                                    <div class="modal-detail-value">{{ $employee->hrms_synced_at?->format('M d, Y g:i A') ?? 'Not synced' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('admin.role-assignments.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Role Settings</a>
                        <button type="button" class="btn btn-primary-custom rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#editEmployeeModal{{ $employee->id }}">Edit Employee</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editEmployeeModal{{ $employee->id }}" tabindex="-1" aria-labelledby="editEmployeeModalLabel{{ $employee->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <form method="post" action="{{ route('admin.manage-users.update', $employee) }}">
                        @csrf
                        @method('put')
                        <input type="hidden" name="modal_target" value="editEmployeeModal{{ $employee->id }}">

                        <div class="modal-header">
                            <div>
                                <p class="modal-section-label mb-1">Edit Employee</p>
                                <h2 class="modal-title fs-5 fw-bold mb-0" id="editEmployeeModalLabel{{ $employee->id }}">{{ $employee->full_name }}</h2>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="office-{{ $employee->id }}" class="form-label fw-semibold">Office</label>
                                    <select name="office_id" id="office-{{ $employee->id }}" class="form-select">
                                        <option value="">Unassigned</option>
                                        @foreach ($offices as $office)
                                            <option value="{{ $office->id }}" @selected($employee->office_id === $office->id)>{{ $office->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="employment-status-{{ $employee->id }}" class="form-label fw-semibold">Employment Status</label>
                                    <select name="employment_status" id="employment-status-{{ $employee->id }}" class="form-select">
                                        @foreach ($employmentStatuses as $employmentStatus)
                                            <option value="{{ $employmentStatus }}" @selected($employee->employment_status === $employmentStatus)>
                                                {{ str($employmentStatus)->replace('_', ' ')->title() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="position-title-{{ $employee->id }}" class="form-label fw-semibold">Position Title</label>
                                    <input
                                        type="text"
                                        name="position_title"
                                        id="position-title-{{ $employee->id }}"
                                        class="form-control"
                                        value="{{ $employee->position_title }}"
                                        placeholder="Enter position title"
                                    >
                                </div>

                                <div class="col-12">
                                    <div class="modal-detail-card">
                                        <div class="modal-section-label">Runtime Account</div>
                                        @if ($employee->user)
                                            <div class="mt-3">
                                                <label for="user-status-{{ $employee->id }}" class="form-label fw-semibold">Account Status</label>
                                                <select name="user_is_active" id="user-status-{{ $employee->id }}" class="form-select">
                                                    <option value="1" @selected($employee->user->is_active)>Active</option>
                                                    <option value="0" @selected(! $employee->user->is_active)>Inactive</option>
                                                </select>
                                            </div>
                                        @else
                                            <div class="modal-detail-value">No runtime account exists yet. Employee must activate first.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Save User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif

@if (request()->routeIs('admin.manage-offices.*'))
    <div class="modal fade" id="createOfficeModal" tabindex="-1" aria-labelledby="createOfficeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <form method="post" action="{{ route('admin.manage-offices.store') }}">
                    @csrf
                    <input type="hidden" name="modal_target" value="createOfficeModal">

                    <div class="modal-header">
                        <div>
                            <p class="modal-section-label mb-1">Create Office</p>
                            <h2 class="modal-title fs-5 fw-bold mb-0" id="createOfficeModalLabel">New office record</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="officeCode" class="form-label fw-semibold">Office Code</label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="officeCode" name="code" value="{{ old('code') }}" required>
                            </div>
                            <div class="col-md-8">
                                <label for="officeName" class="form-label fw-semibold">Office Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="officeName" name="name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-12">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="officeIsActive" name="is_active" @checked(old('is_active', true))>
                                    <label class="form-check-label" for="officeIsActive">
                                        Set office as active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Create Office</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($offices as $office)
        <div class="modal fade" id="viewOfficeModal{{ $office->id }}" tabindex="-1" aria-labelledby="viewOfficeModalLabel{{ $office->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <p class="modal-section-label mb-1">Office Overview</p>
                            <h2 class="modal-title fs-5 fw-bold mb-0" id="viewOfficeModalLabel{{ $office->id }}">{{ $office->name }}</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Office Code</div>
                                    <div class="modal-detail-value">{{ $office->code }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Status</div>
                                    <div class="modal-detail-value">{{ $office->is_active ? 'Active' : 'Inactive' }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="modal-detail-card">
                                    <div class="modal-section-label">Linked Employees</div>
                                    <div class="modal-detail-value">{{ $office->employees_count }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-custom rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#editOfficeModal{{ $office->id }}">Edit Office</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editOfficeModal{{ $office->id }}" tabindex="-1" aria-labelledby="editOfficeModalLabel{{ $office->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <form method="post" action="{{ route('admin.manage-offices.update', $office) }}">
                        @csrf
                        @method('put')
                        <input type="hidden" name="modal_target" value="editOfficeModal{{ $office->id }}">

                        <div class="modal-header">
                            <div>
                                <p class="modal-section-label mb-1">Edit Office</p>
                                <h2 class="modal-title fs-5 fw-bold mb-0" id="editOfficeModalLabel{{ $office->id }}">{{ $office->name }}</h2>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="office-code-{{ $office->id }}" class="form-label fw-semibold">Office Code</label>
                                    <input type="text" id="office-code-{{ $office->id }}" name="code" class="form-control" value="{{ $office->code }}" required>
                                </div>
                                <div class="col-md-8">
                                    <label for="office-name-{{ $office->id }}" class="form-label fw-semibold">Office Name</label>
                                    <input type="text" id="office-name-{{ $office->id }}" name="name" class="form-control" value="{{ $office->name }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="office-status-{{ $office->id }}" class="form-label fw-semibold">Status</label>
                                    <select name="is_active" id="office-status-{{ $office->id }}" class="form-select">
                                        <option value="1" @selected($office->is_active)>Active</option>
                                        <option value="0" @selected(! $office->is_active)>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Save Office</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif
