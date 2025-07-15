<section>
    <form method="post" action="{{ route('password.update') }}" class="password-form">
        @csrf
        @method('put')

        <div class="form-group mb-4">
            <label for="update_password_current_password" class="form-label">
                <i class="fas fa-lock me-2"></i>Current Password
            </label>
            <div class="password-input-group">
                <input id="update_password_current_password" name="current_password" type="password" 
                       class="form-control" autocomplete="current-password" 
                       placeholder="Enter your current password">
                <button type="button" class="password-toggle" onclick="togglePassword('update_password_current_password')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="update_password_password" class="form-label">
                <i class="fas fa-key me-2"></i>New Password
            </label>
            <div class="password-input-group">
                <input id="update_password_password" name="password" type="password" 
                       class="form-control" autocomplete="new-password" 
                       placeholder="Enter your new password">
                <button type="button" class="password-toggle" onclick="togglePassword('update_password_password')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="password-strength mt-2">
                <div class="strength-bar">
                    <div class="strength-fill" id="strength-fill"></div>
                </div>
                <small class="strength-text" id="strength-text">Password strength</small>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="update_password_password_confirmation" class="form-label">
                <i class="fas fa-check-circle me-2"></i>Confirm New Password
            </label>
            <div class="password-input-group">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                       class="form-control" autocomplete="new-password" 
                       placeholder="Confirm your new password">
                <button type="button" class="password-toggle" onclick="togglePassword('update_password_password_confirmation')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-key me-2"></i>Update Password
            </button>

            @if (session('status') === 'password-updated')
                <div class="success-message">
                    <i class="fas fa-check-circle me-2"></i>Password updated successfully!
                </div>
            @endif
        </div>
    </form>

    <style>
        .password-form {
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
        
        .password-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.875rem 1rem;
            padding-right: 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
            width: 100%;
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
        
        .password-toggle {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .password-toggle:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }
        
        .password-strength {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .strength-bar {
            flex: 1;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-fill.weak { width: 25%; background: #dc3545; }
        .strength-fill.fair { width: 50%; background: #ffc107; }
        .strength-fill.good { width: 75%; background: #17a2b8; }
        .strength-fill.strong { width: 100%; background: #28a745; }
        
        .strength-text {
            font-size: 0.8rem;
            color: #6c757d;
            min-width: 100px;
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

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const toggle = input.nextElementSibling;
            const icon = toggle.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Password strength checker
        document.getElementById('update_password_password').addEventListener('input', function() {
            const password = this.value;
            const strengthFill = document.getElementById('strength-fill');
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            let feedback = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthFill.className = 'strength-fill';
            
            if (strength < 2) {
                strengthFill.classList.add('weak');
                feedback = 'Weak';
            } else if (strength < 3) {
                strengthFill.classList.add('fair');
                feedback = 'Fair';
            } else if (strength < 4) {
                strengthFill.classList.add('good');
                feedback = 'Good';
            } else {
                strengthFill.classList.add('strong');
                feedback = 'Strong';
            }
            
            strengthText.textContent = feedback;
        });
    </script>
</section>
