@extends('layouts.admin')

@section('title', 'Users Management')

@section('header', 'Users')

@section('header-extras')
    <a href="{{ route('admin.users.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">person_add</i>
        <span>Add User</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Users Management</h1>
                <p class="text-muted mb-0">Manage user accounts and roles</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.users.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">person_add</i>
                    <span>Add User</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="material-card material-elevation-1 mb-4">
        <div class="material-card-content">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="search" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-control">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="editor" {{ request('role') == 'editor' ? 'selected' : '' }}>Editor</option>
                        <option value="reviewer" {{ request('role') == 'reviewer' ? 'selected' : '' }}>Reviewer</option>
                        <option value="author" {{ request('role') == 'author' ? 'selected' : '' }}>Author</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="email_verified" class="form-control">
                        <option value="">All Email Status</option>
                        <option value="verified" {{ request('email_verified') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="unverified" {{ request('email_verified') == 'unverified' ? 'selected' : '' }}>Unverified</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="material-btn material-btn-secondary">
                        <i class="material-icon">search</i>
                        <span>Search</span>
                    </button>
                    @if(request('search') || request('role') || request('email_verified'))
                        <a href="{{ route('admin.users.index') }}" class="material-btn material-btn-text">
                            <i class="material-icon">clear</i>
                            <span>Clear</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Users Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Users</h3>
                <p class="text-muted mb-0">{{ $users->total() }} users found</p>
            </div>
            <div class="data-table-actions">
                <button type="button" id="sendBulkEmailBtn" class="material-btn material-btn-primary material-btn-elevated" disabled>
                    <i class="material-icon">email</i>
                    <span>Send Email (<span id="selectedCount">0</span>)</span>
                </button>
                <a href="{{ route('admin.users.export', request()->query()) }}" class="material-btn material-btn-secondary material-btn-elevated">
                    <i class="material-icon">download</i>
                    <span>Export as Excel</span>
                </a>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <input type="checkbox" class="user-checkbox form-check-input" value="{{ $user->id }}" data-email="{{ $user->email }}" data-name="{{ $user->name }}">
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1976d2&color=fff" 
                                         alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">
                                    <div>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        @if($user->username)
                                            <div class="text-muted small">{{ $user->username }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div>{{ $user->email }}</div>
                                    @if($user->email_verified_at)
                                        <div class="text-success small">
                                            <i class="material-icon" style="font-size: 0.875rem;">verified</i> Verified
                                        </div>
                                    @else
                                        <div class="text-warning small">
                                            <i class="material-icon" style="font-size: 0.875rem;">warning</i> Unverified
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $roleColors = [
                                        'admin' => 'error',
                                        'editor' => 'primary',
                                        'reviewer' => 'warning',
                                        'author' => 'success'
                                    ];
                                @endphp
                                <span class="material-chip material-chip-{{ $roleColors[$user->role] ?? 'secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $user->created_at->diffForHumans() }}</div>
                                </div>
                            </td>
                            <td>
                                @if($user->last_login_at)
                                    <div>
                                        <div class="fw-semibold">{{ $user->last_login_at->format('M d, Y') }}</div>
                                        <div class="text-muted small">{{ $user->last_login_at->diffForHumans() }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">Never</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}" class="material-btn material-btn-icon" title="View Details">
                                        <i class="material-icon">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="material-btn material-btn-icon" title="Edit">
                                        <i class="material-icon">edit</i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="material-btn material-btn-icon" title="Delete" style="color: var(--md-error);">
                                                <i class="material-icon">delete</i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="material-btn material-btn-icon" title="Cannot delete yourself" style="color: var(--md-text-disabled); cursor: not-allowed;">
                                            <i class="material-icon">block</i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="material-empty-state">
                                    <div class="material-empty-state-icon">
                                        <i class="material-icon">people</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Users Found</h3>
                                    <p class="material-empty-state-subtitle">Start by adding your first user</p>
                                    <a href="{{ route('admin.users.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                        <i class="material-icon">person_add</i>
                                        <span>Add User</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Users pagination">
                {{ $users->links() }}
            </nav>
        </div>
    @endif
</div>

<!-- Bulk Email Modal -->
<div class="modal fade" id="bulkEmailModal" tabindex="-1" aria-labelledby="bulkEmailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="bulkEmailForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkEmailModalLabel">
                        <i class="material-icon">email</i> Send Bulk Email
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <i class="material-icon">info</i>
                            <strong>Selected Recipients:</strong> <span id="recipientCount">0</span> users
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="emailType" class="form-label">Email Type <span class="text-danger">*</span></label>
                        <select id="emailType" name="email_type" class="form-control" required>
                            <option value="">Select email type</option>
                            <option value="news">News & Updates</option>
                            <option value="offer">Special Offer</option>
                            <option value="announcement">Announcement</option>
                            <option value="custom">Custom Message</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="emailSubject" class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" id="emailSubject" name="subject" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="emailContent" class="form-label">Message Content <span class="text-danger">*</span></label>
                        
                        <!-- Rich Text Editor Toolbar -->
                        <div class="editor-toolbar mb-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('bold')" title="Bold">
                                <i class="material-icon" style="font-size: 14px;">format_bold</i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('italic')" title="Italic">
                                <i class="material-icon" style="font-size: 14px;">format_italic</i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('underline')" title="Underline">
                                <i class="material-icon" style="font-size: 14px;">format_underline</i>
                            </button>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" title="Text Color">
                                    <i class="material-icon" style="font-size: 14px;">format_color_text</i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="execCommand('foreColor', '#000000')">Black</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="execCommand('foreColor', '#1976d2')">Blue</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="execCommand('foreColor', '#388e3c')">Green</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="execCommand('foreColor', '#f57c00')">Orange</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="execCommand('foreColor', '#d32f2f')">Red</a></li>
                                </ul>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('insertUnorderedList')" title="Bullet List">
                                <i class="material-icon" style="font-size: 14px;">format_list_bulleted</i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('insertOrderedList')" title="Numbered List">
                                <i class="material-icon" style="font-size: 14px;">format_list_numbered</i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('createLink')" title="Insert Link">
                                <i class="material-icon" style="font-size: 14px;">link</i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="execCommand('removeFormat')" title="Clear Formatting">
                                <i class="material-icon" style="font-size: 14px;">format_clear</i>
                            </button>
                        </div>
                        
                        <!-- Rich Text Editor Content Area -->
                        <div id="emailContentEditor" class="form-control" contenteditable="true" style="min-height: 200px; max-height: 400px; overflow-y: auto; border: 1px solid #ced4da; border-radius: 0.375rem; padding: 0.5rem; background: white;" required></div>
                        
                        <!-- Hidden textarea for form submission -->
                        <textarea id="emailContent" name="content" class="d-none" required></textarea>
                        
                        <div class="form-text">
                            Available placeholders: {name}, {email}, {role}
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <div class="form-check">
                            <input type="checkbox" id="sendTestEmail" name="send_test" class="form-check-input">
                            <label class="form-check-label" for="sendTestEmail">
                                Send test email to yourself first
                            </label>
                        </div>
                    </div>

                    <div id="emailPreview" class="d-none">
                        <h6>Email Preview:</h6>
                        <div class="border rounded p-3 bg-light">
                            <div><strong>To:</strong> <span id="previewRecipients"></span></div>
                            <div><strong>Subject:</strong> <span id="previewSubject"></span></div>
                            <div><strong>Content:</strong></div>
                            <div id="previewContent" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="material-btn material-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="previewEmailBtn" class="material-btn material-btn-outlined">Preview</button>
                    <button type="submit" class="material-btn material-btn-primary">
                        <i class="material-icon">send</i>
                        <span>Send Email</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const sendBulkEmailBtn = document.getElementById('sendBulkEmailBtn');
    const selectedCountSpan = document.getElementById('selectedCount');
    const bulkEmailModal = new bootstrap.Modal(document.getElementById('bulkEmailModal'));
    const bulkEmailForm = document.getElementById('bulkEmailForm');
    const emailTypeSelect = document.getElementById('emailType');
    const emailSubjectInput = document.getElementById('emailSubject');
    const emailContentTextarea = document.getElementById('emailContent');
    const emailContentEditor = document.getElementById('emailContentEditor');

    // Email templates
    const emailTemplates = {
        news: {
            subject: 'International Journal of Intelligent Management and Data Systems - Latest News and Updates',
            content: `Dear {name},

We hope this email finds you well. We wanted to share some exciting news and updates from IJIMDS.

{content}

Stay tuned for more updates!

Best regards,
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        offer: {
            subject: 'International Journal of Intelligent Management and Data Systems - Special Offer for Our Community',
            content: `Dear {name},

We're excited to share a special offer with you as a valued member of our International Journal of Intelligent Management and Data Systems community.

{content}

This offer is available for a limited time only.

Best regards,
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        announcement: {
            subject: 'International Journal of Intelligent Management and Data Systems - Important Announcement',
            content: `Dear {name},

We have an important announcement to share with our International Journal of Intelligent Management and Data Systems community.

{content}

Thank you for your continued support.

Best regards,
The International Journal of Intelligent Management and Data Systems Editorial Team`
        },
        custom: {
            subject: '',
            content: ''
        }
    };

    // Handle select all checkbox
    selectAllCheckbox.addEventListener('change', function() {
        userCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Handle individual checkboxes
    userCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            updateSelectAllState();
        });
    });

    // Update selected count and button state
    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.user-checkbox:checked').length;
        selectedCountSpan.textContent = selectedCount;
        sendBulkEmailBtn.disabled = selectedCount === 0;
    }

    // Update select all checkbox state
    function updateSelectAllState() {
        const checkedCount = document.querySelectorAll('.user-checkbox:checked').length;
        const totalCount = userCheckboxes.length;
        
        if (checkedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedCount === totalCount) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }

    // Handle send bulk email button click
    sendBulkEmailBtn.addEventListener('click', function() {
        const selectedUsers = getSelectedUsers();
        document.getElementById('recipientCount').textContent = selectedUsers.length;
        bulkEmailModal.show();
    });

    // Get selected users data
    function getSelectedUsers() {
        const selectedUsers = [];
        document.querySelectorAll('.user-checkbox:checked').forEach(checkbox => {
            selectedUsers.push({
                id: checkbox.value,
                email: checkbox.dataset.email,
                name: checkbox.dataset.name
            });
        });
        return selectedUsers;
    }

    // Handle email type change
    emailTypeSelect.addEventListener('change', function() {
        const template = emailTemplates[this.value];
        if (template) {
            emailSubjectInput.value = template.subject;
            emailContentEditor.innerHTML = template.content.replace(/\n/g, '<br>');
            emailContentTextarea.value = template.content;
        }
    });

    // Handle form submission
    bulkEmailForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get content from rich text editor and update hidden textarea
        const editorContent = emailContentEditor.innerHTML;
        emailContentTextarea.value = editorContent;
        
        const selectedUsers = getSelectedUsers();
        const formData = new FormData(this);
        formData.append('user_ids', JSON.stringify(selectedUsers.map(u => u.id)));

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Sending...</span>';
        submitBtn.disabled = true;

        // Debug: Log the form data being sent
        console.log('Sending bulk email with data:', {
            user_ids: selectedUsers.map(u => u.id),
            email_type: formData.get('email_type'),
            subject: formData.get('subject'),
            content: formData.get('content'),
            send_test: formData.get('send_test')
        });

        fetch('{{ route("admin.users.bulk-email") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                alert('Emails sent successfully! Sent: ' + data.sent_count + ', Failed: ' + (data.failed_count || 0));
                bulkEmailModal.hide();
                // Reset form
                this.reset();
                // Reset rich text editor
                emailContentEditor.innerHTML = '';
                // Uncheck all checkboxes
                selectAllCheckbox.checked = false;
                userCheckboxes.forEach(checkbox => checkbox.checked = false);
                updateSelectedCount();
            } else {
                alert('Error: ' + (data.message || 'Failed to send emails'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: Failed to send emails');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Handle preview button
    document.getElementById('previewEmailBtn').addEventListener('click', function() {
        const selectedUsers = getSelectedUsers();
        const subject = emailSubjectInput.value;
        const content = emailContentEditor.innerHTML;

        if (!subject || !content) {
            alert('Please fill in both subject and content');
            return;
        }

        // Show preview
        document.getElementById('previewRecipients').textContent = selectedUsers.map(u => u.email).join(', ');
        document.getElementById('previewSubject').textContent = subject;
        document.getElementById('previewContent').innerHTML = content;
        document.getElementById('emailPreview').classList.remove('d-none');
    });

    // Rich Text Editor Functions
    function execCommand(command, value = null) {
        document.execCommand(command, false, value);
        emailContentEditor.focus();
    }

    // Handle link creation
    document.addEventListener('click', function(e) {
        if (e.target.matches('[onclick*="createLink"]')) {
            e.preventDefault();
            const url = prompt('Enter URL:');
            if (url) {
                execCommand('createLink', url);
            }
        }
    });

    // Sync editor content with hidden textarea on input
    emailContentEditor.addEventListener('input', function() {
        emailContentTextarea.value = this.innerHTML;
    });

    // Handle paste to clean up formatting
    emailContentEditor.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.originalEvent || e).clipboardData.getData('text/plain');
        document.execCommand('insertText', false, text);
    });
});
</script>

