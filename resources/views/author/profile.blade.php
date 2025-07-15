@extends('layouts.author')

@section('title', 'Profile')
@section('header', 'Profile')
@section('breadcrumb', 'Profile Management')

@section('content')
@php
    $user = auth()->user();
    $author = $user->author;
    // Updated profile completion logic - biography is now optional
    $requiredFields = [
        'affiliation' => $author?->affiliation,
        'country' => $author?->country
    ];
    $completedFields = count(array_filter($requiredFields));
    $totalRequiredFields = count($requiredFields);
    $completionPercentage = $totalRequiredFields > 0 ? round(($completedFields / $totalRequiredFields) * 100) : 100;
    $profileComplete = $completionPercentage === 100;
@endphp

<!-- Profile Completion Status -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Profile Completion Status</h2>
    </div>
    <div class="card-body">
        <div class="profile-completion-status">
            <div class="completion-header">
                <span class="completion-text">Profile Completion</span>
                <span class="completion-percentage text-{{ $profileComplete ? 'success' : 'warning' }}">
                    {{ $completionPercentage }}%
                </span>
            </div>
            <div class="progress mb-3">
                <div class="progress-bar {{ $profileComplete ? 'success' : 'warning' }}" 
                     style="width: {{ $completionPercentage }}%"></div>
            </div>
            
            <div class="completion-checklist">
                <div class="checklist-item completed">
                    <i class="fas fa-check-circle"></i>
                    <span>Basic Information</span>
                </div>
                <div class="checklist-item completed">
                    <i class="fas fa-check-circle"></i>
                    <span>Email Address</span>
                </div>
                <div class="checklist-item {{ $author?->affiliation ? 'completed' : 'pending' }}">
                    <i class="fas fa-{{ $author?->affiliation ? 'check-circle' : 'times-circle' }}"></i>
                    <span>Affiliation <span class="text-danger">*</span></span>
                </div>
                <div class="checklist-item {{ $author?->country ? 'completed' : 'pending' }}">
                    <i class="fas fa-{{ $author?->country ? 'check-circle' : 'times-circle' }}"></i>
                    <span>Country <span class="text-danger">*</span></span>
                </div>
                <div class="checklist-item {{ $author?->bio ? 'completed' : 'optional' }}">
                    <i class="fas fa-{{ $author?->bio ? 'check-circle' : 'info-circle' }}"></i>
                    <span>Biography (Optional)</span>
                </div>
                <div class="checklist-item {{ $author?->orcid ? 'completed' : 'optional' }}">
                    <i class="fas fa-{{ $author?->orcid ? 'check-circle' : 'info-circle' }}"></i>
                    <span>ORCID ID (Optional)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Forms -->
