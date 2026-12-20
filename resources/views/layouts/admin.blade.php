<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IJIMDS') }} - @yield('title', 'Admin Dashboard')</title>
    
    <!-- Livewire Styles -->
    @livewireStyles
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css')}}">
    
    <!-- Material Design Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    
    <!-- JS -->
    <script src="{{ asset('js/app.js') }}" type="module"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
    <script>
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    </script>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Material Design Sidebar -->
        <nav class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <img src="{{ asset('assets/images/logo.png') }}" alt="IJIMDS" class="mb-3">
                <div class="brand-text">{{ Auth::user()->name }}</div>
                <div class="small">Admin Panel</div>
            </div>
            
            <!-- Navigation Links -->
            <div class="sidebar-nav">
                <ul>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" title="Dashboard">
                            <i class="material-icon">dashboard</i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}" title="Articles">
                            <i class="material-icon">article</i>
                            <span class="nav-text">Articles</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.issues.*') ? 'active' : '' }}" href="{{ route('admin.issues.index') }}" title="Issues">
                            <i class="material-icon">book</i>
                            <span class="nav-text">Issues</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.submissions.*') ? 'active' : '' }}" href="{{ route('admin.submissions.index') }}" title="Submissions">
                            <i class="material-icon">upload</i>
                            <span class="nav-text">Submissions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}" title="Categories">
                            <i class="material-icon">category</i>
                            <span class="nav-text">Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" title="Users">
                            <i class="material-icon">people</i>
                            <span class="nav-text">Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.editorial-board.*') ? 'active' : '' }}" href="{{ route('admin.editorial-board.index') }}" title="Editorial Board">
                            <i class="material-icon">groups</i>
                            <span class="nav-text">Editorial Board</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}" title="Contacts">
                            <i class="material-icon">contact_support</i>
                            <span class="nav-text">Contacts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}" href="{{ route('admin.doctors.index') }}" title="Doctors">
                            <i class="material-icon">transcribe</i>
                            <span class="nav-text">Clients (Doctors)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.mail-campaigns.*') ? 'active' : '' }}" href="{{ route('admin.mail-campaigns.index') }}" title="Mail Campaigns">
                            <i class="material-icon">email</i>
                            <span class="nav-text">Mail Campaigns</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" title="View Site">
                            <i class="material-icon">public</i>
                            <span class="nav-text">View Site</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.settings') }}" title="View Site">
                            <i class="material-icon">settings</i>
                            <span class="nav-text">Settings</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Role Switching Section -->
            @if(auth()->user()->canAccessAuthorDashboard() || auth()->user()->canAccessReviewerDashboard())
                <div class="sidebar-role-switching">
                    <div class="role-switching-header">
                        <span class="role-switching-title">Switch Dashboard</span>
                    </div>
                    <div class="role-switching-buttons">
                        @if(auth()->user()->canAccessAuthorDashboard() && !request()->routeIs('author.*'))
                            <a href="{{ route('author.dashboard') }}" class="role-switch-btn author-btn">
                                <i class="material-icon">edit</i>
                                <span>Author Dashboard</span>
                            </a>
                        @endif
                        @if(auth()->user()->canAccessReviewerDashboard() && !request()->routeIs('reviewer.*'))
                            <a href="{{ route('reviewer.dashboard') }}" class="role-switch-btn reviewer-btn">
                                <i class="material-icon">rate_review</i>
                                <span>Reviewer Dashboard</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
            
            <!-- Logout Section -->
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="material-icon">logout</i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Main Content Area -->
        <div class="admin-main" id="adminMain">
            <!-- Material Design Header -->
            <header class="admin-header">
                <div class="d-flex align-items-center">
                    <button class="sidebar-toggle" type="button" id="sidebarToggle" title="Toggle Sidebar">
                        <i class="material-icon">menu</i>
                    </button>
                    <h4 class="mb-0">@yield('header', 'Dashboard')</h4>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Search -->
                    <div class="d-none d-md-block">
                        <input type="search" class="dash-search" placeholder="Search..." aria-label="Search">
                    </div>
                    
                    <!-- Notifications -->
                    @yield('header-extras')
                    
                    <!-- User Menu -->
                    <div class="dropdown">
                        <button class="btn btn-link p-0 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="User Menu">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1976d2&color=fff" class="dash-avatar" alt="User Avatar">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text fw-bold">{{ Auth::user()->name }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="material-icon">person</i> Profile
                            </a></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="material-icon">logout</i> Logout
                                </button>
                            </form></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="material-icon">check_circle</i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="material-icon">error</i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const adminMain = document.getElementById('adminMain');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            function isMobile() {
                return window.innerWidth <= 768;
            }
            
            function closeMobileSidebar() {
                if (isMobile()) {
                    sidebar.classList.add('collapsed');
                    sidebarOverlay.classList.remove('show');
                }
            }
            
            if (sidebarToggle && sidebar && adminMain) {
                // Mobile-first approach - sidebar starts collapsed
                if (isMobile()) {
                    sidebar.classList.add('collapsed');
                }
                
                sidebarToggle.addEventListener('click', function() {
                    if (isMobile()) {
                        // Mobile behavior - toggle sidebar visibility
                        const isCollapsed = sidebar.classList.contains('collapsed');
                        if (isCollapsed) {
                            sidebar.classList.remove('collapsed');
                            sidebarOverlay.classList.add('show');
                        } else {
                            sidebar.classList.add('collapsed');
                            sidebarOverlay.classList.remove('show');
                        }
                    }
                });
                
                // Close sidebar when clicking overlay
                if (sidebarOverlay) {
                    sidebarOverlay.addEventListener('click', closeMobileSidebar);
                }
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (isMobile()) {
                        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                            closeMobileSidebar();
                        }
                    }
                });
                
                // Close sidebar when clicking on navigation links on mobile
                const navLinks = sidebar.querySelectorAll('.nav-link');
                navLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (isMobile()) {
                            closeMobileSidebar();
                        }
                    });
                });
                
                // Handle window resize
                window.addEventListener('resize', function() {
                    if (isMobile()) {
                        // Reset to mobile state
                        sidebar.classList.add('collapsed');
                        adminMain.classList.remove('sidebar-collapsed');
                        sidebarOverlay.classList.remove('show');
                    } else {
                        // Reset to desktop state
                        sidebar.classList.remove('collapsed');
                        adminMain.classList.remove('sidebar-collapsed');
                        sidebarOverlay.classList.remove('show');
                    }
                });
            }

            // Initialize Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Manual dropdown toggle for user menu (fallback)
            const userMenuToggle = document.querySelector('.admin-header .dropdown-toggle');
            const userMenuDropdown = document.querySelector('.admin-header .dropdown-menu');
            
            if (userMenuToggle && userMenuDropdown) {
                userMenuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isOpen = userMenuDropdown.classList.contains('show');
                    
                    // Close all other dropdowns
                    document.querySelectorAll('.dropdown-menu.show').forEach(function(dropdown) {
                        if (dropdown !== userMenuDropdown) {
                            dropdown.classList.remove('show');
                        }
                    });
                    
                    // Toggle current dropdown
                    if (isOpen) {
                        userMenuDropdown.classList.remove('show');
                        userMenuToggle.setAttribute('aria-expanded', 'false');
                    } else {
                        userMenuDropdown.classList.add('show');
                        userMenuToggle.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            // Fix dropdown behavior - close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                const dropdowns = document.querySelectorAll('.dropdown-menu.show');
                dropdowns.forEach(function(dropdown) {
                    const dropdownToggle = dropdown.previousElementSibling;
                    if (!dropdown.contains(e.target) && !dropdownToggle.contains(e.target)) {
                        dropdown.classList.remove('show');
                        if (dropdownToggle) {
                            dropdownToggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            });

            // Ensure dropdowns close when clicking on dropdown items
            document.querySelectorAll('.dropdown-item').forEach(function(item) {
                item.addEventListener('click', function() {
                    const dropdown = this.closest('.dropdown-menu');
                    if (dropdown) {
                        dropdown.classList.remove('show');
                        const dropdownToggle = dropdown.previousElementSibling;
                        if (dropdownToggle) {
                            dropdownToggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            });
        });
    </script>
    
    <!-- Livewire Scripts -->
    @livewireScripts
    
    <!-- Page Scripts -->
    @stack('scripts')
</body>
</html> 