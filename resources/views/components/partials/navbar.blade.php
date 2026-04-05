@php
    $user = auth()->user();
@endphp

<!-- Top Navigation -->
    <nav class="top-navbar d-flex align-items-center justify-content-between">
        <button class="btn btn-light menu-toggle" id="menuToggle" type="button" style="display: none;" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="flex-grow-1"></div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link text-dark position-relative">
                <i class="fas fa-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
            </button>
            <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fs-4"></i>
                    <span class="d-none d-sm-inline">{{ $user?->name ?? 'User' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-secondary text-uppercase">{{ $user?->role?->label() ?? 'Authenticated User' }}</span></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                    @if ($user?->hasRole('admin'))
                        <li><a class="dropdown-item" href="{{ route('admin.role-assignments.index') }}"><i class="fas fa-user-tag me-2"></i>Role Assignments</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
