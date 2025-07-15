@extends('layouts.guest')

@section('title', 'Confirm Password - IJIMDS')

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
        <div class="page page_confirm_password">
            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a><span class="separator">/</span></li>
                    <li class="current"><span aria-current="page">Confirm Password</span></li>
                </ol>
            </nav>
            <h1>Confirm Password</h1>
            <div class="mb-4 text-muted">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </div>
            <form method="POST" action="{{ route('password.confirm') }}" class="cmp_form confirm-password" id="confirm-password-form" role="form">
                @csrf
                <fieldset class="confirm-fields">
                    <legend>Confirm Password</legend>
                    <div class="fields">
                        <div class="password">
                            <label>
                                <span class="label">Password <span class="required">*</span></span>
                                <input type="password" name="password" id="password" maxlength="32" required aria-required="true" autocomplete="current-password">
                                <x-input-error :messages="$errors->get('password')" class="error-message" />
                            </label>
                        </div>
                    </div>
                </fieldset>
                <div class="buttons d-flex justify-content-end">
                    <button class="submit" type="submit">{{ __('Confirm') }}</button>
                </div>
            </form>
        </div><!-- .page -->
    </div><!-- ijmed_cnt_main -->
    @include('components.landing-sidebar')
</div>
@endsection
