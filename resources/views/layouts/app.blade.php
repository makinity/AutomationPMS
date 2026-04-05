<!DOCTYPE html>
<html lang="en">
    @include('components.partials.header')
<body>

    @include('components.partials.sidebar')
    <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

    @include('components.partials.navbar')
    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- ============================================== -->
    <!-- ACTIVATION MODAL - With Profile Picture, Full Name, Employee ID, Gmail, Password -->
    <!-- ============================================== -->
    <div class="modal fade" id="activationModal" tabindex="-1" aria-labelledby="activationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold fs-4" id="activationModalLabel">
                        <i class="fas fa-user-plus me-2 text-dark-custom" style="color:#3b3a3a;"></i>Activate PMS Account
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pt-2 pb-4">
                    <p class="text-secondary small mb-3">Create your PMS account. All fields marked with * are required.</p>

                    <form id="activationForm">
                        <!-- Profile Picture Upload -->
                        <div class="mb-4 text-center">
                            <div class="position-relative d-inline-block">
                                <div id="profilePreviewContainer" class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto overflow-hidden" style="width: 100px; height: 100px; border: 3px solid #3b3a3a; cursor: pointer;">
                                    <i id="profilePlaceholderIcon" class="fas fa-user-circle fa-4x text-secondary" style="font-size: 4rem;"></i>
                                    <img id="profilePreviewImg" src="#" alt="Profile preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                </div>
                                <label for="profilePictureInput" class="btn btn-sm btn-outline-secondary mt-2 rounded-pill" style="cursor: pointer;">
                                    <i class="fas fa-camera"></i> Upload Photo
                                </label>
                                <input type="file" id="profilePictureInput" accept="image/jpeg, image/png, image/jpg, image/webp" style="display: none;">
                            </div>
                            <small class="text-muted d-block mt-1">Profile picture (optional, max 2MB)</small>
                        </div>

                        <!-- Full Name * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3" id="fullName" placeholder="e.g., Juan Dela Cruz" required>
                        </div>

                        <!-- Employee ID * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3" id="empId" placeholder="e.g., EMP-2025-001" required>
                        </div>

                        <!-- Gmail Address * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gmail Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control rounded-3" id="gmailAddress" placeholder="firstname.lastname@gmail.com" required>
                            <small class="text-muted">Use your official Gmail account for system communications</small>
                        </div>

                        <!-- Confirm Gmail * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Gmail <span class="text-danger">*</span></label>
                            <input type="email" class="form-control rounded-3" id="confirmGmail" placeholder="Confirm your email" required>
                        </div>

                        <!-- Password * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control rounded-3" id="password" placeholder="Create a strong password" required>
                            <small class="text-muted">At least 8 characters, 1 uppercase letter, and 1 number</small>
                        </div>

                        <!-- Confirm Password * -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control rounded-3" id="confirmPassword" placeholder="Confirm your password" required>
                        </div>

                        <button type="submit" class="btn w-100 py-2 text-white fw-semibold rounded-3 btn-primary-custom" id="activateSubmitBtn">
                            <i class="fas fa-check-circle me-1"></i> Activate Account
                        </button>
                    </form>

                    <div class="alert alert-info mt-3 small">
                        <i class="fas fa-shield-alt me-1" aria-hidden="true"></i>
                        After activation, you can login using your Employee ID/Gmail and password.
                        A verification email will be sent to your Gmail address.
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.partials.footer')

    @yield('scripts')
</body>
</html>
