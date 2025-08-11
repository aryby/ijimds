@extends('layouts.admin')

@section('title', 'Edit Campaign')

@push('styles')
<style>
.ql-editor {
    min-height: 300px;
    max-height: 500px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    font-size: 14px;
    line-height: 1.6;
}
.ql-toolbar {
    border: 1px solid #ced4da;
    border-bottom: none;
    border-radius: 0.375rem 0.375rem 0 0;
    background-color: #f8f9fa;
}
.ql-container {
    border: 1px solid #ced4da;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
}
.ql-editor:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>
@endpush

@push('scripts')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="material-icon">edit</i> Edit Campaign: {{ $campaign->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.mail-campaigns.update', $campaign) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $campaign->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="type" class="form-label">Campaign Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="news" {{ old('type', $campaign->type) === 'news' ? 'selected' : '' }}>News</option>
                                        <option value="offer" {{ old('type', $campaign->type) === 'offer' ? 'selected' : '' }}>Offer</option>
                                        <option value="announcement" {{ old('type', $campaign->type) === 'announcement' ? 'selected' : '' }}>Announcement</option>
                                        <option value="custom" {{ old('type', $campaign->type) === 'custom' ? 'selected' : '' }}>Custom</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="subject" class="form-label">Email Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject', $campaign->subject) }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="recipient_type" class="form-label">Recipient Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('recipient_type') is-invalid @enderror" id="recipient_type" name="recipient_type" required>
                                        <option value="">Select Recipients</option>
                                        <option value="doctors" {{ old('recipient_type', $campaign->recipient_type) === 'doctors' ? 'selected' : '' }}>Doctors Only</option>
                                        <option value="users" {{ old('recipient_type', $campaign->recipient_type) === 'users' ? 'selected' : '' }}>Users Only</option>
                                        <option value="all" {{ old('recipient_type', $campaign->recipient_type) === 'all' ? 'selected' : '' }}>All (Doctors + Users)</option>
                                    </select>
                                    @error('recipient_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="scheduled_at" class="form-label">Schedule (Optional)</label>
                                    <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror" 
                                           id="scheduled_at" name="scheduled_at" 
                                           value="{{ old('scheduled_at', $campaign->scheduled_at ? $campaign->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('scheduled_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Leave empty to save as draft</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="content" class="form-label">Email Content <span class="text-danger">*</span> <small class="text-muted">(Required)</small></label>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="form-text">
                                    <strong>Available placeholders:</strong> {name}, {email}, {first_name}, {last_name}
                                </div>
                                <button type="button" class="material-btn material-btn-text" onclick="previewEmail()">
                                    <i class="material-icon">preview</i>
                                    <span>Preview</span>
                                </button>
                            </div>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="email-content-editor" rows="12" style="display: none;">{{ old('content', $campaign->content) }}</textarea>
                            <input type="hidden" id="content-hidden" name="content" value="{{ old('content', $campaign->content) }}">
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.mail-campaigns.show', $campaign) }}" class="material-btn material-btn-text">
                                <i class="material-icon">arrow_back</i>
                                <span>Cancel</span>
                            </a>
                            <button type="submit" class="material-btn material-btn-primary">
                                <i class="material-icon">save</i>
                                <span>Update Campaign</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const subjectInput = document.getElementById('subject');
    let editor;

    // Initialize Quill Editor
    if (typeof Quill !== 'undefined') {
        // Hide the original textarea
        const textarea = document.querySelector('#email-content-editor');
        textarea.style.display = 'none';
        
        // Create editor container
        const editorContainer = document.createElement('div');
        editorContainer.id = 'quill-editor';
        editorContainer.style.height = '300px';
        textarea.parentNode.insertBefore(editorContainer, textarea);
        
        // Initialize Quill
        const quill = new Quill('#quill-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'align': [] }],
                    ['link', 'blockquote'],
                    ['clean']
                ]
            },
            placeholder: 'Enter your email content here...'
        });
        
        // Set initial content if exists
        if (textarea.value) {
            quill.root.innerHTML = textarea.value;
            // Also update hidden input
            const hiddenInput = document.querySelector('#content-hidden');
            hiddenInput.value = textarea.value;
        }
        
        editor = quill;
        console.log('Quill Editor initialized successfully');
    } else {
        console.error('Quill not loaded. Using fallback textarea.');
        // Fallback to regular textarea
        document.querySelector('#email-content-editor').style.display = 'block';
    }

    // Email templates
    const emailTemplates = {
        news: {
            subject: 'International Journal of Intelligent Management and Data Systems - Latest News and Updates',
            content: `Dear <b>{name}</b>,<br><br>
We hope this email finds you well. We wanted to share some exciting news and updates from IJEMD.<br><br>
{content}<br><br>
Stay tuned for more updates!<br><br>    
Best regards,<br>
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        offer: {
            subject: 'International Journal of Intelligent Management and Data Systems - Special Offer for Our Community',
            content: `Dear <b>{name}</b>,<br><br>
We're excited to share a special offer with you as a valued member of our International Journal of Intelligent Management and Data Systems community.<br><br>
{content}<br><br>
This offer is available for a limited time only.<br><br>
Best regards,<br>
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        announcement: {
            subject: 'International Journal of Intelligent Management and Data Systems - Important Announcement',
            content: `Dear <b>{name}</b>,<br><br>
We have an important announcement to share with our International Journal of Intelligent Management and Data Systems community.<br><br>
{content}<br><br>
Thank you for your continued support.<br><br>
Best regards,<br>
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        custom: {
            subject: '',
            content: ''
        }
    };

    // Handle email type change
    typeSelect.addEventListener('change', function() {
        const template = emailTemplates[this.value];
        if (template && editor) {
            // Only update if fields are empty or user confirms
            if (!subjectInput.value || confirm('Change email template? This will update the subject and content.')) {
                subjectInput.value = template.subject;
                if (editor.root) {
                    // Quill editor
                    editor.root.innerHTML = template.content;
                } else {
                    // Fallback for other editors
                    editor.setData(template.content);
                }
            }
        }
    });

    // Handle form submission to ensure editor content is included
    document.querySelector('form').addEventListener('submit', function(e) {
        if (editor) {
            // Update the textarea with the editor content before submission
            let editorData;
            if (editor.root) {
                // Quill editor
                editorData = editor.root.innerHTML;
            } else {
                // Fallback for other editors
                editorData = editor.getData();
            }
            
            // Check if content is empty
            if (!editorData || editorData.trim() === '' || editorData === '<p><br></p>') {
                e.preventDefault();
                alert('Email content is required. Please enter some content in the editor before submitting.');
                return false;
            }
            
            document.querySelector('#content-hidden').value = editorData;
        } else {
            // Fallback validation for when editor is not available
            const hiddenInput = document.querySelector('#content-hidden');
            if (!hiddenInput.value || hiddenInput.value.trim() === '') {
                e.preventDefault();
                alert('Please enter email content before submitting.');
                return false;
            }
        }
    });

    // Preview email function
    window.previewEmail = function() {
        if (editor) {
            let content;
            if (editor.root) {
                // Quill editor
                content = editor.root.innerHTML;
            } else {
                // Fallback for other editors
                content = editor.getData();
            }
            const subject = document.getElementById('subject').value || 'Email Preview';
            
            // Create preview window
            const previewWindow = window.open('', '_blank', 'width=800,height=600,scrollbars=yes');
            previewWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Email Preview - ${subject}</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px; 
                            line-height: 1.6;
                            color: #333;
                        }
                        .preview-header {
                            background: #f8f9fa;
                            padding: 15px;
                            border-radius: 5px;
                            margin-bottom: 20px;
                        }
                        .preview-content {
                            border: 1px solid #ddd;
                            padding: 20px;
                            border-radius: 5px;
                            background: white;
                        }
                        .placeholder {
                            background: #fff3cd;
                            color: #856404;
                            padding: 2px 4px;
                            border-radius: 3px;
                            font-family: monospace;
                        }
                    </style>
                </head>
                <body>
                    <div class="preview-header">
                        <h3>📧 Email Preview</h3>
                        <p><strong>Subject:</strong> ${subject}</p>
                        <p><strong>Note:</strong> Placeholders like <span class="placeholder">{name}</span> will be replaced with actual recipient data when sent.</p>
                    </div>
                    <div class="preview-content">
                        ${content}
                    </div>
                </body>
                </html>
            `);
            previewWindow.document.close();
        }
    };
});
</script>
@endpush
@endsection 