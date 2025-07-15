@extends('layouts.guest')

@section('title', 'Assignment Accepted - IJIMDS')

@section('heroheader')
<!-- Page Header -->
<section class="hero-section">
    <!-- Topbar at the top -->
    <div class="topbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6"></div>
                <div class="col-md-6 text-end">
                    @guest
                        <a class="me-2 ms-4 text-white text-decoration-none" href="{{ route('register') }}">Register</a>
                        <a class="ms-3 text-white text-decoration-none" href="{{ route('login') }}">Login</a>
                    @else
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link ms-3 dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-1"></i>Logout</button>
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
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6 class="site-title">International Journal of Intelligent Management and Data Systems </h6>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>
        <div class="page page_assignment_accepted">
            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a><span class="separator">/</span></li>
                    <li class="current"><span aria-current="page">Assignment Accepted</span></li>
                </ol>
            </nav>
            
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="text-success mb-4">Assignment Accepted Successfully</h1>
                
                <div class="card mx-auto" style="max-width: 600px;">
                    <div class="card-body">
                        <h5 class="card-title">Review Assignment Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Manuscript Title:</strong></p>
                                <p class="text-muted">{{ $assignment->submission->title }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Reference Number:</strong></p>
                                <p class="text-muted">EMD_{{ str_pad($assignment->submission->id, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Reviewer:</strong></p>
                                <p class="text-muted">{{ $assignment->reviewer->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Accepted Date:</strong></p>
                                <p class="text-muted">{{ $assignment->agreed_at->format('F d, Y') }}</p>
                            </div>
                        </div>
                        
                        @if($assignment->review_due_at)
                        <div class="row">
                            <div class="col-12">
                                <p><strong>Review Due Date:</strong></p>
                                <p class="text-muted">{{ $assignment->review_due_at->format('F d, Y') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="mt-4">
                    <p class="text-muted">
                        Thank you for accepting this review assignment. You will receive further instructions 
                        on how to access the manuscript and submit your review.
                    </p>
                    
                    @auth
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Reviewer Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Access Dashboard
                        </a>
                    @endauth
                </div>
            </div>
        </div><!-- .page -->
    </div><!-- ijmed_cnt_main -->
    @include('components.landing-sidebar')
</div>
@endsection 