@php
    $activeAuthModal = $activeAuthModal ?? null;

    if (! $activeAuthModal && old('auth_modal')) {
        $activeAuthModal = old('auth_modal');
    }

    if (! $activeAuthModal && session('status') && ! request()->routeIs('login')) {
        $activeAuthModal = 'forgot';
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <title>AutoPMS | Automation Performance Management Analytics System</title>
    <meta name="description" content="Automation Performance Management Analytics System for real-time employee task monitoring, OPCR/IPCR evaluation, and workflow optimization. Secure Gmail integration, HRMS sync, and role-based PMS modules.">
    <meta name="keywords" content="Performance Management System, PMS, Employee Evaluation, OPCR, IPCR, Task Monitoring, HRMS Integration, Gmail Activation, Performance Analytics, AutoPMS">
    <meta name="author" content="AutoPMS">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">

    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="AutoPMS | Automation Performance Management Analytics System">
    <meta property="og:description" content="Real-time employee task monitoring, automated OPCR/MPOR/IPCR generation, and intelligent performance analytics for modern organizations.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://placehold.co/1200x630/f0f2f5/3b3a3a?text=AutoPMS+Analytics">
    <meta property="og:url" content="https://www.autopms.com">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="AutoPMS - Performance Management Analytics">
    <meta name="twitter:description" content="Streamline employee evaluations with automated task tracking and real-time analytics.">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://www.autopms.com">

    <!-- Bootstrap 5 CSS + Icons + Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <!-- Preload critical assets -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: #f9fafb;
            scroll-behavior: smooth;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #e5e7eb;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b3a3a;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2a2a2a;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #f8f9fc 0%, #edf2f9 100%);
        }
        .card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.15) !important;
        }
        .navbar-custom {
            background-color: #3b3a3a !important;
            transition: all 0.3s;
        }
        .btn-activate-nav {
            background-color: white;
            color: #3b3a3a;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-activate-nav:hover {
            background-color: #ffe6b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-primary-custom {
            background-color: #3b3a3a;
            color: white;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: #2a2a2a;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
        }
        .module-card {
            border-radius: 1.25rem;
            transition: all 0.25s;
            height: 100%;
        }
        .text-dark-custom {
            color: #3b3a3a;
        }
        .bg-dark-custom {
            background-color: #3b3a3a;
        }
        footer a {
            transition: color 0.2s ease;
            text-decoration: none;
        }
        footer a:hover {
            color: #ffc107 !important;
        }
        .modal-content {
            border-radius: 1.25rem;
        }
        /* Responsive typography */
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.25rem;
            }
            .display-6 {
                font-size: 1.75rem;
            }
        }
        /* Lazy loading image effect */
        img {
            max-width: 100%;
            height: auto;
        }
        /* Accessibility focus */
        :focus-visible {
            outline: 2px solid #3b3a3a;
            outline-offset: 2px;
        }
        /* Custom container padding for mobile */
        @media (max-width: 576px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR: Bootstrap 5 with color #3b3a3a - fully responsive -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-lg py-2" aria-label="Main navigation">
        <div class="container px-3 px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/" aria-label="AutoPMS Home">
                <i class="fas fa-chart-line text-white fs-3" aria-hidden="true"></i>
                <span class="text-white fw-bold fs-4">AutoPMS<span class="text-warning">®</span></span>
                <span class="text-white-50 small d-none d-md-inline-block ms-2">| Performance Intelligence</span>
            </a>
            <div class="d-flex gap-2 gap-md-3">
                <button type="button" class="btn btn-link text-white text-decoration-none fw-semibold d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#loginModal" aria-label="Login to your account">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i> <span class="d-none d-sm-inline">Login</span>
                </button>
                <button type="button" class="btn btn-activate-nav px-3 px-md-4 py-2 shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#activationModal" aria-label="Activate your PMS account">
                    <i class="fas fa-user-check" aria-hidden="true"></i> <span class="d-none d-sm-inline">Activate</span>
                    <span class="d-inline d-sm-none">Activate</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION with structured data friendly -->
    <section class="hero-gradient py-5 py-md-6 border-bottom" aria-label="Hero section">
        <div class="container px-3 px-lg-4 py-4 py-md-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="d-inline-flex bg-white bg-opacity-75 rounded-pill px-3 py-1 mb-4 shadow-sm">
                        <i class="fas fa-robot text-dark me-2" aria-hidden="true"></i>
                        <span class="small fw-semibold text-dark">Next-gen Automation PMS</span>
                    </div>
                    <h1 class="display-4 fw-bold tracking-tight text-dark">Real-time <span class="text-dark-custom">Performance Analytics</span> for Smarter Workforce</h1>
                    <p class="lead text-secondary mt-3">Digitize task monitoring, automate evaluations, and gain managerial insights. Eliminate manual rating sheets — from employees to department heads, one unified system.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <button class="btn btn-primary-custom px-4 py-2 rounded-3 fw-semibold shadow" onclick="document.querySelector('#modules-section').scrollIntoView({behavior: 'smooth'});" aria-label="Explore modules">
                            <i class="fas fa-rocket" aria-hidden="true"></i> Explore Modules
                        </button>
                        <button class="btn btn-outline-secondary rounded-3 px-4 py-2 fw-semibold" onclick="alert('🎥 Demo preview available upon request. Contact support.')" aria-label="Watch demo video">
                            <i class="fas fa-play-circle" aria-hidden="true"></i> Watch Demo
                        </button>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-4 text-secondary small">
                        <div><i class="fas fa-check-circle text-success" aria-hidden="true"></i> Secure Gmail integration</div>
                        <div><i class="fas fa-chart-simple" aria-hidden="true"></i> Real-time OPCR/MPOR</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white p-3 rounded-4 shadow-xl border text-center">
                        <img src="https://placehold.co/600x450/f0f2f5/3b3a3a?text=Analytics+Dashboard+Preview" alt="AutoPMS Analytics Dashboard Preview showing performance metrics and charts" class="img-fluid rounded-3 w-100" width="600" height="450" loading="eager">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE MODULES: 5 Cards (Admin, Supervisor, Dept Head, PMT, Employee) with semantic IDs -->
    <section id="modules-section" class="py-5 bg-white" aria-label="System modules by role">
        <div class="container px-3 px-lg-4">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-semibold"><i class="fas fa-cubes me-1" aria-hidden="true"></i> modular architecture</span>
                <h2 class="display-6 fw-bold mt-3">Designed for Every Role</h2>
                <p class="text-secondary">Complete performance management lifecycle — from employee self-service to executive calibration.</p>
            </div>
            <div class="row g-4">
                <!-- Admin Card -->
                <div class="col-sm-6 col-lg-4 col-xl-2-4">
                    <div class="card h-100 border-0 shadow-sm module-card card-hover">
                        <div class="card-body p-4">
                            <div class="bg-light rounded-3 d-inline-flex p-3 mb-3" aria-hidden="true" style="color:#3b3a3a;"><i class="fas fa-shield-alt fs-3"></i></div>
                            <h3 class="h5 fw-bold">Admin Module</h3>
                            <ul class="list-unstyled small text-secondary mt-2">
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Auth & audit trails</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> HRMS import/export</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Gmail activation</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> PMS reports generation</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Supervisor -->
                <div class="col-sm-6 col-lg-4 col-xl-2-4">
                    <div class="card h-100 border-0 shadow-sm module-card card-hover">
                        <div class="card-body p-4">
                            <div class="bg-light rounded-3 d-inline-flex p-3 mb-3" aria-hidden="true" style="color:#3b3a3a;"><i class="fas fa-users fs-3"></i></div>
                            <h3 class="h5 fw-bold">Supervisor</h3>
                            <ul class="list-unstyled small text-secondary mt-2">
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Unit work plan submission</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Task evaluation (Q/Q/T)</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Approve MPOR & SMPOR</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Performance feedback</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Department Head -->
                <div class="col-sm-6 col-lg-4 col-xl-2-4">
                    <div class="card h-100 border-0 shadow-sm module-card card-hover">
                        <div class="card-body p-4">
                            <div class="bg-light rounded-3 d-inline-flex p-3 mb-3" aria-hidden="true" style="color:#3b3a3a;"><i class="fas fa-building fs-3"></i></div>
                            <h3 class="h5 fw-bold">Dept. Head</h3>
                            <ul class="list-unstyled small text-secondary mt-2">
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Consolidate Unit Plans</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Endorse OPCR/QAR to PMT</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Review IPCR accomplishments</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Identify development needs</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- PMT -->
                <div class="col-sm-6 col-lg-4 col-xl-2-4">
                    <div class="card h-100 border-0 shadow-sm module-card card-hover">
                        <div class="card-body p-4">
                            <div class="bg-light rounded-3 d-inline-flex p-3 mb-3" aria-hidden="true" style="color:#3b3a3a;"><i class="fas fa-trophy fs-3"></i></div>
                            <h3 class="h5 fw-bold">PMT</h3>
                            <ul class="list-unstyled small text-secondary mt-2">
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Approve work plans & QARs</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Calibrate ratings</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Validate accomplishments</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Endorse to PRAISE</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Employee -->
                <div class="col-sm-6 col-lg-4 col-xl-2-4">
                    <div class="card h-100 border-0 shadow-sm module-card card-hover">
                        <div class="card-body p-4">
                            <div class="bg-light rounded-3 d-inline-flex p-3 mb-3" aria-hidden="true" style="color:#3b3a3a;"><i class="fas fa-user-clock fs-3"></i></div>
                            <h3 class="h5 fw-bold">Employee</h3>
                            <ul class="list-unstyled small text-secondary mt-2">
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Commit IPCR targets</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> ORS task log + evidence</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> Submit MPOR/SMPOR</li>
                                <li><i class="fas fa-check-circle text-success me-2 fa-xs" aria-hidden="true"></i> View final ratings & feedback</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURE SECTION: real-time monitoring with responsive layout -->
    <section class="py-5 bg-light" aria-label="Real-time monitoring features">
        <div class="container px-3 px-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill"><i class="fas fa-microchip me-1" aria-hidden="true"></i> Intelligent Task Engine</span>
                    <h2 class="fw-bold mt-4 display-6">Real-time monitoring & bottleneck detection</h2>
                    <p class="text-secondary mt-3">Eliminate manual daily output rating sheets. Our analytics module automatically captures employee tasks, evaluates quantity, quality, timeliness, and provides managerial insights for workflow optimization.</p>
                    <div class="mt-4">
                        <div class="d-flex gap-3 mb-3">
                            <i class="fas fa-chart-line fs-4 text-dark-custom" aria-hidden="true"></i>
                            <div><strong class="fw-semibold">Live ORS Task Logs</strong><p class="text-secondary small mb-0">Start, stop, save, and submit task logs with supporting evidence</p></div>
                        </div>
                        <div class="d-flex gap-3 mb-3">
                            <i class="fas fa-file-alt fs-4 text-dark-custom" aria-hidden="true"></i>
                            <div><strong class="fw-semibold">Automated OPCR/MPOR/IPCR</strong><p class="text-secondary small mb-0">System-generated reports for each semester & calibration-ready</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="fas fa-database fs-4 text-dark-custom" aria-hidden="true"></i>
                            <div><strong class="fw-semibold">Secure Data Integration</strong><p class="text-secondary small mb-0">HRMS import, audit trails, Gmail activation, role-based security</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white rounded-4 shadow overflow-hidden border">
                        <img src="https://placehold.co/600x450/eef2ff/3b3a3a?text=Analytics+Module+Monitoring" alt="Performance analytics dashboard showing task monitoring and KPIs" class="img-fluid w-100" width="600" height="450" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EVALUATION CRITERIA SECTION (SEO friendly) -->
    <section class="py-5 bg-white" aria-label="System quality metrics">
        <div class="container px-3 px-lg-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Engineered for Excellence</h2>
                <p class="text-secondary">Evaluated on 6 key quality dimensions — Functionality, Usability, Reliability, Efficiency, Security, Maintainability</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 bg-light bg-opacity-25 h-100"><i class="fas fa-cogs fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Functionality</h3><p class="small text-secondary mb-0">Complete PMS lifecycle, OPCR, MPOR, IPCR, real-time tasks</p></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 h-100"><i class="fas fa-hand-peace fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Usability</h3><p class="small text-secondary mb-0">Intuitive dashboards for employees, supervisors, admins</p></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 h-100"><i class="fas fa-shield-heart fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Reliability</h3><p class="small text-secondary mb-0">Audit trails, data integrity, fail-safe logging</p></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 h-100"><i class="fas fa-gauge-high fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Efficiency</h3><p class="small text-secondary mb-0">Real-time analytics & automated report generation</p></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 h-100"><i class="fas fa-lock fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Security</h3><p class="small text-secondary mb-0">Role-based access + Gmail OTP activation & encrypted logs</p></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="d-flex gap-3 p-3 border rounded-3 h-100"><i class="fas fa-wrench fs-2 text-dark-custom" aria-hidden="true"></i><div><h3 class="h6 fw-bold">Maintainability</h3><p class="small text-secondary mb-0">Modular architecture, scalable for HRMS sync</p></div></div></div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="py-5 bg-dark-custom" aria-label="Call to action">
        <div class="container px-3 px-lg-4 text-center text-white">
            <i class="fas fa-envelope-open-text fs-1 mb-3 text-warning" aria-hidden="true"></i>
            <h2 class="fw-bold">Ready to transform performance management?</h2>
            <p class="text-white-50 lead mx-auto" style="max-width: 700px;">Activate your PMS account via Gmail, import employee records, and start real-time monitoring today.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                <button class="btn btn-light px-4 py-2 rounded-pill fw-semibold text-dark" data-bs-toggle="modal" data-bs-target="#activationModal"><i class="fas fa-user-plus" aria-hidden="true"></i> Activate PMS Account</button>
                <button class="btn btn-outline-light rounded-pill px-4 py-2" onclick="alert('📧 Demo request: Our team will contact you shortly.')"><i class="fas fa-chalkboard-user" aria-hidden="true"></i> Request Demo</button>
            </div>
            <p class="small text-white-50 mt-4">Integrate with HRMS | Semester import | Task logs & IPCR calibration</p>
        </div>
    </section>

    <!-- FOOTER with semantic HTML -->
    <footer class="bg-dark text-white-50 py-5 border-top border-secondary" aria-label="Footer">
        <div class="container px-3 px-lg-4">
            <div class="row gy-4">
                <div class="col-md-5"><div class="d-flex align-items-center gap-2 mb-2"><i class="fas fa-chart-line text-white fs-4" aria-hidden="true"></i><span class="text-white fw-bold fs-5">AutoPMS</span></div><p class="small">Automation Performance Management Analytics System. Real-time optimization, task digitization, and strategic insights for modern enterprises.</p></div>
                <div class="col-md-3"><h5 class="text-white fs-6 fw-bold">Modules</h5><ul class="list-unstyled small"><li><a href="#" class="text-white-50">Admin Console</a></li><li><a href="#" class="text-white-50">Supervisor Workspace</a></li><li><a href="#" class="text-white-50">Department Head</a></li><li><a href="#" class="text-white-50">PMT Calibration</a></li></ul></div>
                <div class="col-md-4"><h5 class="text-white fs-6 fw-bold">Resources</h5><ul class="list-unstyled small"><li><a href="#" class="text-white-50">Documentation & Guides</a></li><li><a href="#" class="text-white-50">Security & Audit Trail</a></li><li><a href="#" class="text-white-50">Gmail Integration Guide</a></li><li><a href="#" class="text-white-50">HRMS Import/Export</a></li></ul></div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="text-center small">&copy; 2025 Automation PMS — Performance Intelligence for Modern Organizations. All rights reserved.</div>
        </div>
    </footer>

    <!-- ============================================== -->
    <!-- PARTIAL: MODALS (Login, Activation, Forgot Pass) as requested -->
    <!-- ============================================== -->
    @include('components.modals.auth-modals', ['activeAuthModal' => $activeAuthModal])

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const activeAuthModal = @json($activeAuthModal);
            const modalMap = {
                login: 'loginModal',
                activation: 'activationModal',
                forgot: 'forgotPassModal',
            };
            const modalId = modalMap[activeAuthModal];

            if (! modalId) {
                return;
            }

            const modalElement = document.getElementById(modalId);

            if (! modalElement) {
                return;
            }

            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
            modalInstance.show();
        });
    </script>
</body>
</html>
