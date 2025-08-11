@extends('layouts.guest')

@section('title', 'Contact Us')

@section('content')

<!-- Main Content -->
<section class="content-section">
    <div>
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4">
                <!-- Contact Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-envelope me-2"></i>Send us a Message
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <form method="POST" action="{{ route('contact.submit') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-select @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                    <option value="Submission Question" {{ old('subject') == 'Submission Question' ? 'selected' : '' }}>Submission Question</option>
                                    <option value="Review Process" {{ old('subject') == 'Review Process' ? 'selected' : '' }}>Review Process</option>
                                    <option value="Technical Support" {{ old('subject') == 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                                    <option value="Editorial Board" {{ old('subject') == 'Editorial Board' ? 'selected' : '' }}>Editorial Board</option>
                                    <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('privacy') is-invalid @enderror" 
                                           type="checkbox" id="privacy" name="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        I agree to the <a href="#" class="academic-link">Privacy Policy</a> and consent to the processing of my personal data.
                                    </label>
                                    @error('privacy')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <button type="submit" class="button-home">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- FAQ Section -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-question-circle me-2"></i>Frequently Asked Questions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                        How long does the review process take?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p><strong>International Journal of Intelligent Management and Data Systems Timeline:</strong></p>
                                        <ul>
                                            <li><strong>Submission to First Decision:</strong> 15 days</li>
                                            <li><strong>Submission to Acceptance:</strong> 45 days</li>
                                            <li><strong>Accept to Publish:</strong> 11 days</li>
                                        </ul>
                                        <p>The initial review typically takes 3-4 weeks. The complete editorial process, including revisions, usually takes 45 days from submission to acceptance.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                        Is there a publication fee?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        No, International Journal of Intelligent Management and Data Systems is completely free for authors. There are no submission fees, publication fees, or any other charges.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                        What is the acceptance rate?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Our current acceptance rate is approximately 25%. We maintain high standards to ensure quality publications.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                        What are the journal details?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p><strong>International Journal of Intelligent Management and Data Systems (IJIMDS):</strong></p>
                                        <ul>
                                            <li><strong>Editor-in-Chief:</strong> Nassera Habbat, Hassan I University of Settat, Morocco</li>
                                            <li><strong>Frequency:</strong> Quarterly</li>
                                           {{--  <li><strong>ISSN:</strong> 3009-576X</li> --}}
                                            <li><strong>Acceptance Rate:</strong> 50%</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                                        How can I become a reviewer?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        If you're interested in becoming a reviewer, please send us your CV and a brief statement of your research interests. We welcome applications from qualified researchers.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Editorial Office -->
                <div class="sidebar-section mb-4">
                    <h3>Editorial Office</h3>
                    <div class="content">
                        <div class="mb-3">
                            <h6 class="text-primary-custom fw-semibold">International Journal of Intelligent Management and Data Systems </h6>
                            <p class="small mb-2">Scientific Research Discovery (SRD)</p>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="fw-semibold">Contact Information</h6>
                            <div class="small">
                                <p class="mb-1">
                                    <i class="fas fa-envelope me-2"></i>
                                    <a href="mailto:contact.emd@scird.org" class="academic-link">contact.emd@scird.org</a>
                                </p>
                                <p class="mb-1">
                                    <i class="fas fa-globe me-2"></i>
                                    <a href="https://www.scird.org" class="academic-link" target="_blank">www.scird.org</a>
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Response time: 24-48 hours
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="sidebar-section mb-4">
                    <h3>Office Hours</h3>
                    <div class="content">
                        <div class="stats-item">
                            <span class="stats-label">Monday - Friday</span>
                            <span class="stats-value">9:00 - 17:00</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Saturday</span>
                            <span class="stats-value">10:00 - 14:00</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Sunday</span>
                            <span class="stats-value">Closed</span>
                        </div>
                        <div class="stats-item">
                            <span class="stats-label">Time Zone</span>
                            <span class="stats-value">UTC+0</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="sidebar-section mb-4">
                    <h3>Quick Links</h3>
                    <div class="content">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('guide-for-authors') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-pen-fancy me-2 text-primary-custom"></i>Guide for Authors
                            </a>
                            <a href="{{ route('call-for-papers') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-bullhorn me-2 text-primary-custom"></i>Call for Papers
                            </a>
                            <a href="{{ route('editorial-board') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-users me-2 text-primary-custom"></i>Editorial Board
                            </a>
                            <a href="{{ route('ethical-policies') }}" class="list-group-item list-group-item-action border-0 px-0">
                                <i class="fas fa-shield-alt me-2 text-primary-custom"></i>Ethical Policies
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="sidebar-section">
                    <h3>Follow Us</h3>
                    <div class="content">
                        <div class="d-flex gap-2">
                            <a href="#" class="button-home">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="button-home">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="button-home">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="button-home">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 