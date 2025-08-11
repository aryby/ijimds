@extends('layouts.guest')

@section('title', 'Aims and Scope')
@section('heroheader')
<!-- Page Header -->
<section class="hero-section">
    <!-- Topbar at the top -->
    <div class="topbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <!-- <a href="mailto:contact.emd@scird.org" class="text-decoration-none text-white">
                        <i class="fas fa-envelope me-1"></i>contact.emd@scird.org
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
                    @else
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link ms-3 dropdown-toggle text-white" href="#" role="button"
                                    data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Site title at the bottom -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6 class="site-title">
                    Aims and Scope - International Journal of Intelligent Management and Data Systems 
                </h6>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')


<!-- Main Content -->
<section class="content-section">
    <div>
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4">
                <!-- Journal Mission -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bullseye me-2"></i>Journal Mission
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            The International Journal of Intelligent Management and Data Systems  (IJIMDS) is a peer-reviewed scientific journal dedicated to advancing academic research and innovative practices in the fields of economics, finance, entrepreneurship, and strategic management. The International Journal of Intelligent Management and Data Systems  is published quarterly.
                        </p>
                        <p class="mb-0">
                            Established to foster global collaboration, our journal connects researchers, practitioners, and policymakers across disciplines and continents.
                        </p>
                    </div>
                </div>

                <!-- Journal Scope -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-globe me-2"></i>Journal Scope
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            International Journal of Intelligent Management and Data Systems welcomes high-quality research papers that contribute to the advancement of knowledge in economic and management decision-making processes. Our scope encompasses both theoretical and applied research that addresses contemporary challenges in business and economics.
                        </p>
                        
                        <div class="alert alert-info">
                            <strong>Publication Frequency:</strong> Quarterly (4 issues per year)
                        </div>
                    </div>
                </div>

                <!-- Research Areas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-microscope me-2"></i>Research Areas
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            We welcome submissions in, but not limited to, the following fields:
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2 text-primary">
                                        <i class="fas fa-calculator me-2"></i>Accounting & Finance
                                    </h6>
                                    <ul class="list-unstyled small mb-0">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Accounting, Control, and Auditing</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Financial Markets and Institutions</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Banking and Financial Services</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Corporate Finance and Investment Strategies</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Financial Management and Risk Analysis</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Insurance Markets and Risk Coverage</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>International Finance and Cross-Border Investment</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Islamic Finance and Ethical Investment</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Market Finance and Capital Markets</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Risk Assessment and Risk Management</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2 text-primary">
                                        <i class="fas fa-chart-line me-2"></i>Economics & Behavioral
                                    </h6>
                                    <ul class="list-unstyled small mb-0">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Economic Theory and Applications</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Behavioral Economics and Behavioral Finance</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>International Economics and Global Trade</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Derivatives and Structured Financial Products</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2 text-primary">
                                        <i class="fas fa-users me-2"></i>Management & Strategy
                                    </h6>
                                    <ul class="list-unstyled small mb-0">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Strategic Management and Leadership</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Human Resource Management and Organizational Behavior</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Marketing Strategies and Consumer Behavior</li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Corporate Social Responsibility (CSR) and Sustainability</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Entrepreneurship and Business Innovation</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="fw-semibold mb-2 text-primary">
                                        <i class="fas fa-robot me-2"></i>Technology & Analytics
                                    </h6>
                                    <ul class="list-unstyled small mb-0">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Business Intelligence and Data Analytics</li>
                                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Artificial Intelligence & Emerging Technologies in economic and management</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Publication Types -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>Types of Publications
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            International Journal of Intelligent Management and Data Systems publishes various types of high-quality research contributions:
                        </p>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded h-100">
                                    <i class="fas fa-microscope fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-2">Research Articles</h6>
                                    <p class="small text-muted mb-0">Original empirical or theoretical research papers that contribute new knowledge to the field.</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded h-100">
                                    <i class="fas fa-book-open fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-2">Review Papers</h6>
                                    <p class="small text-muted mb-0">Comprehensive reviews of existing literature that synthesize current knowledge and identify research gaps.</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded h-100">
                                    <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-2">Case Studies</h6>
                                    <p class="small text-muted mb-0">In-depth analysis of specific organizations, events, or phenomena that provide valuable insights.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Target Audience -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-users me-2"></i>Target Audience
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            Our journal serves a diverse audience of academic and professional communities:
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="fw-semibold mb-2">Academic Community</h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-1"><i class="fas fa-user-graduate text-primary me-2"></i>Researchers and scholars</li>
                                    <li class="mb-1"><i class="fas fa-chalkboard-teacher text-primary me-2"></i>University faculty and students</li>
                                    <li class="mb-1"><i class="fas fa-flask text-primary me-2"></i>Research institutions</li>
                                    <li class="mb-0"><i class="fas fa-book text-primary me-2"></i>Academic libraries</li>
                                </ul>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="fw-semibold mb-2">Professional Community</h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-1"><i class="fas fa-briefcase text-primary me-2"></i>Business practitioners</li>
                                    <li class="mb-1"><i class="fas fa-chart-bar text-primary me-2"></i>Financial analysts</li>
                                    <li class="mb-1"><i class="fas fa-cogs text-primary me-2"></i>Policy makers</li>
                                    <li class="mb-0"><i class="fas fa-building text-primary me-2"></i>Corporate executives</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Open Access Policy -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-unlock me-2"></i>Open Access Policy
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            The International Journal of Intelligent Management and Data Systems  is a Gold Open Access journal, ensuring that all content is freely available without charge to users or their institutions.
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="fw-semibold mb-2">Benefits of Open Access</h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Immediate free access to all content</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>No subscription fees required</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Global reach and visibility</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Enhanced citation impact</li>
                                    <li class="mb-0"><i class="fas fa-check text-success me-2"></i>CC-BY license for maximum reuse</li>
                                </ul>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="fw-semibold mb-2">Publication Charges</h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>No publication fees until August 2026</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>No charges for rejected articles</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>No additional fees for length or figures</li>
                                    <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Completely free for authors</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Journal Information -->
                <div class="sidebar-section mb-4">
                    <h3>Journal Information</h3>
                    <div class="content">
                        <div class="stats-item">
                            <span class="stats-label">ISSN</span>
                            <!-- <span class="stats-value">3009-576X</span> -->
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Frequency</span>
                            <span class="stats-value">Quarterly</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Access</span>
                            <span class="stats-value">Open Access</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">License</span>
                            <span class="stats-value">CC-BY</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Language</span>
                            <span class="stats-value">English</span>
                        </div>
                    </div>
                </div>

                <!-- Research Areas Summary -->
                <div class="sidebar-section mb-4">
                    <h3>Research Areas</h3>
                    <div class="content">
                        <div class="stats-item">
                            <span class="stats-label">Accounting & Finance</span>
                            <span class="stats-value">10 areas</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Economics & Behavioral</span>
                            <span class="stats-value">4 areas</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Management & Strategy</span>
                            <span class="stats-value">5 areas</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Technology & Analytics</span>
                            <span class="stats-value">2 areas</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Total Research Areas</span>
                            <span class="stats-value">21 areas</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="sidebar-section mb-4">
                    <h3>Quick Links</h3>
                    <div class="content">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('call-for-papers') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-bullhorn me-2 text-primary-custom"></i>Call for Papers
                            </a>
                            <a href="{{ route('guide-for-authors') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-pen-fancy me-2 text-primary-custom"></i>Guide for Authors
                            </a>
                            <a href="{{ route('editorial-board') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-users me-2 text-primary-custom"></i>Editorial Board
                            </a>
                            <a href="{{ route('ethical-policies') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-shield-alt me-2 text-primary-custom"></i>Ethical Policies
                            </a>
                            <a href="{{ route('contact') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-envelope me-2 text-primary-custom"></i>Contact Us
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Submit Your Research -->
                <div class="sidebar-section">
                    <h3>Submit Your Research</h3>
                    <div class="content">
                        <div class="text-center py-3">
                            <i class="fas fa-paper-plane fa-2x text-muted mb-2"></i>
                            <p class="text-muted small mb-2">Ready to submit your research?</p>
                            <a href="{{ route('call-for-papers') }}" class="button-home">
                                <i class="fas fa-paper-plane me-1"></i>Submit Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 