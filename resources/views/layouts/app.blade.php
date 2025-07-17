<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'IJIMDS') }} - @yield('title', 'Admin Dashboard')</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}">
        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ time() }}">
        
        <!-- Global Styles -->
        <link rel="stylesheet" href="{{ asset('css/global-styles.css') }}?v={{ time() }}">
        
        <!-- JS -->
        <script src="{{ asset('js/app.js') }}" type="module"></script>

        <!-- Axios -->
        <script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
        <script>
            window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Additional Admin Styles -->
        <style>
            /* Improved Admin Dashboard Styles */
            :root {
                --admin-primary: #1a237e;
                --admin-secondary: #283593;
                --admin-accent: #3949ab;
                --admin-success: #2e7d32;
                --admin-warning: #f57c00;
                --admin-danger: #d32f2f;
                --admin-info: #0277bd;
                --admin-light: #f8f9fa;
                --admin-dark: #1a237e;
                --admin-sidebar-width: 280px;
                --admin-sidebar-collapsed-width: 70px;
                --section-spacing: 2rem;
                --card-spacing: 1.5rem;
                --content-padding: 2.5rem;
                --form-section-padding: 2rem;
                --form-section-margin: 2rem;
            }

            /* Content Wrapper */
            .content-wrapper {
                max-width: 1400px;
                margin: 0 auto;
            }

            /* Section Spacing */
            .admin-section {
                margin-bottom: var(--section-spacing);
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                border: 1px solid #e9ecef;
                overflow: hidden;
            }

            .admin-section:last-child {
                margin-bottom: 0;
            }

            /* Form Sections */
            .form-section {
                background: white;
                border-radius: 12px;
                padding: var(--form-section-padding);
                margin-bottom: var(--form-section-margin);
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                border: 1px solid #e9ecef;
            }

            .form-section:last-child {
                margin-bottom: 0;
            }

            .form-section-header {
                margin-bottom: 1.5rem;
                padding-bottom: 1rem;
                border-bottom: 2px solid #f8f9fa;
            }

            .form-section-title {
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--admin-primary);
                margin-bottom: 0.5rem;
            }

            .form-section-subtitle {
                color: #6c757d;
                font-size: 0.9rem;
            }

            /* Section Dividers */
            .section-divider {
                height: 1px;
                background: linear-gradient(90deg, transparent, #dee2e6, transparent);
                margin: 2rem 0;
            }

            /* Action Buttons */
            .action-buttons {
                display: flex;
                gap: 0.75rem;
                align-items: center;
            }

            /* Utility Classes */
            .flex-gap-1 { gap: 0.25rem; }
            .flex-gap-2 { gap: 0.5rem; }
            .flex-gap-3 { gap: 1rem; }
            .flex-gap-4 { gap: 1.5rem; }
            .flex-gap-5 { gap: 3rem; }

            .mb-section { margin-bottom: var(--section-spacing); }
            .mb-card { margin-bottom: var(--card-spacing); }
            .p-section { padding: var(--section-spacing); }
            .p-card { padding: var(--card-spacing); }

            /* Enhanced Admin Content */
            .admin-content {
                padding: var(--content-padding);
            }

            .admin-header {
                background: white;
                border-bottom: 1px solid #e0e0e0;
                padding: 1.5rem var(--content-padding);
                box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            }

            /* Enhanced Admin Cards */
            .admin-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                border: none;
                transition: all 0.3s ease;
                overflow: hidden;
                margin-bottom: var(--card-spacing);
            }

            .admin-card:last-child {
                margin-bottom: 0;
            }

            .admin-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            }

            .admin-card-header {
                background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
                color: white;
                border: none;
                padding: 1.75rem;
                font-weight: 600;
                font-size: 1.1rem;
            }

            .admin-card .card-body {
                padding: 1.75rem;
            }

            /* Enhanced Stats Cards */
            .stats-card {
                background: linear-gradient(135deg, var(--admin-accent), #5c6bc0);
                color: white;
                border-radius: 12px;
                padding: 2rem;
                margin-bottom: 1.5rem;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
                height: 100%;
            }

            .stats-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .stats-card.success {
                background: linear-gradient(135deg, var(--admin-success), #388e3c);
            }

            .stats-card.warning {
                background: linear-gradient(135deg, var(--admin-warning), #ef6c00);
            }

            .stats-card.danger {
                background: linear-gradient(135deg, var(--admin-danger), #c62828);
            }

            .stats-card.info {
                background: linear-gradient(135deg, var(--admin-info), #01579b);
            }

            .stats-card.primary {
                background: linear-gradient(135deg, #3f51b5, #303f9f);
            }

            .stats-card.secondary {
                background: linear-gradient(135deg, #6c757d, #495057);
            }

            .stats-number {
                font-size: 2.75rem;
                font-weight: 700;
                margin-bottom: 0.75rem;
                line-height: 1;
            }

            .stats-label {
                font-size: 0.95rem;
                opacity: 0.9;
                font-weight: 500;
            }

            .stats-icon {
                opacity: 0.8;
            }

            /* Enhanced Table Styles */
            .table-responsive {
                border-radius: 8px;
                overflow: hidden;
            }

            .table {
                margin-bottom: 0;
            }

            .table thead th {
                background: #f8f9fa;
                border-bottom: 2px solid #dee2e6;
                font-weight: 600;
                color: var(--admin-primary);
                padding: 1rem;
            }

            .table tbody td {
                padding: 1rem;
                vertical-align: middle;
            }

            .table tbody tr:hover {
                background-color: #f8f9fa;
            }

            /* Enhanced List Group */
            .list-group-item {
                padding: 1.25rem;
                border-left: none;
                border-right: none;
            }

            .list-group-item:first-child {
                border-top: none;
            }

            .list-group-item:last-child {
                border-bottom: none;
            }
        </style>
    </head>
    <body class="bg-light">
        <!-- Admin Sidebar -->
        <nav class="admin-sidebar d-flex flex-column" id="adminSidebar">
            <div class="sidebar-header mb-3 w-100 text-center px-3">
                <img src="{{ asset('assets/images/EMD.png') }}" alt="IJIMDS" class="mb-3 rounded-circle shadow-sm" style="width: 60px; height: 60px;">
                <div class="fw-bold text-white brand-text">{{ Auth::user()->name }}</div>
                <div class="small text-white-50 brand-text">Admin Panel</div>
            </div>
            
            <!-- Navigation Links -->
            <div class="sidebar-nav flex-grow-1">
                <ul class="nav flex-column w-100 px-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" title="Dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}" title="Articles">
                            <i class="fas fa-file-alt"></i>
                            <span>Articles</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.issues.*') ? 'active' : '' }}" href="{{ route('admin.issues.index') }}" title="Issues">
                            <i class="fas fa-book"></i>
                            <span>Issues</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.authors.*') ? 'active' : '' }}" href="{{ route('admin.authors.index') }}" title="Authors">
                            <i class="fas fa-users"></i>
                            <span>Authors</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.submissions.*') ? 'active' : '' }}" href="{{ route('admin.submissions.index') }}" title="Submissions">
                            <i class="fas fa-upload"></i>
                            <span>Submissions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}" title="Contacts">
                            <i class="fas fa-envelope"></i>
                            <span>Contacts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}" title="Categories">
                            <i class="fas fa-tags"></i>
                            <span>Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" title="Users">
                            <i class="fas fa-user-cog"></i>
                            <span>Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" title="View Site">
                            <i class="fas fa-globe"></i>
                            <span>View Site</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Logout Section at Bottom -->
            <div class="sidebar-footer mt-auto">
                <form method="POST" action="{{ route('logout') }}" class="w-100">
                    @csrf
                    <button type="submit" class="nav-link logout-btn w-100 text-start" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header / Topbar -->
            <header class="admin-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="sidebar-toggle d-xl-none" type="button" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4 class="mb-0 fw-bold text-dark">@yield('header', 'Dashboard')</h4>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="d-none d-md-block">
                        <input type="text" class="dash-search" placeholder="Search...">
                    </div>
                    <div class="position-relative">
                        <a href="#" class="text-muted position-relative" style="font-size:1.3rem;">
                            <i class="fas fa-bell"></i>
                            <span class="dash-badge">3</span>
                        </a>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-link p-0" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1a237e&color=fff" class="dash-avatar shadow-sm" alt="User Avatar">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><span class="dropdown-item-text fw-bold">{{ Auth::user()->name }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button></form></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <!-- Sidebar Toggle Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebar = document.getElementById('adminSidebar');
                
                if (sidebarToggle && sidebar) {
                    sidebarToggle.addEventListener('click', function() {
                        sidebar.classList.toggle('show');
                    });
                    
                    // Close sidebar when clicking outside on mobile
                    document.addEventListener('click', function(e) {
                        if (window.innerWidth <= 992) {
                            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                                sidebar.classList.remove('show');
                            }
                        }
                    });
                }
            });
        </script>
    </body>
</html>
