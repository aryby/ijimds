@extends('layouts.reviewer')

@section('title', 'Profile')
@section('header', 'Profile')
@section('breadcrumb', 'Profile Management')

@section('content')
@php
$user = auth()->user();
$totalAssignments = $user->reviewerAssignments->count();
$completedReviews = $user->reviewerAssignments->where('status', 'submitted')->count();
$pendingReviews = $user->reviewerAssignments->where('status', 'invited')->count();
$activeReviews = $user->reviewerAssignments->where('status', 'agreed')->count();

// Calculate profile completion
$requiredFields = [
'name' => $user->name,
'email' => $user->email,
'email_verified' => $user->email_verified_at
];
$completedFields = count(array_filter($requiredFields));
$totalRequiredFields = count($requiredFields);
$completionPercentage = $totalRequiredFields > 0 ? round(($completedFields / $totalRequiredFields) * 100) : 100;
$profileComplete = $completionPercentage === 100;
@endphp

<div class="profile-page">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4f46e5&color=fff&size=120"
                alt="Profile Avatar" class="avatar-image">
            <div class="avatar-overlay">
                <i class="fas fa-camera"></i>
            </div>
        </div>
        <div class="profile-info">
            <h1 class="profile-name">{{ $user->name }}</h1>
            <p class="profile-role">
                <i class="fas fa-user-tie"></i>
                Peer Reviewer
            </p>
            <p class="profile-email">
                <i class="fas fa-envelope"></i>
                {{ $user->email }}
                @if($user->email_verified_at)
                <span class="verification-badge verified">
                    <i class="fas fa-check-circle"></i>
                    Verified
                </span>
                @else
                <span class="verification-badge unverified">
                    <i class="fas fa-exclamation-circle"></i>
                    Unverified
                </span>
                @endif
            </p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $totalAssignments }}</span>
                    <span class="stat-label">Total Reviews</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $completedReviews }}</span>
                    <span class="stat-label">Completed</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $activeReviews }}</span>
                    <span class="stat-label">Active</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Profile Completion Status -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-chart-pie"></i>
                    Profile Completion Status
                </h2>
            </div>
            <div class="card-body">
                <div class="completion-status">
                    <div class="completion-header">
                        <span class="completion-text">Profile Completion</span>
                        <span class="completion-percentage {{ $profileComplete ? 'complete' : 'incomplete' }}">
                            {{ $completionPercentage }}%
                        </span>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar {{ $profileComplete ? 'complete' : 'incomplete' }}"
                            style="width: {{ $completionPercentage }}%"></div>
                    </div>

                    <div class="completion-checklist">
                        <div class="checklist-item {{ $user->name ? 'completed' : 'pending' }}">
                            <i class="fas fa-{{ $user->name ? 'check-circle' : 'times-circle' }}"></i>
                            <span>Full Name</span>
                        </div>
                        <div class="checklist-item {{ $user->email ? 'completed' : 'pending' }}">
                            <i class="fas fa-{{ $user->email ? 'check-circle' : 'times-circle' }}"></i>
                            <span>Email Address</span>
                        </div>
                        <div class="checklist-item {{ $user->email_verified_at ? 'completed' : 'pending' }}">
                            <i class="fas fa-{{ $user->email_verified_at ? 'check-circle' : 'times-circle' }}"></i>
                            <span>Email Verification</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Forms Grid -->
        <div class="profile-grid">
            <!-- Personal Information -->
            <div class="profile-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}" id="personalInfoForm">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Full Name <span class="required">*</span>
                                </label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') error @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="form-help">Your full name as it appears on official documents.</div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email Address <span class="required">*</span>
                                </label>
                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') error @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="form-help">
                                    Your primary email address for review notifications.
                                    @if(!$user->email_verified_at)
                                    <br><strong class="text-warning">Email verification required.</strong>
                                    <form method="POST" action="{{ route('verification.send') }}"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline">
                                            <i class="fas fa-paper-plane"></i>
                                            Resend Verification
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="username" class="form-label">
                                    <i class="fas fa-at"></i>
                                    Username
                                </label>
                                <input type="text" id="username" name="username"
                                    class="form-control @error('username') error @enderror"
                                    value="{{ old('username', $user->username) }}" readonly>
                                <div class="form-help">Your unique username identifier (cannot be changed).</div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Update Personal Information
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="profile-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-shield-alt"></i>
                            Security Settings
                        </h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}" id="passwordForm">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="current_password" class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Current Password <span class="required">*</span>
                                </label>
                                <input type="password" id="current_password" name="current_password"
                                    class="form-control @error('current_password') error @enderror" required>
                                @error('current_password')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="fas fa-key"></i>
                                    New Password <span class="required">*</span>
                                </label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') error @enderror" required>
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
                                    <i class="fas fa-key"></i>
                                    Confirm New Password <span class="required">*</span>
                                </label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control @error('password_confirmation') error @enderror" required>
                                @error('password_confirmation')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-shield-alt"></i>
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- Profile Forms Grid -->
        <div class="profile-grid">
            <!-- Personal Information -->
            <div class="profile-section">

                <!-- Review Statistics -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-chart-bar"></i>
                            Review Statistics
                        </h2>
                    </div>
                    <div class="card-body">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon primary">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ $totalAssignments }}</div>
                                    <div class="stat-label">Total Assignments</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ $completedReviews }}</div>
                                    <div class="stat-label">Reviews Completed</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon warning">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ $pendingReviews }}</div>
                                    <div class="stat-label">Pending Response</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon info">
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-number">{{ $activeReviews }}</div>
                                    <div class="stat-label">Active Reviews</div>
                                </div>
                            </div>
                        </div>

                        @if($totalAssignments > 0)
                        <div class="review-performance">
                            <h4>Performance Metrics</h4>
                            <div class="performance-grid">
                                <div class="performance-item">
                                    <span class="performance-label">Completion Rate</span>
                                    <span class="performance-value">{{ $totalAssignments > 0 ? round(($completedReviews
                                        / $totalAssignments) * 100) : 0 }}%</span>
                                </div>
                                <div class="performance-item">
                                    <span class="performance-label">Response Rate</span>
                                    <span class="performance-value">{{ $totalAssignments > 0 ? round((($completedReviews
                                        + $activeReviews) / $totalAssignments) * 100) : 0 }}%</span>
                                </div>
                                <div class="performance-item">
                                    <span class="performance-label">Average Review Time</span>
                                    <span class="performance-value">14 days</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="profile-section">
                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-history"></i>
                            Recent Review Activity
                        </h2>
                    </div>
                    <div class="card-body">
                        @if($user->reviewerAssignments->count() > 0)
                        <div class="activity-timeline">
                            @foreach($user->reviewerAssignments->sortByDesc('invited_at')->take(5) as $assignment)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    @if($assignment->status === 'submitted')
                                    <i class="fas fa-check-circle text-success"></i>
                                    @elseif($assignment->status === 'agreed')
                                    <i class="fas fa-play text-info"></i>
                                    @elseif($assignment->status === 'invited')
                                    <i class="fas fa-clock text-warning"></i>
                                    @else
                                    <i class="fas fa-file-alt text-secondary"></i>
                                    @endif
                                </div>
                                <div class="activity-content">
                                    <h4>{{ $assignment->submission->title ?? 'Untitled Submission' }}</h4>
                                    <p class="activity-meta">
                                        <span class="activity-status">
                                            @if($assignment->status === 'submitted')
                                            Review Submitted
                                            @elseif($assignment->status === 'agreed')
                                            Review In Progress
                                            @elseif($assignment->status === 'invited')
                                            Invitation Pending
                                            @else
                                            {{ ucfirst($assignment->status) }}
                                            @endif
                                        </span>
                                        <span class="activity-date">{{ $assignment->invited_at ?
                                            $assignment->invited_at->diffForHumans() : 'Recently' }}</span>
                                    </p>
                                </div>
                                <div class="activity-actions">
                                    <a href="{{ route('reviewer.assignment.show', $assignment->id) }}"
                                        class="btn btn-sm btn-outline">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h3>No Review Activity</h3>
                            <p>You haven't been assigned any reviews yet. Your review activity will appear here once you
                                receive assignments.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Actions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-cogs"></i>
                    Account Actions
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-download"></i>
                                Export Data
                            </h4>
                            <p>Download all your review data and account information.</p>
                        </div>
                        <button class="btn btn-outline" onclick="exportData()">
                            <i class="fas fa-download"></i>
                            Export
                        </button>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-bell"></i>
                                Notification Preferences
                            </h4>
                            <p>Manage your email notification settings.</p>
                        </div>
                        <button class="btn btn-outline" onclick="showNotificationSettings()">
                            <i class="fas fa-cog"></i>
                            Settings
                        </button>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-shield-alt"></i>
                                Two-Factor Authentication
                            </h4>
                            <p>Enhance your account security with 2FA.</p>
                        </div>
                        <button class="btn btn-outline" onclick="setup2FA()">
                            <i class="fas fa-shield-alt"></i>
                            Setup
                        </button>
                    </div>

                    <div class="action-item danger">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-trash"></i>
                                Delete Account
                            </h4>
                            <p>Permanently delete your account and all associated data.</p>
                        </div>
                        <button class="btn btn-danger" onclick="showDeleteAccountModal()">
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
<div id="deleteAccountModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Delete Account</h3>
            <button class="modal-close" onclick="closeDeleteAccountModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Warning:</strong> This action cannot be undone. All your review data will be permanently
                deleted.
            </div>

            <form method="POST" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                @csrf
                @method('DELETE')

                <div class="form-group">
                    <label for="delete_password" class="form-label">
                        Confirm your password to delete account:
                    </label>
                    <input type="password" id="delete_password" name="password" class="form-control" required>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeDeleteAccountModal()">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i>
                        Delete Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Profile Header */
    .profile-header {
        color: var(--text-on-primary);
        border-radius: var(--radius-lg);
        padding: var(--spacing-xl);
        margin-bottom: var(--spacing-lg);
        display: flex;
        align-items: center;
        gap: var(--spacing-xl);
        box-shadow: var(--shadow-2);
    }

    .profile-avatar {
        position: relative;
        flex-shrink: 0;
    }

    .avatar-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.2);
        transition: all var(--transition-normal);
    }

    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity var(--transition-normal);
        cursor: pointer;
    }

    .profile-avatar:hover .avatar-overlay {
        opacity: 1;
    }

    .avatar-overlay i {
        font-size: 1.5rem;
        color: white;
    }

    .profile-info {
        flex: 1;
    }

    .profile-name {
        font-size: var(--font-size-3xl);
        font-weight: 700;
        margin-bottom: var(--spacing-sm);
    }

    .profile-role {
        font-size: var(--font-size-lg);
        opacity: 0.9;
        margin-bottom: var(--spacing-xs);
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
    }

    .profile-email {
        font-size: var(--font-size-base);
        opacity: 0.8;
        margin-bottom: var(--spacing-lg);
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
    }

    .verification-badge {
        padding: var(--spacing-xs) var(--spacing-sm);
        border-radius: var(--radius-sm);
        font-size: var(--font-size-xs);
        font-weight: 600;
        margin-left: var(--spacing-sm);
    }

    .verification-badge.verified {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .verification-badge.unverified {
        background: rgba(251, 146, 60, 0.2);
        color: #fb923c;
    }

    .profile-stats {
        display: flex;
        gap: var(--spacing-xl);
    }

    .profile-stats .stat-item {
        text-align: center;
    }

    .profile-stats .stat-number {
        display: block;
        font-size: var(--font-size-2xl);
        font-weight: 700;
        margin-bottom: var(--spacing-xs);
    }

    .profile-stats .stat-label {
        font-size: var(--font-size-sm);
        opacity: 0.8;
    }

    /* Profile Content */
    .profile-content {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-lg);
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--spacing-lg);
    }

    .profile-section {
        display: flex;
        flex-direction: column;
    }

    /* Completion Status */
    .completion-status {
        padding: var(--spacing-md);
    }

    .completion-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--spacing-md);
    }

    .completion-text {
        font-size: var(--font-size-lg);
        font-weight: 600;
        color: var(--text-primary);
    }

    .completion-percentage {
        font-size: var(--font-size-xl);
        font-weight: 700;
    }

    .completion-percentage.complete {
        color: var(--success-color);
    }

    .completion-percentage.incomplete {
        color: var(--warning-color);
    }

    .progress-container {
        background: var(--surface-hover);
        border-radius: var(--radius-full);
        height: 8px;
        margin-bottom: var(--spacing-lg);
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        border-radius: var(--radius-full);
        transition: width var(--transition-slow);
    }

    .progress-bar.complete {
        background: var(--success-color);
    }

    .progress-bar.incomplete {
        background: var(--warning-color);
    }

    .completion-checklist {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-md);
    }

    .checklist-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        font-size: var(--font-size-sm);
    }

    .checklist-item.completed {
        color: var(--success-color);
    }

    .checklist-item.pending {
        color: var(--warning-color);
    }

    .checklist-item i {
        font-size: var(--font-size-base);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: var(--spacing-md);
        margin-bottom: var(--spacing-lg);
    }

    .stat-card {
        background: var(--surface-color);
        border-radius: var(--radius-lg);
        padding: var(--spacing-lg);
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
        border: 1px solid var(--border-color);
        transition: all var(--transition-normal);
    }

    .stat-card:hover {
        box-shadow: var(--shadow-1);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--font-size-lg);
        color: var(--text-on-primary);
        flex-shrink: 0;
    }

    .stat-icon.primary {
        background: var(--primary-color);
    }

    .stat-icon.success {
        background: var(--success-color);
    }

    .stat-icon.warning {
        background: var(--warning-color);
    }

    .stat-icon.info {
        background: var(--info-color);
    }

    .stat-content {
        flex: 1;
    }

    .stat-content .stat-number {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: var(--spacing-xs);
    }

    .stat-content .stat-label {
        font-size: var(--font-size-sm);
        color: var(--text-secondary);
    }

    /* Review Performance */
    .review-performance {
        border-top: 1px solid var(--divider-color);
        padding-top: var(--spacing-lg);
    }

    .review-performance h4 {
        font-size: var(--font-size-lg);
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: var(--spacing-md);
    }

    .performance-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: var(--spacing-md);
    }

    .performance-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-md);
        background: var(--surface-hover);
        border-radius: var(--radius-md);
    }

    .performance-label {
        font-size: var(--font-size-sm);
        color: var(--text-secondary);
    }

    .performance-value {
        font-size: var(--font-size-base);
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Activity Timeline */
    .activity-timeline {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-md);
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
        padding: var(--spacing-md);
        background: var(--surface-color);
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        transition: all var(--transition-normal);
    }

    .activity-item:hover {
        background: var(--surface-hover);
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-md);
        background: var(--surface-hover);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--font-size-base);
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-content h4 {
        font-size: var(--font-size-base);
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: var(--spacing-xs);
    }

    .activity-meta {
        display: flex;
        gap: var(--spacing-md);
        font-size: var(--font-size-sm);
        color: var(--text-secondary);
        margin: 0;
    }

    .activity-status {
        font-weight: 500;
    }

    .activity-actions {
        flex-shrink: 0;
    }

    /* Account Actions */
    .account-actions {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-lg);
    }

    .action-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-lg);
        background: var(--surface-color);
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        transition: all var(--transition-normal);
    }

    .action-item:hover {
        background: var(--surface-hover);
    }

    .action-item.danger {
        border-color: var(--error-color);
        background: var(--error-surface);
    }

    .action-info h4 {
        font-size: var(--font-size-base);
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: var(--spacing-xs);
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
    }

    .action-info p {
        font-size: var(--font-size-sm);
        color: var(--text-secondary);
        margin: 0;
    }

    /* Modal Styles */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: var(--surface-elevated);
        border-radius: var(--radius-lg);
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: var(--shadow-3);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-lg);
        border-bottom: 1px solid var(--divider-color);
    }

    .modal-header h3 {
        margin: 0;
        font-size: var(--font-size-lg);
        color: var(--text-primary);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: var(--font-size-lg);
        color: var(--text-secondary);
        cursor: pointer;
        padding: var(--spacing-sm);
        border-radius: var(--radius-sm);
        transition: all var(--transition-fast);
    }

    .modal-close:hover {
        background: var(--surface-hover);
        color: var(--text-primary);
    }

    .modal-body {
        padding: var(--spacing-lg);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
            gap: var(--spacing-lg);
        }

        .profile-stats {
            justify-content: center;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .performance-grid {
            grid-template-columns: 1fr;
        }

        .activity-item {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--spacing-md);
        }

        .activity-actions {
            align-self: flex-end;
        }

        .action-item {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--spacing-md);
        }
    }

    @media (max-width: 480px) {
        .profile-header {
            padding: var(--spacing-lg);
        }

        .profile-stats {
            flex-direction: column;
            gap: var(--spacing-lg);
        }

        .modal-content {
            margin: var(--spacing-md);
            width: calc(100% - 2rem);
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Profile page functionality
    document.addEventListener('DOMContentLoaded', function () {
        // Handle form submissions
        handleFormSubmission('personalInfoForm');
        handleFormSubmission('passwordForm');

        // Initialize tooltips
        initializeTooltips();

        // Auto-hide success messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('alert-success')) {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }
            });
        }, 5000);
    });

    // Delete account modal functions
    function showDeleteAccountModal() {
        document.getElementById('deleteAccountModal').style.display = 'flex';
    }

    function closeDeleteAccountModal() {
        document.getElementById('deleteAccountModal').style.display = 'none';
        document.getElementById('deleteAccountForm').reset();
    }

    // Feature placeholder functions
    function exportData() {
        showLoading();
        setTimeout(() => {
            hideLoading();
            alert('Data export functionality will be available soon!');
        }, 1000);
    }

    function showNotificationSettings() {
        alert('Notification settings will be available soon!');
    }

    function setup2FA() {
        alert('Two-factor authentication setup will be available soon!');
    }

    function initializeTooltips() {
        // Add tooltip functionality if needed
        const tooltips = document.querySelectorAll('[data-tooltip]');
        tooltips.forEach(element => {
            element.addEventListener('mouseenter', function () {
                // Show tooltip
            });
            element.addEventListener('mouseleave', function () {
                // Hide tooltip
            });
        });
    }

    // Close modal when clicking outside
    document.getElementById('deleteAccountModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeDeleteAccountModal();
        }
    });

    // Handle delete account form submission
    document.getElementById('deleteAccountForm').addEventListener('submit', function (e) {
        const confirmed = confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.');
        if (!confirmed) {
            e.preventDefault();
        }
    });
</script>
@endpush
@endsection