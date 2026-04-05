@php
    $activeAuthModal = $activeAuthModal ?? null;
    $hasModalErrors = $errors->any();
@endphp

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold fs-4" id="loginModalLabel"><i class="fas fa-key me-2 text-dark-custom" aria-hidden="true"></i>PMS Login</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pt-2 pb-4">
                @if ($activeAuthModal === 'login' && session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                @if ($activeAuthModal === 'login' && $hasModalErrors)
                    <div class="alert alert-danger small">{{ $errors->first() }}</div>
                @endif

                <form id="loginForm" action="{{ route('login.store') }}" method="post">
                    @csrf
                    <input type="hidden" name="auth_modal" value="login">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="loginIdentifier">Employee ID / Gmail</label>
                        <input
                            id="loginIdentifier"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            class="form-control rounded-3 @if ($activeAuthModal === 'login' && $errors->has('login')) is-invalid @endif"
                            placeholder="EMP-2026-001 or juan.delacruz@agency.gov"
                            required
                            autocomplete="username"
                        >
                        @if ($activeAuthModal === 'login' && $errors->has('login'))
                            <div class="invalid-feedback">{{ $errors->first('login') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="loginPassword">Password</label>
                        <input
                            id="loginPassword"
                            type="password"
                            name="password"
                            class="form-control rounded-3 @if ($activeAuthModal === 'login' && $errors->has('password')) is-invalid @endif"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                        @if ($activeAuthModal === 'login' && $errors->has('password'))
                            <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberCheck" name="remember" value="1" @checked(old('remember'))>
                            <label class="form-check-label small" for="rememberCheck">Remember me</label>
                        </div>
                        <button type="button" class="btn btn-link text-decoration-none p-0" data-bs-toggle="modal" data-bs-target="#forgotPassModal" data-bs-dismiss="modal">Forgot password?</button>
                    </div>

                    <button type="submit" class="btn w-100 py-2 text-white fw-semibold rounded-3 btn-primary-custom">Sign In</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-secondary">No account yet? <a href="#" data-bs-toggle="modal" data-bs-target="#activationModal" data-bs-dismiss="modal" class="text-decoration-none fw-semibold">Activate now</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="activationModal" tabindex="-1" aria-labelledby="activationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold fs-4" id="activationModalLabel"><i class="fas fa-user-plus me-2 text-dark-custom" aria-hidden="true"></i>Activate PMS Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pt-2 pb-4">
                @if ($activeAuthModal === 'activation' && $hasModalErrors)
                    <div class="alert alert-danger small">{{ $errors->first() }}</div>
                @endif

                <form id="activationForm" action="{{ route('register.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="auth_modal" value="activation">

                    <div class="mb-4 text-center">
                        <div class="position-relative d-inline-block">
                            <div id="profilePreviewContainer" class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto overflow-hidden" style="width: 100px; height: 100px; border: 3px solid #3b3a3a; cursor: pointer;">
                                <i id="profilePlaceholderIcon" class="fas fa-user-circle fa-4x text-secondary" style="font-size: 4rem;"></i>
                                <img id="profilePreviewImg" src="#" alt="Profile preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                            </div>
                            <label for="profilePictureInput" class="btn btn-sm btn-outline-secondary mt-2 rounded-pill" style="cursor: pointer;">
                                <i class="fas fa-camera" aria-hidden="true"></i> Upload Photo
                            </label>
                            <input
                                type="file"
                                id="profilePictureInput"
                                name="profile_photo"
                                accept="image/jpeg,image/png,image/jpg"
                                style="display: none;"
                            >
                        </div>
                        <small class="text-muted d-block mt-1">Profile picture is optional. Use JPG or PNG up to 2MB.</small>
                        @if ($activeAuthModal === 'activation' && $errors->has('profile_photo'))
                            <div class="text-danger small mt-2">{{ $errors->first('profile_photo') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="activationIdentifier"><i class="fas fa-id-badge me-1" aria-hidden="true"></i> Activation ID</label>
                        <input
                            id="activationIdentifier"
                            type="text"
                            name="activation_id"
                            value="{{ old('activation_id') }}"
                            class="form-control rounded-3 @if ($activeAuthModal === 'activation' && $errors->has('activation_id')) is-invalid @endif"
                            placeholder="EMP-2026-001 or SPVR-2026-001"
                            required
                            autocomplete="username"
                        >
                        <small class="text-muted">Employees use Employee ID. Supervisors, Department Heads, and PMT use the role code given by admin.</small>
                        @if ($activeAuthModal === 'activation' && $errors->has('activation_id'))
                            <div class="invalid-feedback">{{ $errors->first('activation_id') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="officialEmail"><i class="fas fa-envelope me-1" aria-hidden="true"></i> Official Gmail Address</label>
                        <input
                            id="officialEmail"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control rounded-3 @if ($activeAuthModal === 'activation' && $errors->has('email')) is-invalid @endif"
                            placeholder="juan.delacruz@agency.gov"
                            required
                            autocomplete="email"
                        >
                        @if ($activeAuthModal === 'activation' && $errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="activationPassword"><i class="fas fa-lock me-1" aria-hidden="true"></i> Password</label>
                        <input
                            id="activationPassword"
                            type="password"
                            name="password"
                            class="form-control rounded-3 @if ($activeAuthModal === 'activation' && $errors->has('password')) is-invalid @endif"
                            placeholder="Create a strong password"
                            required
                            autocomplete="new-password"
                        >
                        <small class="text-muted">Use at least 8 characters with 1 uppercase letter and 1 number.</small>
                        @if ($activeAuthModal === 'activation' && $errors->has('password'))
                            <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="activationPasswordConfirmation"><i class="fas fa-lock me-1" aria-hidden="true"></i> Confirm Password</label>
                        <input
                            id="activationPasswordConfirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control rounded-3"
                            placeholder="Confirm your password"
                            required
                            autocomplete="new-password"
                        >
                    </div>

                    <button type="submit" class="btn w-100 py-2 text-white fw-semibold rounded-3 btn-primary-custom" id="activateSubmitBtn">
                        <i class="fas fa-check-circle me-1" aria-hidden="true"></i> Activate Account
                    </button>
                </form>

                <div class="alert alert-info mt-3 small">
                    <i class="fas fa-shield-alt me-1" aria-hidden="true"></i>
                    Activation creates your PMS account from the synced HRMS employee record. Use your Employee ID if you are a regular employee, or the role activation code given by admin if you are a supervisor, department head, or PMT member.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="forgotPassModal" tabindex="-1" aria-labelledby="forgotPassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold fs-4" id="forgotPassModalLabel"><i class="fas fa-lock me-2 text-dark-custom" aria-hidden="true"></i>Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pt-2 pb-4">
                <p class="text-secondary small">Enter your registered official Gmail address to receive password reset instructions.</p>

                @if ($activeAuthModal === 'forgot' && session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                @if ($activeAuthModal === 'forgot' && $hasModalErrors)
                    <div class="alert alert-danger small">{{ $errors->first() }}</div>
                @endif

                <form id="forgotForm" action="{{ route('password.email') }}" method="post">
                    @csrf
                    <input type="hidden" name="auth_modal" value="forgot">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="forgotEmail">Official Gmail Address</label>
                        <input
                            id="forgotEmail"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control rounded-3 @if ($activeAuthModal === 'forgot' && $errors->has('email')) is-invalid @endif"
                            placeholder="juan.delacruz@agency.gov"
                            required
                            autocomplete="email"
                        >
                        @if ($activeAuthModal === 'forgot' && $errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn w-100 py-2 text-white fw-semibold rounded-3 btn-primary-custom">Send Reset Link</button>
                </form>

                <div class="text-center mt-3">
                    <small><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal" class="text-decoration-none">Back to Login</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const profileInput = document.getElementById('profilePictureInput');
        const profileImage = document.getElementById('profilePreviewImg');
        const placeholderIcon = document.getElementById('profilePlaceholderIcon');

        if (!profileInput || !profileImage || !placeholderIcon) {
            return;
        }

        profileInput.addEventListener('change', (event) => {
            const [file] = event.target.files || [];

            if (!file) {
                profileImage.style.display = 'none';
                profileImage.src = '#';
                placeholderIcon.style.display = 'block';

                return;
            }

            const reader = new FileReader();

            reader.onload = ({ target }) => {
                profileImage.src = target?.result ?? '#';
                profileImage.style.display = 'block';
                placeholderIcon.style.display = 'none';
            };

            reader.readAsDataURL(file);
        });
    });
</script>
