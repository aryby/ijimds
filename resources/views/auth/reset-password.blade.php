@extends('layouts.guest')

@section('title', 'Reset Password - IJIMDS')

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
        <div class="page page_reset_password">
            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a><span class="separator">/</span></li>
                    <li class="current"><span aria-current="page">Reset Password</span></li>
                </ol>
            </nav>
            <h1>Reset Password</h1>
            <form method="POST" action="{{ route('password.store') }}" class="cmp_form reset-password" id="reset-password-form" role="form">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <fieldset class="reset-fields">
                    <legend>Set New Password</legend>
                    <div class="fields">
                        <div class="email">
                            <label>
                                <span class="label">Email <span class="required">*</span></span>
                                <input type="email" name="email" id="email" value="{{ old('email', $request->email) }}" maxlength="90" required aria-required="true" autocomplete="username">
                                <x-input-error :messages="$errors->get('email')" class="error-message" />
                            </label>
                        </div>
                        <div class="password">
                            <label>
                                <span class="label">Password <span class="required">*</span></span>
                                <input type="password" name="password" id="password" maxlength="32" required aria-required="true" autocomplete="new-password">
                                <x-input-error :messages="$errors->get('password')" class="error-message" />
                            </label>
                        </div>
                        <div class="password">
                            <label>
                                <span class="label">Repeat password <span class="required">*</span></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" maxlength="32" required aria-required="true" autocomplete="new-password">
                                <x-input-error :messages="$errors->get('password_confirmation')" class="error-message" />
                            </label>
                        </div>
                    </div>
                </fieldset>
                <div class="buttons d-flex justify-content-between align-items-center">
                    <a class="text-decoration-none" href="{{ route('login') }}">
                        {{ __('Back to Login') }}
                    </a>
                    <button class="submit" type="submit">{{ __('Reset Password') }}</button>
                </div>
            </form>
        </div><!-- .page -->
    </div><!-- ijmed_cnt_main -->
    @include('components.landing-sidebar')
</div>
@endsection
