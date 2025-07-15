<section>
    <div class="delete-account-warning">
        <div class="warning-card">
            <div class="warning-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="warning-content">
                <h6 class="warning-title">Permanent Account Deletion</h6>
                <p class="warning-text">
                    Once your account is deleted, all of its resources and data will be permanently deleted. 
                    Before deleting your account, please download any data or information that you wish to retain.
                </p>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
            <i class="fas fa-user-times me-2"></i>Delete Account
        </button>
    </div>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header danger-header">
                    <h5 class="modal-title" id="confirm-user-deletion-label">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Account Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form method="post" action="{{ route('profile.destroy') }}" class="delete-form">
                    @csrf
                    @method('delete')

                    <div class="modal-body">
                        <div class="delete-warning-alert">
                            <div class="alert alert-danger d-flex align-items-start" role="alert">
                                <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                                <div>
                                    <strong>Warning!</strong> This action cannot be undone. Once your account is deleted, 
                                    all of its resources and data will be permanently deleted.
                                </div>
                            </div>
                        </div>
                        
                        <div class="delete-consequences">
                            <h6 class="consequences-title">What will be deleted:</h6>
                            <ul class="consequences-list">
                                <li><i class="fas fa-user me-2"></i>Your user account and profile</li>
                                <li><i class="fas fa-file-alt me-2"></i>All your submissions and articles</li>
                                <li><i class="fas fa-comments me-2"></i>All your comments and reviews</li>
                                <li><i class="fas fa-history me-2"></i>Your activity history</li>
                                <li><i class="fas fa-database me-2"></i>All associated data and files</li>
                            </ul>
                        </div>

                        <div class="form-group mt-4">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Enter your password to confirm
                            </label>
                            <div class="password-input-group">
                                <input id="password" name="password" type="password" 
                                       class="form-control" placeholder="Enter your password to confirm deletion"
                                       required>
                                <button type="button" class="password-toggle" onclick="toggleModalPassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Permanently Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .delete-account-warning {
            margin-bottom: 2rem;
        }
        
        .warning-card {
            display: flex;
            align-items: flex-start;
            padding: 1.5rem;
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffc107;
            border-radius: 12px;
            gap: 1rem;
        }
        
        .warning-icon {
            width: 50px;
            height: 50px;
            background: #ffc107;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .warning-title {
            color: #856404;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }
        
        .warning-text {
            color: #856404;
            margin: 0;
            line-height: 1.6;
        }
        
        .form-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-header.danger-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            border-bottom: none;
        }
        
        .modal-title {
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .delete-warning-alert .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem;
            background: #f8d7da;
            color: #721c24;
        }
        
        .delete-consequences {
            margin-top: 1.5rem;
        }
        
        .consequences-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .consequences-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .consequences-list li {
            display: flex;
            align-items: center;
            padding: 0.5rem 0;
            color: #6c757d;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .consequences-list li:last-child {
            border-bottom: none;
        }
        
        .consequences-list li i {
            color: #dc3545;
            width: 20px;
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
        
        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #e9ecef;
            gap: 1rem;
        }
        
        .btn {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
        }
        
        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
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
        function toggleModalPassword(inputId) {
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
        
        // Prevent accidental form submission
        document.querySelector('.delete-form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            if (!password) {
                e.preventDefault();
                alert('Please enter your password to confirm account deletion.');
                return false;
            }
            
            if (!confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        });
    </script>
</section>
