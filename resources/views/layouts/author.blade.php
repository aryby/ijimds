<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IJIMDS') }} - @yield('title', 'Author Dashboard')</title>
    
    <!-- Consolidated CSS -->
    <link rel="stylesheet" href="{{ asset('css/author-dashboard.css') }}?v={{ time() }}">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom Page Styles -->
    @stack('styles')
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <nav class="dashboard-sidebar" id="dashboardSidebar">
            <div class="sidebar-header">
                <img src="{{ asset('assets/images/EMD.png') }}" alt="International Journal of Intelligent Management and Data Systems Logo" class="sidebar-logo">
                <h1 class="sidebar-brand">{{ Auth::user()->name }}</h1>
                <p class="sidebar-subtitle">Author Dashboard</p>
            </div>
            
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a href="{{ route('author.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('author.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('author.submissions.index') }}" 
                       class="nav-link {{ in_array(request()->route()->getName(), ['author.submissions.index', 'author.submissions.show', 'author.submissions.edit']) ? 'active' : '' }}">
                        <i class="fas fa-file-alt nav-icon"></i>
                        <span class="nav-text">My Submissions</span>
                        @if(auth()->user()->submissions->where('status', 'revision_requested')->count() > 0)
                            <span class="nav-badge">{{ auth()->user()->submissions->where('status', 'revision_requested')->count() }}</span>
                        @endif
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('author.submissions.create') }}" 
                       class="nav-link {{ request()->routeIs('author.submissions.create') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle nav-icon"></i>
                        <span class="nav-text">Submit New Article</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('author.profile') }}" 
                       class="nav-link {{ request()->routeIs('author.profile') ? 'active' : '' }}">
                        <i class="fas fa-user nav-icon"></i>
                        <span class="nav-text">Profile</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('author.notifications') }}" 
                       class="nav-link {{ request()->routeIs('author.notifications') ? 'active' : '' }}">
                        <i class="fas fa-bell nav-icon"></i>
                        <span class="nav-text">Notifications</span>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                            <span class="nav-badge">{{ auth()->user()->unreadNotifications()->count() }}</span>
                        @endif
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('author.support') }}" 
                       class="nav-link {{ request()->routeIs('author.support') ? 'active' : '' }}">
                        <i class="fas fa-question-circle nav-icon"></i>
                        <span class="nav-text">Help & Support</span>
                    </a>
                </li>
                
                <!-- Role Switching Section -->
                @if(auth()->user()->canAccessReviewerDashboard() || (auth()->user()->isAdmin() || auth()->user()->isEditor()))
                    <li class="nav-item" style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                        <div class="nav-section-header">
                            <span class="nav-section-title">Switch Dashboard</span>
                        </div>
                    </li>
                    @if(auth()->user()->canAccessReviewerDashboard())
                        <li class="nav-item">
                            <a href="{{ route('reviewer.dashboard') }}" class="nav-link">
                                <i class="fas fa-user-check nav-icon"></i>
                                <span class="nav-text">Reviewer Dashboard</span>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->isEditor())
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="fas fa-cogs nav-icon"></i>
                                <span class="nav-text">Admin Dashboard</span>
                            </a>
                        </li>
                    @endif
                @endif
                
                <li class="nav-item" style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="fas fa-globe nav-icon"></i>
                        <span class="nav-text">View Public Site</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="w-100">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-left" style="background: none; border: none;">
                            <i class="fas fa-sign-out-alt nav-icon"></i>
                            <span class="nav-text">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="dashboard-main">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="header-title">@yield('header', 'Dashboard')</h1>
                        <div class="header-breadcrumb">
                            <span>Author</span>
                            <i class="fas fa-chevron-right breadcrumb-separator"></i>
                            <span>@yield('breadcrumb', 'Dashboard')</span>
                        </div>
                    </div>
                </div>
                
                <div class="header-actions">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search submissions, articles..." id="globalSearch">
                    </div>
                    
                    <a href="{{ route('author.notifications') }}" class="notification-btn">
                        <i class="fas fa-bell"></i>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                            <span class="notification-badge">{{ auth()->user()->unreadNotifications()->count() }}</span>
                        @endif
                    </a>
                    
                    <div class="user-dropdown" id="userDropdown">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2c3e50&color=fff&size=40" 
                             class="user-avatar" alt="User Avatar" id="userDropdownToggle">
                        
                        <div class="dropdown-menu" id="userDropdownMenu">
                            <div class="dropdown-item user-info">
                                <i class="fas fa-user dropdown-icon"></i>
                                {{ Auth::user()->name }}
                            </div>
                            <a href="{{ route('author.profile') }}" class="dropdown-item">
                                <i class="fas fa-user-edit dropdown-icon"></i>
                                Edit Profile
                            </a>
                            <a href="#" class="dropdown-item" onclick="showSettings()">
                                <i class="fas fa-cog dropdown-icon"></i>
                                Settings
                            </a>
                            <a href="{{ route('author.support') }}" class="dropdown-item">
                                <i class="fas fa-question-circle dropdown-icon"></i>
                                Help
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item w-100 text-left" style="background: none; border: none;">
                                    <i class="fas fa-sign-out-alt dropdown-icon"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="dashboard-content">
                <!-- Data Verification Alerts -->
                @if(!auth()->user()->author || !auth()->user()->author->affiliation || !auth()->user()->author->country)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle alert-icon"></i>
                        <div>
                            <strong>Profile Incomplete:</strong> Please complete your profile information to ensure smooth submission process.
                            <a href="{{ route('author.profile') }}" class="btn btn-sm btn-outline" style="margin-left: 1rem;">Complete Profile</a>
                        </div>
                    </div>
                @endif

                <!-- Session Messages -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle alert-icon"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle alert-icon"></i>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle alert-icon"></i>
                        <span>{{ session('warning') }}</span>
                        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle alert-icon"></i>
                        <span>{{ session('info') }}</span>
                        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle alert-icon"></i>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul style="margin: 0.5rem 0 0 1.5rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="spinner"></div>
        <p>Loading...</p>
    </div>

    <!-- Scripts -->
    <script>
        // CSRF Token Setup
        window.Laravel = {!! json_encode(['csrfToken' => csrf_token()]) !!};
        
        // Global Variables
        const dashboardSidebar = document.getElementById('dashboardSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const userDropdown = document.getElementById('userDropdown');
        const userDropdownToggle = document.getElementById('userDropdownToggle');
        const userDropdownMenu = document.getElementById('userDropdownMenu');
        const globalSearch = document.getElementById('globalSearch');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Sidebar Toggle
        if (sidebarToggle && dashboardSidebar) {
            sidebarToggle.addEventListener('click', function() {
                dashboardSidebar.classList.toggle('show');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024) {
                    if (!dashboardSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        dashboardSidebar.classList.remove('show');
                    }
                }
            });
        }

        // User Dropdown
        if (userDropdownToggle && userDropdownMenu) {
            userDropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                userDropdownMenu.classList.toggle('show');
            });

            document.addEventListener('click', function(e) {
                if (!userDropdown.contains(e.target)) {
                    userDropdownMenu.classList.remove('show');
                }
            });
        }

        // Global Search
        if (globalSearch) {
            globalSearch.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                // Add search functionality here
                console.log('Searching for:', query);
            });
        }

        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 300);
                }, 8000);
            });
        });

        // Loading Functions
        function showLoading() {
            if (loadingOverlay) {
                loadingOverlay.style.display = 'flex';
            }
        }

        function hideLoading() {
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        }

        // Utility Functions
        function showNotifications() {
            alert('Notifications feature coming soon!');
        }

        function showHelp() {
            alert('Help & Support feature coming soon!');
        }

        function showSettings() {
            alert('Settings feature coming soon!');
        }

        // Data Verification Functions
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;

            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                    
                    // Remove error class after user starts typing
                    field.addEventListener('input', function() {
                        this.classList.remove('error');
                    });
                }
            });

            return isValid;
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validatePhone(phone) {
            const re = /^[\+]?[1-9][\d]{0,15}$/;
            return re.test(phone);
        }

        function validateOrcid(orcid) {
            const re = /^\d{4}-\d{4}-\d{4}-\d{3}[0-9X]$/;
            return re.test(orcid);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        function formatDateTime(dateString) {
            const options = { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit' 
            };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        // Ajax Helper Functions
        function sendAjaxRequest(url, method = 'GET', data = null) {
            showLoading();
            
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                    'Accept': 'application/json'
                }
            };

            if (data) {
                options.body = JSON.stringify(data);
            }

            return fetch(url, options)
                .then(response => response.json())
                .finally(() => hideLoading());
        }

        // Form Submission Handler
        function handleFormSubmission(formId, successCallback = null) {
            const form = document.getElementById(formId);
            if (!form) return;

            form.addEventListener('submit', function(e) {
                if (!validateForm(formId)) {
                    e.preventDefault();
                    return false;
                }

                showLoading();
                
                if (successCallback) {
                    setTimeout(() => {
                        hideLoading();
                        successCallback();
                    }, 1000);
                }
            });
        }

        // File Upload Handler
        function handleFileUpload(inputId, allowedTypes = [], maxSize = 10485760) {
            const input = document.getElementById(inputId);
            if (!input) return;

            input.addEventListener('change', function() {
                const files = this.files;
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    
                    // Check file type
                    if (allowedTypes.length > 0) {
                        let isValidType = false;
                        
                        // Check if file type matches any allowed MIME type or extension
                        for (let allowedType of allowedTypes) {
                            // If it's a MIME type (contains '/')
                            if (allowedType.includes('/')) {
                                if (file.type === allowedType) {
                                    isValidType = true;
                                    break;
                                }
                            } 
                            // If it's a file extension (starts with '.')
                            else if (allowedType.startsWith('.')) {
                                const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
                                if (fileExtension === allowedType.toLowerCase()) {
                                    isValidType = true;
                                    break;
                                }
                            }
                        }
                        
                        if (!isValidType) {
                            alert(`File type ${file.type} is not allowed. Allowed types: ${allowedTypes.join(', ')}`);
                            this.value = '';
                            return;
                        }
                    }
                    
                    // Check file size
                    if (file.size > maxSize) {
                        alert(`File size ${formatFileSize(file.size)} exceeds maximum allowed size of ${formatFileSize(maxSize)}.`);
                        this.value = '';
                        return;
                    }
                }
            });
        }

        // Initialize on DOM load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all forms
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                if (form.id) {
                    handleFormSubmission(form.id);
                }
            });

            // Initialize file inputs
            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                if (input.id) {
                    let allowedTypes = [];
                    let maxSize = 10485760; // 10MB default

                    if (input.accept) {
                        allowedTypes = input.accept.split(',').map(type => type.trim());
                    }

                    if (input.dataset.maxSize) {
                        maxSize = parseInt(input.dataset.maxSize);
                    }

                    handleFileUpload(input.id, allowedTypes, maxSize);
                }
            });
        });
    </script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Page Specific Scripts -->
    @stack('scripts')

    <!-- Additional CSS for Loading Overlay -->
    <style>
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .loading-overlay p {
            margin-top: 1rem;
            font-size: 1.1rem;
            color: var(--primary-color);
            font-weight: 500;
        }
    </style>
</body>
</html> 