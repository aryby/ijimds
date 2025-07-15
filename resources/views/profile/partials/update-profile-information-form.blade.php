<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('patch')

        <div class="form-group mb-4">
            <label for="name" class="form-label">
                <i class="fas fa-user me-2"></i>Full Name
            </label>
            <input id="name" name="name" type="text" class="form-control" 
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" 
                   placeholder="Enter your full name">
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2"></i>Email Address
            </label>
            <input id="email" name="email" type="email" class="form-control" 
                   value="{{ old('email', $user->email) }}" required autocomplete="username" 
                   placeholder="Enter your email address">
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="email-verification-alert mt-3">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>
                            <strong>Email Not Verified!</strong> Your email address is unverified.
                            <button form="send-verification" class="btn btn-link p-0 text-decoration-none ms-2">
                                Click here to re-send the verification email.
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>A new verification link has been sent to your email address.</div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <div class="success-message">
                    <i class="fas fa-check-circle me-2"></i>Profile updated successfully!
                </div>
            @endif
        </div>
    </form>

    <style>
        .profile-form {
            max-width: 100%;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.75rem;
        }
        
        .form-label i {
            color: #667eea;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
            background: white;
        }
        
        .form-control::placeholder {
            color: #6c757d;
            opacity: 0.7;
        }
        
        .email-verification-alert .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem;
        }
        
        .email-verification-alert .btn-link {
            color: #667eea;
            font-weight: 600;
        }
        
        .email-verification-alert .btn-link:hover {
            color: #5a6fd8;
            text-decoration: underline !important;
        }
        
        .form-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        
        .success-message {
            color: #28a745;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .invalid-feedback::before {
            content: "⚠ ";
            margin-right: 0.25rem;
        }
    </style>
</section>
