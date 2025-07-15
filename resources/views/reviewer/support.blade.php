@extends('layouts.reviewer')

@section('title', 'Help & Support')
@section('header', 'Help & Support')
@section('breadcrumb', 'Support Center')

@section('content')
<div class="profile-page">
    <!-- Support Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <div class="stat-icon success" style="width: 120px; height: 120px; font-size: 3rem;">
                <i class="fas fa-life-ring"></i>
            </div>
        </div>
        <div class="profile-info">
            <h1 class="profile-name">Help & Support Center</h1>
            <p class="profile-role">
                <i class="fas fa-question-circle"></i>
                Find answers to your questions and get help with the review process
            </p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Support</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">15+</span>
                    <span class="stat-label">FAQ Topics</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">< 24h</span>
                    <span class="stat-label">Response Time</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Quick Help -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-bolt"></i>
                    Quick Help
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-envelope"></i>
                                Contact Support
                            </h4>
                            <p>Get direct help from our support team via email</p>
                        </div>
                        <a href="mailto:support@ijimds.com" class="btn btn-primary">
                            <i class="fas fa-envelope"></i>
                            Email Support
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-download"></i>
                                Reviewer Guidelines
                            </h4>
                            <p>Download the complete reviewer guidelines document</p>
                        </div>
                        <a href="{{ asset('assets/docx/guide-for-authors.docx') }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-download"></i>
                            Download PDF
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-video"></i>
                                Video Tutorials
                            </h4>
                            <p>Watch step-by-step video guides for the review process</p>
                        </div>
                        <button class="btn btn-outline" onclick="showVideoTutorials()">
                            <i class="fas fa-play"></i>
                            Watch Videos
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Frequently Asked Questions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-question-circle"></i>
                    Frequently Asked Questions
                </h2>
            </div>
            <div class="card-body">
                <div class="faq-container">
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                How do I accept or decline a review invitation?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>When you receive a review invitation, you can:</p>
                            <ul>
                                <li>Click the invitation link in your email</li>
                                <li>Go to "My Assignments" in your dashboard</li>
                                <li>Click "View Details" on the pending assignment</li>
                                <li>Use the Accept or Decline buttons</li>
                            </ul>
                            <p>Please respond within 7 days of receiving the invitation.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                What should I include in my review?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>A comprehensive review should include:</p>
                            <ul>
                                <li><strong>Summary:</strong> Brief overview of the manuscript's main findings</li>
                                <li><strong>Strengths:</strong> What the manuscript does well</li>
                                <li><strong>Weaknesses:</strong> Areas that need improvement</li>
                                <li><strong>Specific Comments:</strong> Detailed feedback on methodology, results, and conclusions</li>
                                <li><strong>Recommendation:</strong> Accept, minor revision, major revision, or reject</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                How long do I have to complete a review?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>The standard review period is <strong>3-4 weeks</strong> from the date you accept the assignment. This helps us maintain our target of <strong>26 days from submission to first decision</strong>. You can see your specific deadline in:</p>
                            <ul>
                                <li>The assignment details page</li>
                                <li>Your dashboard overview</li>
                                <li>Email reminders we send</li>
                            </ul>
                            <p><strong>Journal Timeline:</strong></p>
                            <ul>
                                <li><strong>Submission to First Decision:</strong> 26 days</li>
                                <li><strong>Submission to Acceptance:</strong> 86 days</li>
                                <li><strong>Accept to Publish:</strong> 21 days</li>
                            </ul>
                            <p>If you need an extension, please contact the editor as soon as possible.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                Can I download and read manuscripts offline?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! You can download manuscript files for offline reading:</p>
                            <ul>
                                <li>Go to the assignment details page</li>
                                <li>Click "Download Manuscript" to get the PDF</li>
                                <li>Download supplementary files if available</li>
                                <li>Review the cover letter for additional context</li>
                            </ul>
                            <p><strong>Note:</strong> Please keep downloaded files confidential and delete them after completing your review.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                What if I have a conflict of interest?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>You should decline the review if you have:</p>
                            <ul>
                                <li>Personal or professional relationship with the authors</li>
                                <li>Financial interest in the research</li>
                                <li>Recent collaboration with the authors</li>
                                <li>Any bias that might affect your judgment</li>
                            </ul>
                            <p>When declining, please briefly mention the conflict of interest to help the editor understand.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                How do I submit my completed review?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p>To submit your review:</p>
                            <ul>
                                <li>Go to "My Assignments" and find your active review</li>
                                <li>Click "Submit Review" or "View Details"</li>
                                <li>Select your recommendation (Accept, Minor Revision, Major Revision, Reject)</li>
                                <li>Enter your detailed comments in the text area</li>
                                <li>Click "Submit Recommendation" to complete the process</li>
                            </ul>
                            <p>You'll receive a confirmation email once your review is submitted.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h4>
                                <i class="fas fa-chevron-right faq-icon"></i>
                                What are the journal details and review timeline?
                            </h4>
                        </div>
                        <div class="faq-answer">
                            <p><strong>International Journal of Intelligent Management and Data Systems (IJIMDS):</strong></p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Journal Information:</strong></p>
                                    <ul>
                                        <li><strong>Editor-in-Chief:</strong> Nassera Habbat, Hassan I University of Settat, Morocco</li>
                                        <li><strong>Frequency:</strong> Quarterly</li>
                                        <li><strong>ISSN:</strong> 3009-576X</li>
                                        <li><strong>Acceptance Rate:</strong> 25%</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Review Timeline:</strong></p>
                                    <ul>
                                        <li><strong>Standard Review Period:</strong> 3-4 weeks</li>
                                        <li><strong>Submission to First Decision:</strong> 26 days</li>
                                        <li><strong>Submission to Acceptance:</strong> 86 days</li>
                                        <li><strong>Accept to Publish:</strong> 21 days</li>
                                    </ul>
                                </div>
                            </div>
                            <p><strong>Note:</strong> Please complete your review within the assigned timeframe to help maintain our fast publication schedule.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-address-book"></i>
                    Contact Information
                </h2>
            </div>
            <div class="card-body">
                <div class="profile-grid">
                    <div>
                        <h4>Editorial Office</h4>
                        <div class="submission-meta">
                            <div class="meta-item">
                                <i class="fas fa-envelope"></i>
                                <span><strong>Email:</strong> editor@ijimds.com</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-phone"></i>
                                <span><strong>Phone:</strong> +1 (555) 123-4567</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span><strong>Hours:</strong> Monday - Friday, 9 AM - 5 PM EST</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4>Technical Support</h4>
                        <div class="submission-meta">
                            <div class="meta-item">
                                <i class="fas fa-envelope"></i>
                                <span><strong>Email:</strong> support@ijimds.com</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-globe"></i>
                                <span><strong>Website:</strong> www.ijimds.com</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-headset"></i>
                                <span><strong>Response Time:</strong> Within 24 hours</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resources -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-book"></i>
                    Additional Resources
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-globe"></i>
                                Journal Website
                            </h4>
                            <p>Visit the main journal website for policies and information</p>
                        </div>
                        <a href="{{ route('home') }}" class="btn btn-outline" target="_blank">
                            <i class="fas fa-external-link-alt"></i>
                            Visit Website
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-gavel"></i>
                                Ethical Policies
                            </h4>
                            <p>Review our ethical guidelines and publication policies</p>
                        </div>
                        <a href="{{ route('ethical-policies') }}" class="btn btn-outline" target="_blank">
                            <i class="fas fa-book"></i>
                            Read Policies
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-users"></i>
                                Editorial Board
                            </h4>
                            <p>Meet our editorial board members and their expertise</p>
                        </div>
                        <a href="{{ route('editorial-board') }}" class="btn btn-outline" target="_blank">
                            <i class="fas fa-users"></i>
                            View Board
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-tachometer-alt"></i>
                                Back to Dashboard
                            </h4>
                            <p>Return to your reviewer dashboard</p>
                        </div>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.faq-container {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.faq-item {
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: all var(--transition-normal);
}

.faq-item:hover {
    box-shadow: var(--shadow-1);
}

.faq-question {
    padding: var(--spacing-lg);
    background: var(--surface-hover);
    cursor: pointer;
    transition: all var(--transition-fast);
    user-select: none;
}

.faq-question:hover {
    background: var(--primary-surface);
}

.faq-question h4 {
    margin: 0;
    font-size: var(--font-size-base);
    font-weight: 600;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.faq-icon {
    transition: transform var(--transition-fast);
    color: var(--primary-color);
    font-size: var(--font-size-sm);
}

.faq-item.active .faq-icon {
    transform: rotate(90deg);
}

.faq-answer {
    padding: 0 var(--spacing-lg) var(--spacing-lg) var(--spacing-lg);
    display: none;
    animation: fadeIn 0.3s ease-out;
}

.faq-item.active .faq-answer {
    display: block;
}

.faq-answer p {
    margin-bottom: var(--spacing-md);
    color: var(--text-secondary);
    line-height: 1.6;
}

.faq-answer ul {
    margin: var(--spacing-md) 0;
    padding-left: var(--spacing-xl);
}

.faq-answer li {
    margin-bottom: var(--spacing-sm);
    color: var(--text-secondary);
    line-height: 1.5;
}

.faq-answer strong {
    color: var(--text-primary);
}

.submission-meta {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    color: var(--text-secondary);
    font-size: var(--font-size-sm);
}

.profile-grid h4 {
    font-size: var(--font-size-lg);
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: var(--spacing-md);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .faq-question h4 {
        font-size: var(--font-size-sm);
    }
    
    .faq-question,
    .faq-answer {
        padding: var(--spacing-md);
    }
    
    .profile-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@push('scripts')
<script>
function toggleFAQ(element) {
    const faqItem = element.parentElement;
    const isActive = faqItem.classList.contains('active');
    
    // Close all FAQ items
    document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Open clicked item if it wasn't active
    if (!isActive) {
        faqItem.classList.add('active');
    }
}

function showVideoTutorials() {
    alert('Video tutorials will be available soon! In the meantime, please refer to the FAQ section and reviewer guidelines.');
}

// Auto-open first FAQ item
document.addEventListener('DOMContentLoaded', function() {
    const firstFaq = document.querySelector('.faq-item');
    if (firstFaq) {
        firstFaq.classList.add('active');
    }
});
</script>
@endpush
@endsection 