<style>
/* Rich Text Editor Styles */
.editor-toolbar {
    border: 1px solid #ced4da;
    border-radius: 0.375rem 0.375rem 0 0;
    padding: 0.5rem;
    background: #f8f9fa;
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.editor-toolbar .btn {
    border-radius: 0.25rem;
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.editor-toolbar .btn:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
}

#emailContentEditor {
    border-top-left-radius: 0 !important;
    border-top-right-radius: 0 !important;
    border-top: none !important;
    font-family: inherit;
    line-height: 1.5;
}

#emailContentEditor:focus {
    outline: none;
    border-color: var(--md-primary);
    box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
}

#emailContentEditor[contenteditable="true"]:empty:before {
    content: "Enter your message content here...";
    color: #6c757d;
    font-style: italic;
}

/* Custom pagination styles for material design */
.pagination {
    gap: 0.25rem;
}

.page-link {
    border: none;
    border-radius: var(--md-radius-md);
    color: var(--md-text-primary);
    padding: var(--md-spacing-sm) var(--md-spacing-md);
    transition: all var(--md-transition-fast);
}

.page-link:hover {
    background: var(--md-surface-container-high);
    color: var(--md-text-primary);
}

.page-item.active .page-link {
    background: var(--md-primary);
    color: var(--md-text-on-primary);
}

.page-item.disabled .page-link {
    color: var(--md-text-disabled);
    background: transparent;
}
</style>
@endsection 