<div class="content-grid">
    <!-- User Information -->
    <div class="content-left">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">User Information</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" id="userProfileForm">
                    @csrf
                    @method('PATCH')
                    
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-control @error('name') error @enderror" 
                               value="{{ old('name', $user->name) }}" 
                               required>
                        @error('name')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Enter your full name as it should appear on publications.</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control @error('email') error @enderror" 
                               value="{{ old('email', $user->email) }}" 
                               required>
                        @error('email')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">This will be used for all journal communications.</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username" class="form-label">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               class="form-control @error('username') error @enderror" 
                               value="{{ old('username', $user->username) }}" 
                               required>
                        @error('username')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Unique username for login purposes.</div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Update User Information
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Password Update -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Update Password</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}" id="passwordForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="current_password" class="form-label">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               class="form-control @error('current_password') error @enderror" 
                               required>
                        @error('current_password')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control @error('password') error @enderror" 
                               required
                               minlength="8">
                        @error('password')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Password must be at least 8 characters long.</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="form-control" 
                               required
                               minlength="8">
                        <div class="form-help">Re-enter your new password to confirm.</div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-lock"></i>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Author Information -->
    <div class="content-right">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Author Information</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('author.profile.update') }}" id="authorProfileForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="affiliation" class="form-label">
                            Affiliation <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="affiliation" 
                               name="affiliation" 
                               class="form-control @error('affiliation') error @enderror" 
                               value="{{ old('affiliation', $author?->affiliation) }}" 
                               required>
                        @error('affiliation')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Your institution or organization name.</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="country" class="form-label">
                            Country <span class="text-danger">*</span>
                        </label>
                        <select id="country" 
                                name="country" 
                                class="form-control @error('country') error @enderror" 
                                required>
                            <option value="">Select Country</option>
                            @foreach(\App\Helpers\CountryHelper::getCountries() as $code => $country)
                                <option value="{{ $country }}" 
                                        {{ old('country', $author?->country) === $country ? 'selected' : '' }}>
                                    {{ $country }}
                                </option>
                            @endforeach
                        </select>
                        @error('country')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="specialization" class="form-label">
                            Specialization
                        </label>
                        <input type="text" 
                               id="specialization" 
                               name="specialization" 
                               class="form-control @error('specialization') error @enderror" 
                               value="{{ old('specialization', $author?->specialization) }}">
                        @error('specialization')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Your area of expertise or research focus.</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="bio" class="form-label">
                            Biography
                        </label>
                        <textarea id="bio" 
                                  name="bio" 
                                  class="form-control @error('bio') error @enderror" 
                                  rows="4">{{ old('bio', $author?->bio) }}</textarea>
                        @error('bio')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Brief description of your academic background and research interests (optional).</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="orcid" class="form-label">
                            ORCID ID
                        </label>
                        <input type="text" 
                               id="orcid" 
                               name="orcid" 
                               class="form-control @error('orcid') error @enderror" 
                               value="{{ old('orcid', $author?->orcid) }}"
                               placeholder="0000-0000-0000-0000">
                        @error('orcid')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">
                            Your ORCID identifier (optional but recommended). 
                            <a href="https://orcid.org/" target="_blank" class="text-primary">Get your ORCID ID</a>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="profile_image" class="form-label">
                            Profile Image
                        </label>
                        <input type="file" 
                               id="profile_image" 
                               name="profile_image" 
                               class="form-control @error('profile_image') error @enderror"
                               accept="image/*"
                               data-max-size="2097152">
                        @error('profile_image')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Upload a professional photo (max 2MB, JPG/PNG).</div>
                        
                        @if($author?->profile_image)
                            <div class="current-image mt-2">
                                <img src="{{ asset('uploads/authors/profiles/' . $author->profile_image) }}" 
                                     alt="Current Profile" 
                                     style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                                <span class="text-muted d-block mt-1">Current image</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Update Author Information
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Account Actions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Account Actions</h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>Export Data</h4>
                            <p>Download all your account data and submissions.</p>
                        </div>
                        <button class="btn btn-outline btn-sm" onclick="exportData()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>
                    
                    <div class="action-item">
                        <div class="action-info">
                            <h4>Account Verification</h4>
                            <p>Verify your account for enhanced security.</p>
                        </div>
                        <button class="btn btn-outline btn-sm" onclick="verifyAccount()">
                            <i class="fas fa-shield-alt"></i>
                            Verify
                        </button>
                    </div>
                    
                    <div class="action-item border-danger">
                        <div class="action-info">
                            <h4 class="text-danger">Delete Account</h4>
                            <p>Permanently delete your account and all data.</p>
                        </div>
                        <button class="btn btn-danger btn-sm" onclick="showDeleteAccountModal()">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-backdrop" onclick="hideDeleteAccountModal()"></div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Delete Account
                </h5>
                <button type="button" class="modal-close" onclick="hideDeleteAccountModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle alert-icon"></i>
                    <strong>Warning!</strong> This action cannot be undone.
                </div>
                
                <p>Are you sure you want to delete your account? This will permanently remove:</p>
                <ul>
                    <li>Your profile information</li>
                    <li>All submitted manuscripts</li>
                    <li>Review history</li>
                    <li>All associated data</li>
                </ul>
                
                <form method="POST" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                    @csrf
                    @method('DELETE')
                    
                    <div class="form-group">
                        <label for="password_delete" class="form-label">
                            Enter your password to confirm:
                        </label>
                        <input type="password" 
                               id="password_delete" 
                               name="password" 
                               class="form-control" 
                               required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="hideDeleteAccountModal()">Cancel</button>
                <button type="submit" form="deleteAccountForm" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .profile-completion-status {
        padding: 1rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
    }

    .completion-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .completion-text {
        font-weight: 600;
        color: var(--primary-color);
    }

    .completion-percentage {
        font-size: 1.25rem;
        font-weight: 700;
    }

    .completion-checklist {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .checklist-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }

    .checklist-item.completed {
        color: var(--success-color);
    }

    .checklist-item.pending {
        color: var(--accent-color);
    }

    .checklist-item.optional {
        color: var(--info-color);
    }

    .checklist-item i {
        width: 16px;
        text-align: center;
    }

    .account-actions {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .action-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .action-item:hover {
        box-shadow: var(--shadow);
    }

    .action-item.border-danger {
        border-color: var(--accent-color);
        background: rgba(231, 76, 60, 0.05);
    }

    .action-info h4 {
        margin: 0 0 0.25rem 0;
        font-size: 1rem;
        font-weight: 600;
    }

    .action-info p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--medium-gray);
    }

    .current-image {
        text-align: center;
        padding: 1rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
    }

    /* Modal Styles */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .modal.show {
        display: flex;
    }

    .modal-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
    }

    .modal-dialog {
        position: relative;
        width: 100%;
        max-width: 500px;
        margin: 1rem;
        z-index: 10000;
    }

    .modal-content {
        background: white;
        border-radius: var(--border-radius);
        border: none;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }

    .modal-header {
        background: var(--light-gray);
        border-bottom: 1px solid var(--border-color);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: var(--medium-gray);
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .modal-close:hover {
        background: var(--border-color);
        color: var(--dark-gray);
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        background: var(--light-gray);
        border-top: 1px solid var(--border-color);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    @media (max-width: 768px) {
        .completion-checklist {
            grid-template-columns: 1fr;
        }
        
        .action-item {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .modal-dialog {
            margin: 0.5rem;
        }

        .modal-header,
        .modal-body,
        .modal-footer {
            padding: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Password confirmation validation
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmation = this.value;
        
        if (password !== confirmation) {
            this.classList.add('error');
            this.setCustomValidity('Passwords do not match');
        } else {
            this.classList.remove('error');
            this.setCustomValidity('');
        }
    });

    // ORCID validation
    document.getElementById('orcid').addEventListener('input', function() {
        const orcid = this.value;
        const orcidPattern = /^\d{4}-\d{4}-\d{4}-\d{3}[0-9X]$/;
        
        if (orcid && !orcidPattern.test(orcid)) {
            this.classList.add('error');
            this.setCustomValidity('Please enter a valid ORCID ID (e.g., 0000-0000-0000-0000)');
        } else {
            this.classList.remove('error');
            this.setCustomValidity('');
        }
    });

    // Modal Functions
    function showDeleteAccountModal() {
        const modal = document.getElementById('deleteAccountModal');
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
            
            // Focus on password field
            setTimeout(() => {
                const passwordField = document.getElementById('password_delete');
                if (passwordField) {
                    passwordField.focus();
                }
            }, 100);
        }
    }

    function hideDeleteAccountModal() {
        const modal = document.getElementById('deleteAccountModal');
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
            
            // Clear password field
            const passwordField = document.getElementById('password_delete');
            if (passwordField) {
                passwordField.value = '';
            }
        }
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideDeleteAccountModal();
        }
    });

    // Account actions
    function exportData() {
        showLoading();
        // Add export functionality here
        setTimeout(() => {
            hideLoading();
            alert('Data export feature coming soon!');
        }, 2000);
    }

    function verifyAccount() {
        alert('Account verification feature coming soon!');
    }

    // Form submission handlers
    document.getElementById('userProfileForm').addEventListener('submit', function(e) {
        showLoading();
    });

    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        showLoading();
    });

    document.getElementById('authorProfileForm').addEventListener('submit', function(e) {
        showLoading();
    });

    document.getElementById('deleteAccountForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password_delete').value;
        if (!password) {
            e.preventDefault();
            alert('Please enter your password to confirm account deletion.');
            return false;
        }
        
        if (!confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.')) {
            e.preventDefault();
            return false;
        }
        
        showLoading();
    });

    // Initialize file upload handlers
    handleFileUpload('profile_image', ['image/jpeg', 'image/png', 'image/gif'], 2097152);
</script>
@endpush 