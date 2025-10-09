<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IJIMDS') }} - @yield('title', 'International Journal of Intelligent Management and Data Systems ')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Normalize-->
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css?v=1.5') }}">


    <!-- Custom Auth Dropdown Styles -->
    <style>
        /* Override conflicting CSS from bon.css */
        .dropdown-toggle {
            border: none !important;
        }

        .dropdown-menu {
            display: none !important;
            position: absolute !important;
            z-index: 1050 !important;
        }

        .dropdown-menu.show {
            display: block !important;
        }

        /* Allow hover-based dropdown display */
        .dropdown:hover .dropdown-menu {
            display: block !important;
        }

        /* Keep dropdown open when hovering over it */
        .dropdown-menu:hover {
            display: block !important;
        }

        /* Auth dropdown specific styles */
        .auth-dropdown {
            background: #006798 !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15) !important;
            padding: 0.5rem 0 !important;
            min-width: 200px !important;
            margin-top: 0.5rem !important;
            z-index: 1050 !important;
        }

        .auth-dropdown .dropdown-item {
            color: #ffffff !important;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            background: transparent;
            padding: 0.75rem 1.25rem;
        }

        .auth-dropdown .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            transform: translateX(5px);
        }

        .auth-dropdown .dropdown-divider {
            border-color: rgba(255, 255, 255, 0.2) !important;
            margin: 0.5rem 0 !important;
        }

        /* Ensure dropdown stays visible */
        .dropdown-menu.show,
        .dropdown:hover .dropdown-menu,
        .dropdown-menu:hover {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
        }

        /* Scroll to Top Button */
        .scroll-to-top-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: #006798;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-to-top-btn:hover {
            background: #005a87;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .scroll-to-top-btn.show {
            display: flex;
        }

        /* Hide large chevron icons in pagination */
        .cmp_pagination .prev:before,
        .cmp_pagination .next:after {
            display: none !important;
        }

        /* Additional selectors to hide large chevron icons */
        .pagination .prev:before,
        .pagination .next:after,
        .page-item .prev:before,
        .page-item .next:after,
        .page-link:before,
        .page-link:after {
            display: none !important;
        }

        /* Hide any FontAwesome chevron icons in pagination */
        .pagination .fa-chevron-left,
        .pagination .fa-chevron-right,
        .pagination .fas.fa-chevron-left,
        .pagination .fas.fa-chevron-right {
            display: none !important;
        }

        /* Override FontAwesome chevron icons in pagination */
        .pagination .page-item:before,
        .pagination .page-item:after,
        .pagination .page-link:before,
        .pagination .page-link:after {
            content: none !important;
            display: none !important;
        }

        /* Specifically target the problematic chevron icons */
        .pagination .prev:before,
        .pagination .next:after,
        .pagination .page-item:first-child:before,
        .pagination .page-item:last-child:after {
            content: none !important;
            display: none !important;
        }

        /* Override any FontAwesome icons in pagination */
        .pagination [class*="fa-"]:before,
        .pagination [class*="fas"]:before,
        .pagination [class*="fa-"]:after,
        .pagination [class*="fas"]:after {
            content: none !important;
            display: none !important;
        }

        .navbar-toggler {
            background-color: white !important;
        }

        .mytitle {
            position: relative;
            /* Needed for top: 0 */
            top: 0;
            color: #00ffff;
            margin-bottom: 40px;
            font-family: fantasy;
            font-size: 24px;
            /* Default size for smaller screens */
            text-align: center;
        }

        @media only screen and (min-width: 1024px) {
            .mytitle {
                font-size: 40px !important;
                margin-bottom: 60px;
            }
        }

        @media only screen and (min-width: 601px) and (max-width: 1023px) {
            .mytitle {
                font-size: 30px;
                margin-bottom: 50px;
            }
        }

        @media only screen and (max-width: 600px) {
            .mytitle {
                font-size: 20px;
                margin-bottom: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- Unified Header -->
    <section class="hero-section">
        <!-- Topbar at the top -->
        <div class="topbar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <!-- <a href="mailto:contact.emd@ijimds.org" class="text-decoration-none text-white">
                            <i class="fas fa-envelope me-1"></i>contact.emd@ijimds.org
                        </a>
                        <a href="tel:+1234567890" class="text-decoration-none text-white ms-2">
                            <i class="fas fa-phone me-1"></i>+1 (234) 567-890
                        </a> -->
                    </div>
                    <div class="col-md-6 text-end">
                        @guest
                            <a class="me-2 ms-4 text-white text-decoration-none" href="{{ route('register') }}">
                                Register
                            </a>
                            <a class="ms-3 text-white text-decoration-none" href="{{ route('login') }}">
                                Login
                            </a>
                            <a id="loginTopBar" class="me-5 "></a>
                        @else
                            <div class="dropdown">
                                <button class="auth-toggle dropdown-toggle" type="button" id="userDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                                </button>
                                <ul class="dropdown-menu auth-dropdown" aria-labelledby="userDropdown">
                                    <li>
                                        <div class="dropdown-item me-2">
                                            <div class="user-name">{{ Auth::user()->name }}</div>
                                            <div class="user-role">{{ Auth::user()->role }}</div>
                                        </div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ Auth::user()->role === 'admin' || Auth::user()->role === 'editor'
                                                ? route('admin.dashboard')
                                                : (Auth::user()->role === 'reviewer'
                                                    ? route('reviewer.dashboard')
                                                    : route('author.dashboard')) }}">
                                            <i class="fas fa-tachometer-alt"></i>Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                            <i class="fas fa-user-cog"></i>Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="dropdown-item logout-btn w-100 text-start border-0 bg-transparent">
                                                <i class="fas fa-sign-out-alt"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <!-- Site title at the bottom -->
        <div class="container_imejd">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="mx-auto mytitle">
                        International Journal of Intelligent Management and Data Systems
                    </h2>
                </div>
            </div>
        </div>
    </section>

    <!-- Navigation -->
    @include('layouts.navbar')

    <!-- Main Content -->
    <main>
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Scroll to Top Button -->
    <button id="scrollToTop" class="scroll-to-top-btn" title="Scroll to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Bootstrap 5 JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
    <script>
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    </script>

    <!-- JS -->
    <script src="{{ asset('js/app.js') }}" type="module"></script>

    <!-- Dropdown Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing dropdowns...');

            // Initialize all dropdowns
            const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
            const dropdownList = [...dropdownElementList].map(dropdownToggleEl => new bootstrap.Dropdown(
                dropdownToggleEl));

            console.log('Dropdowns initialized:', dropdownList.length);

            // Debug user dropdown specifically
            const userDropdown = document.getElementById('userDropdown');
            if (userDropdown) {
                console.log('User dropdown button found:', userDropdown);

                // Add click event listener for debugging
                userDropdown.addEventListener('click', function(e) {
                    console.log('User dropdown clicked');
                    console.log('Dropdown state:', this.getAttribute('aria-expanded'));
                });

                // Check if Bootstrap is loaded
                if (typeof bootstrap !== 'undefined') {
                    console.log('Bootstrap is loaded');
                    console.log('Bootstrap version:', bootstrap.VERSION);
                } else {
                    console.error('Bootstrap is not loaded!');
                }
            } else {
                console.error('User dropdown button not found!');
            }

            // Add hover behavior for dropdown
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                const dropdownToggle = dropdown.querySelector('.dropdown-toggle');

                if (dropdownMenu && dropdownToggle) {
                    // Show dropdown on hover
                    dropdown.addEventListener('mouseenter', function() {
                        const bsDropdown = bootstrap.Dropdown.getInstance(dropdownToggle);
                        if (bsDropdown) {
                            bsDropdown.show();
                        }
                    });

                    // Hide dropdown when mouse leaves the entire dropdown area
                    dropdown.addEventListener('mouseleave', function() {
                        const bsDropdown = bootstrap.Dropdown.getInstance(dropdownToggle);
                        if (bsDropdown) {
                            bsDropdown.hide();
                        }
                    });
                }
            });

            // Scroll to Top Button Functionality
            const scrollToTopBtn = document.getElementById('scrollToTop');

            // Show/hide button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            });

            // Scroll to top when button is clicked
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>
