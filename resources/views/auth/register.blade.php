@extends('layouts.guest')

@section('title', 'Register - IJIMDS')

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
                <h6 class="site-title">Register - International Journal of Intelligent Management and Data Systems </h6>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>
        <div class="page page_register">
            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a><span class="separator">/</span></li>
                    <li class="current"><span aria-current="page">Register</span></li>
                </ol>
            </nav>
            <h1>Register</h1>
            <p>Required fields are marked with an asterisk: <abbr class="required" title="required">*</abbr></p>
            
            <form method="POST" action="{{ route('register') }}" class="cmp_form register" id="register" role="form">
                @csrf
                
                <fieldset class="identity">
                    <legend>Profile</legend>
                    <div class="fields">
                        <div class="given_name">
                            <label>
                                <span class="label">Given Name <span class="required">*</span></span>
                                <input type="text" name="given_name" id="given_name" value="{{ old('given_name') }}" maxlength="255" required aria-required="true" autocomplete="given-name">
                        <x-input-error :messages="$errors->get('given_name')" class="error-message" />
                            </label>
                    </div>
                        <div class="family_name">
                            <label>
                                <span class="label">Family Name</span>
                                <input type="text" name="family_name" id="family_name" value="{{ old('family_name') }}" maxlength="255">
                        <x-input-error :messages="$errors->get('family_name')" class="error-message" />
                            </label>
                    </div>
                        <div class="affiliation">
                            <label>
                                <span class="label">Affiliation <span class="required">*</span></span>
                                <input type="text" name="affiliation" id="affiliation" value="{{ old('affiliation') }}" required aria-required="true" autocomplete="organization">
                        <x-input-error :messages="$errors->get('affiliation')" class="error-message" />
                            </label>
                    </div>
                        <div class="country">
                            <label>
                                <span class="label">Country <span class="required">*</span></span>
                                <select name="country" id="country" autocomplete="country-name" required aria-required="true">
                                    <option value="">Select Country</option>
                                    @foreach(\App\Helpers\CountryHelper::getCountries() as $code => $name)
                                        <option value="{{ $code }}" {{ old('country') == $code ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                        <x-input-error :messages="$errors->get('country')" class="error-message" />
                            </label>
                        </div>
                        
                        <!-- Reviewer-specific fields -->
                        <div class="reviewer-fields" style="display: none;">
                            <div class="specialization">
                                <label>
                                    <span class="label">Research Specialization <span class="required">*</span></span>
                                    <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" maxlength="500" placeholder="e.g., Economics, Management, Finance, etc." autocomplete="off">
                                    <x-input-error :messages="$errors->get('specialization')" class="error-message" />
                                </label>
                            </div>
                            <div class="review_experience">
                                <label>
                                    <span class="label">Review Experience</span>
                                    <textarea name="review_experience" id="review_experience" rows="3" placeholder="Describe your experience as a reviewer for academic journals (optional)">{{ old('review_experience') }}</textarea>
                                    <x-input-error :messages="$errors->get('review_experience')" class="error-message" />
                                </label>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="login">
                    <legend>Login</legend>
                    <div class="fields">
                        <div class="email">
                            <label>
                                <span class="label">Email <span class="required">*</span></span>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="90" required aria-required="true" autocomplete="email">
                                <x-input-error :messages="$errors->get('email')" class="error-message" />
                            </label>
                        </div>
                        <div class="username">
                            <label>
                                <span class="label">Username <span class="required">*</span></span>
                                <input type="text" name="username" id="username" value="{{ old('username') }}" maxlength="32" required aria-required="true" autocomplete="username">
                                <x-input-error :messages="$errors->get('username')" class="error-message" />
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
                <fieldset class="consent">
                    <legend class="pkp_screen_reader">Privacy Options</legend>
                    <div class="fields">
                        <div class="optin optin-privacy">
                            <label>
                                <input type="checkbox" name="privacyConsent" value="1" required> Yes, I agree to have my data collected and stored according to the <a href="{{ route('ethical-policies') }}" target="_blank">privacy statement</a>.
                            </label>
                        </div>
                    </div>
                    <div class="fields">
                        <div class="optin optin-email">
                            <label>
                                <input type="checkbox" name="emailConsent" value="1"> Yes, I would like to be notified of new publications and announcements.
                        </label>
                    </div>
                </div>
                </fieldset>
                <div class="buttons">
                    <button type="submit" name="role" value="author" class="submit btn btn-primary">Register as Author</button>
                    <button type="submit" name="role" value="reviewer" class="submit btn btn-success">Register as Reviewer</button>
                    <a href="{{ route('login') }}" class="login">Login</a>
                </div>
            </form>
        </div><!-- .page -->
    </div><!-- ijmed_cnt_main -->
    @include('components.landing-sidebar')
</div>

<script>
// Handle reviewer fields visibility when buttons are clicked
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('button[type="submit"]');
    const reviewerFields = document.getElementById('reviewer-fields');
    const specializationField = document.getElementById('specialization');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const role = this.value;
            
            if (role === 'reviewer') {
                reviewerFields.style.display = 'block';
                specializationField.setAttribute('required', 'required');
                specializationField.setAttribute('aria-required', 'true');
            } else {
                reviewerFields.style.display = 'none';
                specializationField.removeAttribute('required');
                specializationField.removeAttribute('aria-required');
                specializationField.value = '';
            }
        });
    });
    
    // If there are validation errors, show reviewer fields if role was reviewer
    @if($errors->any())
        const oldRole = '{{ old("role") }}';
        if (oldRole === 'reviewer') {
            reviewerFields.style.display = 'block';
            specializationField.setAttribute('required', 'required');
            specializationField.setAttribute('aria-required', 'true');
        }
    @endif
});
</script>
@endsection
