<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Automation Performance Management System - Real-time employee task monitoring and analytics">
    <meta name="keywords" content="PMS, Performance Management, Employee Evaluation, Task Monitoring">
    <meta name="author" content="AutoPMS">
    <title>AutoPMS | Performance Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: #f5f7fb;
            min-height: 100vh;
        }
        /* Sidebar Styles */
        .sidebar {
            background-color: #1a1a1a;
            width: 260px;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            justify-content: space-between;
        }
        .sidebar-close {
            display: none;
            padding: 0.25rem;
            text-decoration: none;
        }
        .sidebar-close:hover {
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0;
            border-radius: 10px;
            line-height: 1.4;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background: #3b3a3a;
            color: white;
        }
        .sidebar .nav-link i {
            width: 24px;
            flex: 0 0 24px;
            margin-right: 0;
            padding-top: 0.15rem;
            text-align: center;
        }
        .role-header {
            letter-spacing: 0.08em;
        }
        .nav-link-button {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0;
            border-radius: 10px;
            line-height: 1.4;
            transition: all 0.2s;
        }
        .nav-link-button i {
            width: 24px;
            flex: 0 0 24px;
            text-align: center;
            padding-top: 0.15rem;
        }
        .nav-link-button:hover {
            background: rgba(255,255,255,0.1);
            color: #dc3545;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 0.75rem 1.5rem;
            position: fixed;
            right: 0;
            top: 0;
            left: 260px;
            z-index: 999;
            transition: all 0.3s ease;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 1.5rem;
            min-height: calc(100vh - 70px);
        }
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.45);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
            z-index: 998;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: min(320px, calc(100vw - 1rem));
                transform: translateX(calc(-100% - 1rem));
                z-index: 1001;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .top-navbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block !important;
            }
            .sidebar-close {
                display: inline-flex;
            }
            body.sidebar-open {
                overflow: hidden;
            }
            body.sidebar-open .sidebar-backdrop {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
            .top-navbar .dropdown-menu {
                max-width: min(280px, calc(100vw - 2rem));
            }
            .sidebar .nav-link,
            .nav-link-button {
                padding-top: 0.8rem;
                padding-bottom: 0.8rem;
            }
        }

        @media (min-width: 769px) {
            .menu-toggle {
                display: none;
            }
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* Profile preview */
        .profile-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3b3a3a;
        }
        .profile-preview-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #3b3a3a;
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
        }
    </style>

    @yield('styles')
</head>
