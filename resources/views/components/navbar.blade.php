<!-- Topbar (Header with Title) -->
<div class="topbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="fw-bold">International Journal of Intelligent Management and Data Systems  (IJIMDS)</span>
            <span class="d-none d-md-inline">|</span>
            <span class="d-none d-md-inline">ISSN: 3009-576X</span>
            <span class="d-none d-md-inline">|</span>
            <a href="mailto:contact.emd@scird.org" class="">contact.emd@scird.org</a>
        </div>
        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-light">Register</a>
            @endauth
        </div>
    </div>
</div>

<!-- Main Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/IJIMDS.png') }}" alt="IJIMDS" height="40">
            <span class="ms-2 fw-bold">IJIMDS</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>

                <!-- About Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('about*') ? 'active' : '' }}" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-info-circle me-1"></i>About
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
                        {{-- <li><a class="dropdown-item" href="{{ route('about') }}">About the Journal</a></li> --}}
                        <li><a class="dropdown-item" href="{{ route('aims-scope') }}">Aims and Scope</a></li>
                        <li><a class="dropdown-item" href="{{ route('editorial-board') }}">Editorial Board</a></li>
                        <li><a class="dropdown-item" href="{{ route('ethical-policies') }}">Ethical Policies</a></li>
                    </ul>
                </li>

                <!-- Browse Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('current-issues*') || request()->routeIs('issues*') || request()->routeIs('articles*') || request()->routeIs('article*') ? 'active' : '' }}" href="#" id="browseDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-search me-1"></i>Browse
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="browseDropdown">
                        <li><a class="dropdown-item" href="{{ route('current-issues') }}">Current Issue</a></li>
                        <li><a class="dropdown-item" href="{{ route('issues') }}">Archives / Past Issues</a></li>
                        <li><a class="dropdown-item" href="{{ route('articles') }}">All Articles</a></li>
                    </ul>
                </li>

                <!-- Publish With Us Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('call-for-papers*') || request()->routeIs('guide-for-authors*') || request()->routeIs('make-submission*') ? 'active' : '' }}" href="#" id="publishDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-paper-plane me-1"></i>Publish With Us
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="publishDropdown">
                        <li><a class="dropdown-item" href="{{ route('guide-for-authors') }}">Guide for Authors</a></li>
                        <li><a class="dropdown-item" href="{{ route('call-for-papers') }}">Call for Papers</a></li>
                        <li><a class="dropdown-item" href="{{ route('make-submission') }}">Submit Your Article</a></li>
                    </ul>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="fas fa-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav">
                @auth
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            @if(Auth::user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                            @elseif(Auth::user()->role === 'author')
                                <li><a class="dropdown-item" href="{{ route('author.dashboard') }}">Author Dashboard</a></li>
                            @elseif(Auth::user()->role === 'reviewer')
                                <li><a class="dropdown-item" href="{{ route('reviewer.dashboard') }}">Reviewer Dashboard</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <!-- Login/Register -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav> 