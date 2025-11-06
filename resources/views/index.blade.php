<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireWay - Temukan Pekerjaan Impian Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #8b5cf6;
            --accent-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Navbar Styling */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-primary) !important;
            padding: 0.75rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
        }

        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px 0 rgba(99, 102, 241, 0.3);
        }

        .btn-login, .btn-register {
            padding: 0.5rem 1.5rem !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            margin-left: 0.5rem !important;
        }

        .btn-login {
            border: 2px solid var(--primary-color) !important;
            color: var(--primary-color) !important;
        }

        .btn-login:hover {
            background: var(--primary-color) !important;
            color: white !important;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
            color: white !important;
            border: none !important;
        }

        /* Logout Button Styling */
        .btn-logout:hover {
            background: #ef4444 !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* User Dropdown Styling */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            padding: 0.5rem 0;
            margin-top: 0.5rem !important;
            background: white;
        }

        .dropdown-item {
            padding: 0.75rem 1.5rem;
            color: var(--text-primary);
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            color: var(--primary-color);
            padding-left: 1.75rem;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-color);
        }

        .nav-link.dropdown-toggle {
            color: var(--primary-color) !important;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav-link.dropdown-toggle:hover {
            background: rgba(99, 102, 241, 0.1);
        }

        .nav-link.dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        /* Buttons dengan Gradient dan Animasi */
        .btn-modern {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px 0 rgba(99, 102, 241, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px 0 rgba(99, 102, 241, 0.4);
        }

        .btn-outline-modern {
            border: 2px solid transparent;
            background: linear-gradient(white, white) padding-box, 
                       linear-gradient(135deg, var(--primary-color), var(--secondary-color)) border-box;
            color: var(--primary-color);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-modern:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px 0 rgba(99, 102, 241, 0.3);
        }

        .btn-outline-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transition: width 0.3s ease;
            z-index: -1;
        }

        .btn-outline-modern:hover::before {
            width: 100%;
        }

        /* Hero Section dengan Animasi */
        .hero-section {
            background: linear-gradient(135deg, 
                rgba(102, 126, 234, 0.1) 0%, 
                rgba(118, 75, 162, 0.1) 100%);
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23667eea" fill-opacity="0.1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
            animation: float 20s ease-in-out infinite;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            animation: slideInUp 1s ease-out;
        }

        .hero-section h1 {
            font-weight: 800;
            font-size: 4rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--bg-primary), #FFFF00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .hero-section .lead {
            color: #ffffff;
            font-size: 1.4rem;
            font-weight: 400;
            margin-bottom: 3rem;
        }

        /* Search Box dengan Glassmorphism */
        .search-container {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
        }

        .search-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 60px;
            padding: 0.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            transition: all 0.3s ease;
        }

        .search-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.4);
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            background: transparent;
            color: var(--text-primary);
        }

        .search-box input::placeholder {
            color: var(--text-secondary);
        }

        .search-box button {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            padding: 1rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px 0 rgba(99, 102, 241, 0.4);
        }

        /* Job Cards dengan Hover Effects */
        .jobs-container {
            background: var(--bg-primary);
            margin-top: -50px;
            position: relative;
            z-index: 2;
            border-radius: 2rem 2rem 0 0;
            padding: 4rem 0;
        }

        .job-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.6s ease-out;
        }

        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px 0 rgba(0, 0, 0, 0.1);
        }

        .job-card:hover::before {
            transform: scaleX(1);
        }

        .job-type-badge {
            background: linear-gradient(135deg, var(--accent-color), var(--success-color));
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 10px 0 rgba(6, 182, 212, 0.3);
        }

        .job-card h5 {
            font-weight: 700;
            color: var(--text-primary);
            margin: 1.5rem 0 0.5rem 0;
            font-size: 1.4rem;
        }

        .job-card h6 {
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .job-meta {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .job-meta i {
            width: 20px;
            margin-right: 0.75rem;
        }

        .salary-text {
            background: linear-gradient(135deg, var(--success-color), #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .job-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 1.5rem 0;
        }

        /* Action Buttons */
        .btn-detail {
            background: rgba(99, 102, 241, 0.1);
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-detail:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px 0 rgba(99, 102, 241, 0.3);
        }

        .btn-apply {
            background: linear-gradient(135deg, var(--success-color), #059669);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px 0 rgba(16, 185, 129, 0.3);
        }

        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px 0 rgba(16, 185, 129, 0.4);
        }

        /* Section Headers */
        .section-header h2 {
            font-weight: 800;
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin: 0;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--text-primary), #0f172a);
            color: rgba(255, 255, 255, 0.8);
            padding: 3rem 0;
            font-size: 0.95rem;
        }

        /* Company Filter Dropdown */
        .dropdown-container .form-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .company-dropdown {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-primary);
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .company-dropdown:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
            transform: translateY(-2px);
        }

        .company-dropdown:hover {
            border-color: var(--primary-color);
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            animation: slideInUp 0.8s ease-out;
        }

        .empty-state i {
            color: var(--primary-color);
            margin-bottom: 2rem;
            animation: pulse 2s infinite;
        }

        .empty-state h4 {
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }

        .empty-state p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-section .lead {
                font-size: 1.1rem;
            }
            
            .job-card {
                padding: 1.5rem;
            }
            
            .section-header h2 {
                font-size: 2rem;
            }
        }

        /* Page Not Available Styling */
        .page-not-available {
            padding: 8rem 0;
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .page-not-available .icon {
            font-size: 6rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            animation: float 3s ease-in-out infinite;
        }

        .page-not-available h1 {
            color: white;
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .page-not-available p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .page-not-available .btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .page-not-available .btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Statistics Section */
        .statistics-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin: 3rem 0;
            box-shadow: var(--shadow-lg);
        }

        .statistics-section h3 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1rem;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            background: rgba(255, 255, 255, 1);
        }

        .stat-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .stat-content {
            flex: 1;
        }

        .stat-content h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.25rem 0;
            background: linear-gradient(135deg, var(--text-primary), var(--primary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-content p {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin: 0;
            font-weight: 500;
        }

        /* Responsive Statistics */
        @media (max-width: 768px) {
            .statistics-section {
                padding: 1.5rem;
                margin: 2rem 0;
            }
            
            .stat-card {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
            
            .stat-content h4 {
                font-size: 1.2rem;
            }
            
            .stat-content p {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-briefcase me-2"></i>HireWay
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('jobs') ? 'active' : '' }}" href="{{ Route('contoh') }}">
                            <i class="fas fa-briefcase me-1"></i>Lowongan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('companies') ? 'active' : '' }}" href="{{ url('/companies') }}">
                            <i class="fas fa-building me-1"></i>Perusahaan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('applications') ? 'active' : '' }}" href="{{ url('/applications') }}">
                            <i class="fas fa-file-alt me-1"></i>Lamaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('bookmarks') ? 'active' : '' }}" href="{{ url('/bookmarks') }}">
                            <i class="fas fa-bookmark me-1"></i>Tersimpan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('notifications') ? 'active' : '' }}" href="{{ url('/notifications') }}">
                            <i class="fas fa-bell me-1"></i>Notifikasi
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link" style="color: var(--primary-color); font-weight: 600;">
                                <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" id="logoutForm" style="display: inline-block; margin: 0;">
                                @csrf
                                <button type="submit" class="nav-link btn-logout" style="border: none; background: none; cursor: pointer; padding: 0.5rem 1.5rem; border-radius: 50px; font-weight: 600; margin-left: 0.5rem; border: 2px solid #ef4444; color: #ef4444; transition: all 0.3s;">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn-login" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-register" href="{{ route('signup') }}">
                                <i class="fas fa-user-plus me-1"></i>Sign Up
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10 hero-content">
                    <h1>Temukan Pekerjaan Impian Anda ✨</h1>
                    <p class="lead">Ribuan lowongan kerja terbaik menanti Anda. Mulai perjalanan karir yang cemerlang hari ini!</p>
                    
                    <div class="search-container">
                        <div class="search-box">
                            <form method="GET" action="{{ url('/') }}" class="d-flex align-items-center">
                                <input type="text" name="search" class="form-control border-0 flex-grow-1" 
                                       placeholder="Cari pekerjaan, perusahaan, atau lokasi..." 
                                       value="{{ $searchKeyword ?? '' }}">
                                <button type="submit" class="btn">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jobs Section -->
    <section class="jobs-container">
        <div class="container">
            <div class="row align-items-center section-header mb-5">
                <div class="col-md-8">
                    @if($searchKeyword)
                        <h2>Hasil Pencarian</h2>
                        <p>Menampilkan {{ count($latestJobs) }} lowongan untuk "<strong>{{ $searchKeyword }}</strong>"</p>
                    @else
                        <h2>Lowongan Terbaru</h2>
                        <p>Menampilkan {{ count($latestJobs) }} lowongan terbaru dari database</p>
                    @endif
                </div>
                <div class="col-md-4 text-end">
                    @if($searchKeyword)
                        <a href="{{ url('/') }}" class="btn btn-outline-modern">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                        </a>
                    @else
                        <a href="{{ url('/jobs') }}" class="btn btn-outline-modern">
                            Lihat Semua Lowongan
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Company Filter Dropdown -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4">
                    <div class="dropdown-container">
                        <label for="companyFilter" class="form-label fw-semibold text-muted mb-2">
                            <i class="fas fa-building me-2"></i>Filter Perusahaan
                        </label>
                        <select id="companyFilter" class="form-select company-dropdown" onchange="filterByCompany()">
                            <option value="semua" {{ (!$companyFilter || $companyFilter == 'semua') ? 'selected' : '' }}>
                                Semua Perusahaan
                            </option>
                            @foreach($companies as $company)
                                <option value="{{ $company }}" {{ $companyFilter == $company ? 'selected' : '' }}>
                                    {{ $company }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Job Cards from Database -->
            <div class="row">
                @if($latestJobs->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-search fa-4x"></i>
                        @if($searchKeyword)
                            <h4>Tidak Ditemukan 😔</h4>
                            <p>Maaf, tidak ada lowongan yang cocok dengan kata kunci "<strong>{{ $searchKeyword }}</strong>".</p>
                            <p>Coba gunakan kata kunci lain atau hapus filter pencarian.</p>
                            <a href="{{ url('/') }}" class="btn btn-modern mt-3">
                                <i class="fas fa-home me-2"></i>Kembali ke Beranda
                            </a>
                        @else
                            <h4>Belum Ada Lowongan 😔</h4>
                            <p>Belum ada lowongan yang tersedia saat ini. Coba lagi nanti atau jadilah yang pertama memposting lowongan!</p>
                            <a href="{{ url('/login') }}" class="btn btn-modern mt-3">
                                <i class="fas fa-plus me-2"></i>Login untuk Posting Lowongan
                            </a>
                        @endif
                    </div>
                @else
                    @foreach($latestJobs as $index => $job)
                        <div class="col-lg-4 col-md-6 mb-4" style="animation-delay: {{ $index * 0.1 }}s;">
                            <div class="job-card">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="job-type-badge">{{ $job->job_type }}</span>
                                    <small class="text-muted">📅 {{ $job->created_at->diffForHumans() }}</small>
                                </div>
                                
                                <h5>{{ $job->title }}</h5>
                                <h6>{{ $job->company }}</h6>
                                
                                <div class="job-meta">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $job->location }}</span>
                                </div>
                                
                                <div class="job-meta">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span class="salary-text">{{ $job->salary }}</span>
                                </div>
                                
                                <p class="job-description">{{ Str::limit($job->description, 120) }}</p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <button class="btn-detail" onclick="showJobDetail({{ json_encode($job) }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    <a href="{{ url('/login') }}" class="btn-apply text-decoration-none">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            
            <!-- Statistics Section -->
            @if($totalJobs > 0)
                <div class="statistics-section mt-5 mb-4">
                    <h3 class="text-center mb-4"> Statistik Lowongan</h3>
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div class="stat-content">
                                    <h4>{{ number_format($totalJobs) }}</h4>
                                    <p>Total Lowongan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="stat-content">
                                    <h4>Rp {{ number_format($totalSalary) }}</h4>
                                    <p>Total Gaji Semua Lowongan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                                <div class="stat-content">
                                    <h4>Rp {{ number_format($highestSalary) }}</h4>
                                    <p>Gaji Tertinggi</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <i class="fas fa-arrow-down"></i>
                                </div>
                                <div class="stat-content">
                                    <h4>Rp {{ number_format($lowestSalary) }}</h4>
                                    <p>Gaji Terendah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="text-center mt-5">
                <a href="{{ url('/jobs') }}" class="btn btn-modern btn-lg">
                    <i class="fas fa-briefcase me-2"></i>Jelajahi Semua {{ $totalJobs }} Lowongan
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>&copy; 2025 HireWay. Dibuat dengan ❤️ untuk masa depan karir yang lebih baik.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showJobDetail(job) {
            Swal.fire({
                title: `Detail Lowongan - ${job.title}`,
                html: `
                    <div class="text-start">
                        <div class="mb-4">
                            <h4 class="text-primary">${job.title}</h4>
                            <h5 class="text-secondary">
                                <i class="fas fa-building me-2"></i>${job.company}
                            </h5>
                            <span class="badge bg-primary fs-6 px-3 py-2">
                                <i class="fas fa-briefcase me-1"></i>${job.job_type}
                            </span>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-map-marker-alt text-primary me-3"></i>
                                    <span><strong>Lokasi:</strong> ${job.location}</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-money-bill-wave text-success me-3"></i>
                                    <span><strong>Gaji:</strong> ${job.salary}</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-envelope text-info me-3"></i>
                                    <span><strong>Email:</strong> <a href="mailto:${job.contact_email}" class="text-decoration-none">${job.contact_email}</a></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-calendar-alt text-info me-3"></i>
                                    <span><strong>Dipublikasi:</strong> ${job.created_at}</span>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-file-alt me-2"></i>Deskripsi Pekerjaan
                            </h6>
                            <div class="p-3 bg-light rounded">
                                ${job.description.replace(/\n/g, '<br>')}
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-list-check me-2"></i>Persyaratan
                            </h6>
                            <div class="p-3 bg-light rounded">
                                ${job.requirements.replace(/\n/g, '<br>')}
                            </div>
                        </div>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="text-muted">Silakan login untuk melamar pekerjaan ini</p>
                        </div>
                    </div>
                `,
                width: '800px',
                confirmButtonText: 'Login untuk Melamar',
                showCancelButton: true,
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#64748b',
                customClass: {
                    popup: 'text-start'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/login') }}";
                }
            });
        }

        // Function to filter jobs by company
        function filterByCompany() {
            const selectedCompany = document.getElementById('companyFilter').value;
            const currentUrl = new URL(window.location);
            
            if (selectedCompany === 'semua') {
                currentUrl.searchParams.delete('company');
            } else {
                currentUrl.searchParams.set('company', selectedCompany);
            }
            
            // Reload page with new filter
            window.location.href = currentUrl.toString();
        }

        // Add scroll animation
        window.addEventListener('scroll', () => {
            const cards = document.querySelectorAll('.job-card');
            cards.forEach(card => {
                const cardTop = card.getBoundingClientRect().top;
                const cardVisible = 150;
                
                if(cardTop < window.innerHeight - cardVisible) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }
            });
        });

        // Logout functionality
        @auth
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.getElementById('logoutForm');
            
            if (logoutForm) {
                logoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Check if Swal is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Konfirmasi Logout',
                            text: 'Apakah Anda yakin ingin keluar?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#6366f1',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: 'Ya, Logout',
                            cancelButtonText: 'Batal',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Show loading
                                Swal.fire({
                                    title: 'Logging out...',
                                    text: 'Mohon tunggu sebentar',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                                
                                // Submit form
                                setTimeout(() => {
                                    logoutForm.submit();
                                }, 300);
                            }
                        });
                    } else {
                        // Fallback to native confirm
                        if (confirm('Apakah Anda yakin ingin logout?')) {
                            logoutForm.submit();
                        }
                    }
                });
            }
        });
        @endauth

        // Show success message if exists
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#6366f1',
            timer: 3000,
            timerProgressBar: true
        });
        @endif

        // Show error message if exists
        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ session('error') }}',
            confirmButtonColor: '#6366f1'
        });
        @endif
    </script>
</body>
</html>