@extends('layouts.author')

@section('title', 'Help & Support')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="fas fa-life-ring text-success me-2"></i>
                        Help & Support Center
                    </h1>
                    <p class="text-muted mb-0">Find answers to your questions and get help with the submission process</p>
                </div>
                <div class="d-flex gap-3">
                    <div class="text-center">
                        <div class="h4 mb-0 text-success">24/7</div>
                        <small class="text-muted">Support</small>
                    </div>
                    <div class="text-center">
                        <div class="h4 mb-0 text-info">20+</div>
                        <small class="text-muted">FAQ Topics</small>
                    </div>
                    <div class="text-center">
                        <div class="h4 mb-0 text-warning">< 24h</div>
                        <small class="text-muted">Response Time</small>
                    </div>
                </div>
            </div>

            <!-- Quick Help -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Help
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-envelope fa-2x text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Contact Support</h6>
                                    <p class="text-muted mb-2 small">Get direct help from our support team via email</p>
                                    <a href="mailto:support@ijimds.com" class="btn btn-sm btn-primary">
                                        <i class="fas fa-envelope me-1"></i>
                                        Email Support
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-download fa-2x text-success"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Author Guidelines</h6>
                                    <p class="text-muted mb-2 small">Download the complete author guidelines document</p>
                                    <a href="{{ asset('assets/docx/guide-for-authors.docx') }}" class="btn btn-sm btn-success" target="_blank">
                                        <i class="fas fa-download me-1"></i>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-file-alt fa-2x text-info"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Manuscript Template</h6>
                                    <p class="text-muted mb-2 small">Download the official manuscript template</p>
                                    <a href="{{ asset('assets/EMD_template.docx') }}" class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-download me-1"></i>
                                        Download Template
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Frequently Asked Questions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-question-circle text-primary me-2"></i>
                        Frequently Asked Questions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        <!-- Submission Process -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    <i class="fas fa-upload me-2"></i>
                                    How do I submit a manuscript?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>To submit your manuscript to IJIMDS:</p>
                                    <ol>
                                        <li><strong>Prepare your manuscript:</strong> Use our official template and follow the formatting guidelines</li>
                                        <li><strong>Create an account:</strong> Register as an author if you haven't already</li>
                                        <li><strong>Go to "New Submission":</strong> Click the submission button in your dashboard</li>
                                        <li><strong>Fill out the form:</strong> Provide title, abstract, keywords, and author information</li>
                                        <li><strong>Upload files:</strong> Upload your manuscript, cover letter, and any supplementary materials</li>
                                        <li><strong>Review and submit:</strong> Check all information and submit your manuscript</li>
                                    </ol>
                                    <p>You'll receive a confirmation email with your submission ID once completed.</p>
                                </div>
                            </div>
                        </div>

                        <!-- File Requirements -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    <i class="fas fa-file-pdf me-2"></i>
                                    What file formats are accepted?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p><strong>Manuscript files:</strong></p>
                                    <ul>
                                        <li>PDF format (preferred for review)</li>
                                        <li>Microsoft Word (.docx)</li>
                                        <li>Maximum file size: 25 MB</li>
                                    </ul>
                                    <p><strong>Supplementary files:</strong></p>
                                    <ul>
                                        <li>Data files: Excel (.xlsx), CSV, TXT</li>
                                        <li>Images: PNG, JPG, TIFF (high resolution)</li>
                                        <li>Videos: MP4, AVI (max 100 MB)</li>
                                        <li>Archives: ZIP, RAR</li>
                                    </ul>
                                    <p><strong>Cover letter:</strong> PDF or Word format, maximum 2 pages</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review Process -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    <i class="fas fa-search me-2"></i>
                                    What is the review process?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Our peer review process follows these steps:</p>
                                    <ol>
                                        <li><strong>Initial Check (1-2 days):</strong> Editorial office checks formatting and scope</li>
                                        <li><strong>Editor Assignment (3-5 days):</strong> Manuscript assigned to handling editor</li>
                                        <li><strong>Reviewer Selection (1 week):</strong> Editor invites qualified reviewers</li>
                                        <li><strong>Peer Review (3-4 weeks):</strong> Reviewers evaluate and provide recommendations</li>
                                        <li><strong>Editorial Decision (1 week):</strong> Editor makes final decision based on reviews</li>
                                        <li><strong>Author Notification:</strong> You receive the decision and reviewer comments</li>
                                    </ol>
                                    <p><strong>Journal Timeline:</strong></p>
                                    <ul>
                                        <li><strong>Submission to First Decision:</strong> 26 days</li>
                                        <li><strong>Submission to Acceptance:</strong> 86 days</li>
                                        <li><strong>Accept to Publish:</strong> 21 days</li>
                                        <li><strong>Acceptance Rate:</strong> 25%</li>
                                    </ul>
                                    <p><strong>Total time:</strong> Typically 26 days from submission to first decision.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Revision Process -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    <i class="fas fa-edit me-2"></i>
                                    How do I submit a revision?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>If your manuscript requires revision:</p>
                                    <ol>
                                        <li><strong>Review the comments:</strong> Carefully read all reviewer and editor comments</li>
                                        <li><strong>Prepare your revision:</strong> Address all points raised by reviewers</li>
                                        <li><strong>Create a response letter:</strong> Detail how you addressed each comment</li>
                                        <li><strong>Upload revised files:</strong> Use the "Submit Revision" option in your dashboard</li>
                                        <li><strong>Highlight changes:</strong> Use track changes or highlight modifications</li>
                                    </ol>
                                    <p><strong>Deadlines:</strong></p>
                                    <ul>
                                        <li>Minor revisions: 4 weeks</li>
                                        <li>Major revisions: 8 weeks</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Manuscript Status -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                    <i class="fas fa-info-circle me-2"></i>
                                    What do the different manuscript statuses mean?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Submission Statuses:</strong></p>
                                            <ul>
                                                <li><span class="badge bg-info me-2">Submitted</span>Received and being processed</li>
                                                <li><span class="badge bg-warning me-2">Under Review</span>Being evaluated by reviewers</li>
                                                <li><span class="badge bg-primary me-2">Under Revision</span>Awaiting your revision</li>
                                                <li><span class="badge bg-success me-2">Accepted</span>Accepted for publication</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Decision Types:</strong></p>
                                            <ul>
                                                <li><strong>Accept:</strong> No changes needed</li>
                                                <li><strong>Minor Revision:</strong> Small changes required</li>
                                                <li><strong>Major Revision:</strong> Significant changes needed</li>
                                                <li><strong>Reject:</strong> Not suitable for publication</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Journal Information -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                                    <i class="fas fa-info-circle me-2"></i>
                                    What are the journal details and timeline?
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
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
                                            <p><strong>Processing Timeline:</strong></p>
                                            <ul>
                                                <li><strong>Submission to First Decision:</strong> 26 days</li>
                                                <li><strong>Submission to Acceptance:</strong> 86 days</li>
                                                <li><strong>Accept to Publish:</strong> 21 days</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Publication Fees -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSeven">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven">
                                    <i class="fas fa-dollar-sign me-2"></i>
                                    Are there any publication fees?
                                </button>
                            </h2>
                            <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p><strong>International Journal of Intelligent Management and Data Systems follows an open access model:</strong></p>
                                    <ul>
                                        <li><strong>Article Processing Charge (APC):</strong> $200 USD per accepted article</li>
                                        <li><strong>When charged:</strong> Only after acceptance for publication</li>
                                        <li><strong>What's included:</strong> Editorial processing, peer review, copyediting, and online publication</li>
                                        <li><strong>Waivers available:</strong> For authors from developing countries or with financial constraints</li>
                                    </ul>
                                    <p><strong>No charges for:</strong></p>
                                    <ul>
                                        <li>Submission and review process</li>
                                        <li>Rejected manuscripts</li>
                                        <li>Withdrawn submissions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-address-book text-info me-2"></i>
                        Contact Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="mb-3">Editorial Office</h6>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-envelope text-primary me-3"></i>
                                <div>
                                    <strong>Email:</strong> editor@ijimds.com
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-phone text-primary me-3"></i>
                                <div>
                                    <strong>Phone:</strong> +1 (555) 123-4567
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-primary me-3"></i>
                                <div>
                                    <strong>Hours:</strong> Monday - Friday, 9 AM - 5 PM EST
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Technical Support</h6>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-envelope text-success me-3"></i>
                                <div>
                                    <strong>Email:</strong> support@ijimds.com
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-globe text-success me-3"></i>
                                <div>
                                    <strong>Website:</strong> www.ijimds.com
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-headset text-success me-3"></i>
                                <div>
                                    <strong>Response Time:</strong> Within 24 hours
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Resources -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book text-warning me-2"></i>
                        Additional Resources
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('home') }}" class="btn btn-outline-primary w-100" target="_blank">
                                <i class="fas fa-globe d-block mb-2"></i>
                                Journal Website
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('ethical-policies') }}" class="btn btn-outline-secondary w-100" target="_blank">
                                <i class="fas fa-gavel d-block mb-2"></i>
                                Ethical Policies
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('editorial-board') }}" class="btn btn-outline-info w-100" target="_blank">
                                <i class="fas fa-users d-block mb-2"></i>
                                Editorial Board
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('author.dashboard') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-tachometer-alt d-block mb-2"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto-open first FAQ item
document.addEventListener('DOMContentLoaded', function() {
    // Bootstrap 5 accordion is already handled by data attributes
    console.log('Support page loaded');
});
</script>
@endpush
@endsection 