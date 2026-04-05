@extends('layouts.app')

@section('styles')
    <style>
        .users-shell {
            max-width: 1380px;
        }
        .admin-surface {
            background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
        }
        .metric-card,
        .list-panel,
        .standalone-panel {
            border: 1px solid #dbe3ef;
            border-radius: 1.5rem;
            background-color: #fff;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.06);
        }
        .metric-card {
            padding: 1.2rem;
            height: 100%;
        }
        .metric-label,
        .section-kicker,
        .modal-section-label {
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6f7e95;
        }
        .metric-value {
            margin-top: 0.35rem;
            font-size: 1.75rem;
            font-weight: 700;
            color: #172033;
        }
        .list-panel,
        .standalone-panel {
            padding: 1rem;
        }
        .table-scroll {
            max-height: calc(100vh - 24rem);
            overflow: auto;
            scrollbar-gutter: stable;
        }
        .table-scroll::-webkit-scrollbar {
            width: 0.55rem;
            height: 0.55rem;
        }
        .table-scroll::-webkit-scrollbar-thumb {
            background-color: #c5d0df;
            border-radius: 999px;
        }
        .admin-table {
            min-width: 760px;
        }
        .admin-table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: #f8fbff;
            color: #5b6d87;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom-width: 1px;
        }
        .admin-table td,
        .admin-table th {
            vertical-align: middle;
        }
        .row-title {
            font-weight: 700;
            color: #172033;
        }
        .badge-soft {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            background-color: #eef3fb;
            color: #41506a;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .btn-primary-custom {
            background-color: #3b3a3a;
            color: #fff;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #2a2a2a;
            color: #fff;
        }
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .modal-detail-card {
            height: 100%;
            padding: 1rem;
            border: 1px solid #e1e8f2;
            border-radius: 1rem;
            background-color: #fbfcfe;
        }
        .modal-detail-value {
            margin-top: 0.35rem;
            color: #172033;
            font-weight: 600;
        }
        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 0.9rem;
        }
        .modal-header,
        .modal-footer {
            border-color: #e5ebf4;
        }
        @media (max-width: 767.98px) {
            .table-scroll {
                max-height: none;
            }
            .action-buttons {
                justify-content: flex-start;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid users-shell">
        <div class="card border-0 shadow-lg rounded-4 admin-surface">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <p class="text-uppercase text-secondary small fw-semibold mb-1">Admin Module</p>
                        <h1 class="h4 fw-bold mb-1">Manage Users</h1>
                        <p class="text-secondary mb-0">Review employee records in a simple list, then open row-level modals for view and edit actions.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">Back to Dashboard</a>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl-3">
                        <div class="metric-card">
                            <div class="metric-label">Employees</div>
                            <div class="metric-value">{{ $employees->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="metric-card">
                            <div class="metric-label">Activated Accounts</div>
                            <div class="metric-value">{{ $employees->filter(fn ($employee) => $employee->user)->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="metric-card">
                            <div class="metric-label">Inactive Accounts</div>
                            <div class="metric-value">{{ $employees->filter(fn ($employee) => $employee->user && ! $employee->user->is_active)->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="metric-card">
                            <div class="metric-label">Standalone Users</div>
                            <div class="metric-value">{{ $standaloneUsers->count() }}</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="section-kicker mb-1">Employee Masterlist</p>
                    <h2 class="h5 fw-bold mb-1">Basic employee list</h2>
                    <p class="text-secondary mb-0">The list only shows the essentials now. Open the view modal for the full employee record.</p>
                </div>

                <div class="list-panel mb-4">
                    <div class="table-scroll">
                        <table class="table table-hover align-middle admin-table mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Office</th>
                                    <th>Employment</th>
                                    <th>Account Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employees as $employee)
                                    <tr>
                                        <td>
                                            <div class="row-title">{{ $employee->full_name }}</div>
                                            <div class="small text-secondary">{{ $employee->employee_number }}</div>
                                        </td>
                                        <td>{{ $employee->office?->name ?? 'Unassigned' }}</td>
                                        <td>
                                            <span class="badge-soft">{{ str($employee->employment_status)->replace('_', ' ')->title() }}</span>
                                        </td>
                                        <td>
                                            @if ($employee->user)
                                                <span class="badge {{ $employee->user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                    {{ $employee->user->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            @else
                                                <span class="badge text-bg-warning">Pending Activation</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#viewEmployeeModal{{ $employee->id }}">
                                                    View
                                                </button>
                                                <button type="button" class="btn btn-primary-custom btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editEmployeeModal{{ $employee->id }}">
                                                    Edit
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="standalone-panel">
                    <p class="section-kicker mb-1">Standalone System Users</p>
                    <h2 class="h6 fw-bold mb-3">Accounts without linked employee records</h2>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($standaloneUsers as $systemUser)
                                    <tr>
                                        <td>{{ $systemUser->name }}</td>
                                        <td>{{ $systemUser->email }}</td>
                                        <td>{{ $systemUser->role->label() }}</td>
                                        <td>
                                            <span class="badge {{ $systemUser->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                {{ $systemUser->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">No standalone system users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.modals.modal')
@endsection

@section('scripts')
    @if ($errors->any() && old('modal_target'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalId = @json(old('modal_target'));

                if (!modalId || !window.bootstrap) {
                    return;
                }

                const modalElement = document.getElementById(modalId);

                if (!modalElement) {
                    return;
                }

                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            });
        </script>
    @endif
@endsection
