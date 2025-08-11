@extends('layouts.admin')

@section('title', 'Campaign Details')

@push('scripts')
<script>
// Backup inline script to ensure functions are available
if (typeof window.prepareRecipientsAction === 'undefined') {
    window.prepareRecipientsAction = function() {
        console.log('Backup prepareRecipientsAction called');
        alert('Function not loaded properly. Please refresh the page.');
    };
}
if (typeof window.sendCampaignAction === 'undefined') {
    window.sendCampaignAction = function() {
        console.log('Backup sendCampaignAction called');
        alert('Function not loaded properly. Please refresh the page.');
    };
}
if (typeof window.sendNowAction === 'undefined') {
    window.sendNowAction = function() {
        console.log('Backup sendNowAction called');
        alert('Function not loaded properly. Please refresh the page.');
    };
}
if (typeof window.sendScheduledAction === 'undefined') {
    window.sendScheduledAction = function() {
        console.log('Backup sendScheduledAction called');
        alert('Function not loaded properly. Please refresh the page.');
    };
}
</script>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">{{ $campaign->name }}</h1>
                <p class="page-header-subtitle">Campaign Details & Statistics</p>

            </div>
            <div class="page-header-actions">
                @if($campaign->status === 'draft')
                    <button type="button" id="prepareRecipientsBtnDraft" class="material-btn material-btn-secondary material-btn-elevated" onclick="prepareRecipientsAction()">
                        <i class="material-icon">people</i>
                        <span>Prepare Recipients</span>
                    </button>
                    <a href="{{ route('admin.mail-campaigns.edit', $campaign) }}" class="material-btn material-btn-primary material-btn-elevated">
                        <i class="material-icon">edit</i>
                        <span>Edit Campaign</span>
                    </a>
                @endif
                @if($campaign->status === 'scheduled')
                    <button type="button" id="prepareRecipientsBtnScheduled" class="material-btn material-btn-secondary material-btn-elevated" onclick="prepareRecipientsAction()">
                        <i class="material-icon">people</i>
                        <span>Prepare Recipients</span>
                    </button>
                    <button type="button" id="sendScheduledBtn" class="material-btn material-btn-success material-btn-elevated" onclick="sendScheduledAction()">
                        <i class="material-icon">schedule_send</i>
                        <span>Send Now</span>
                    </button>
                    <a href="{{ route('admin.mail-campaigns.edit', $campaign) }}" class="material-btn material-btn-primary material-btn-elevated">
                        <i class="material-icon">edit</i>
                        <span>Edit Campaign</span>
                    </a>
                @endif
                @if($campaign->status === 'draft' && $campaign->total_recipients > 0)
                    <button type="button" id="sendCampaignBtn" class="material-btn material-btn-success material-btn-elevated" onclick="sendCampaignAction()">
                        <i class="material-icon">send</i>
                        <span>Send Campaign</span>
                    </button>
                @endif
                @if($campaign->status === 'draft')
                    <button type="button" id="sendNowBtn" class="material-btn material-btn-warning material-btn-elevated" onclick="sendNowAction()">
                        <i class="material-icon">schedule_send</i>
                        <span>Send Now</span>
                    </button>
                @endif
                @if(in_array($campaign->status, ['draft', 'scheduled']))
                    <button type="button" id="sendTestBtn" class="material-btn material-btn-warning material-btn-elevated" data-bs-toggle="modal" data-bs-target="#testEmailModal">
                        <i class="material-icon">bug_report</i>
                        <span>Send Test</span>
                    </button>
                @endif
                <a href="{{ route('admin.mail-campaigns.index') }}" class="material-btn material-btn-text">
                    <i class="material-icon">arrow_back</i>
                    <span>Back to Campaigns</span>
                </a>
                <button type="button" class="material-btn material-btn-text" onclick="debugButtons()" title="Debug">
                    <i class="material-icon">bug_report</i>
                    <span>Debug</span>
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Campaign Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="material-icon">info</i> Campaign Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $campaign->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Subject:</strong></td>
                                    <td>{{ $campaign->subject }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $campaign->type === 'news' ? 'primary' : ($campaign->type === 'offer' ? 'success' : ($campaign->type === 'announcement' ? 'warning' : 'secondary')) }}">
                                            {{ ucfirst($campaign->type) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $campaign->status === 'sent' ? 'success' : ($campaign->status === 'sending' ? 'warning' : ($campaign->status === 'draft' ? 'secondary' : 'info')) }}">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Recipients:</strong></td>
                                    <td>{{ ucfirst($campaign->recipient_type) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $campaign->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created By:</strong></td>
                                    <td>{{ $campaign->creator->name }}</td>
                                </tr>
                                @if($campaign->scheduled_at)
                                <tr>
                                    <td><strong>Scheduled:</strong></td>
                                    <td>{{ $campaign->scheduled_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endif
                                @if($campaign->sent_at)
                                <tr>
                                    <td><strong>Sent:</strong></td>
                                    <td>{{ $campaign->sent_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6>Email Content:</h6>
                        <div class="border rounded p-3 bg-light">
                            <pre style="white-space: pre-wrap; font-family: inherit;">{!! $campaign->content !!}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="material-icon">analytics</i> Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="stat-item text-center mb-3">
                        <div class="stat-number">{{ $stats['total'] }}</div>
                        <div class="stat-label">Total Recipients</div>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number">{{ $stats['sent'] }}</div>
                                <div class="stat-label">Sent</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number">{{ $stats['delivered'] }}</div>
                                <div class="stat-label">Delivered</div>
                            </div>
                        </div>
                    </div>

                    @if($stats['delivered'] > 0)
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Delivery Rate</small>
                            <small>{{ round(($stats['delivered'] / $stats['sent']) * 100, 1) }}%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: {{ ($stats['delivered'] / $stats['sent']) * 100 }}%"></div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Open Rate</small>
                            <small>{{ round(($stats['opened'] / $stats['delivered']) * 100, 1) }}%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" style="width: {{ ($stats['delivered'] > 0 ? ($stats['opened'] / $stats['delivered']) * 100 : 0) }}%"></div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small>Click Rate</small>
                            <small>{{ round(($stats['clicked'] / $stats['delivered']) * 100, 1) }}%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: {{ ($stats['delivered'] > 0 ? ($stats['clicked'] / $stats['delivered']) * 100 : 0) }}%"></div>
                        </div>
                    </div>
                    @endif

                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number text-danger">{{ $stats['bounced'] }}</div>
                                <div class="stat-label">Bounced</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <div class="stat-number text-warning">{{ $stats['failed'] }}</div>
                                <div class="stat-label">Failed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($campaign->status === 'draft' && $campaign->total_recipients === 0)
            <div class="card">
                <div class="card-body text-center">
                    <i class="material-icon text-muted" style="font-size: 48px;">people</i>
                    <h6 class="mt-2">No Recipients Prepared</h6>
                    <p class="text-muted">Prepare recipients before sending the campaign.</p>
                    <button type="button" id="prepareRecipientsBtn2" class="material-btn material-btn-primary" onclick="prepareRecipientsAction()">
                        <i class="material-icon">people</i>
                        <span>Prepare Recipients</span>
                    </button>
                </div>
            </div>
            @endif
            @if($campaign->status === 'scheduled' && $campaign->total_recipients === 0)
            <div class="card">
                <div class="card-body text-center">
                    <i class="material-icon text-muted" style="font-size: 48px;">schedule</i>
                    <h6 class="mt-2">Scheduled Campaign</h6>
                    <p class="text-muted">This campaign is scheduled to be sent at {{ $campaign->scheduled_at->format('M d, Y H:i') }}.</p>
                    <div class="alert alert-info mt-3">
                        <i class="material-icon">info</i>
                        <strong>Note:</strong> When you prepare recipients, this campaign will change from "Scheduled" to "Draft" status, allowing you to send it immediately or reschedule it.
                    </div>
                    <button type="button" id="prepareRecipientsBtn3" class="material-btn material-btn-primary" onclick="prepareRecipientsAction()">
                        <i class="material-icon">people</i>
                        <span>Prepare Recipients</span>
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($campaign->status === 'sent')
    <!-- Recipients List -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="material-icon">list</i> Recipients
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Sent At</th>
                            <th>Opened At</th>
                            <th>Clicked At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaign->recipients()->paginate(20) as $recipient)
                        <tr>
                            <td>{{ $recipient->name }}</td>
                            <td>{{ $recipient->email }}</td>
                            <td>
                                <span class="badge bg-{{ $recipient->status === 'opened' ? 'success' : ($recipient->status === 'sent' ? 'primary' : ($recipient->status === 'failed' ? 'danger' : 'secondary')) }}">
                                    {{ ucfirst($recipient->status) }}
                                </span>
                            </td>
                            <td>{{ $recipient->sent_at ? $recipient->sent_at->format('M d, Y H:i') : '-' }}</td>
                            <td>{{ $recipient->opened_at ? $recipient->opened_at->format('M d, Y H:i') : '-' }}</td>
                            <td>{{ $recipient->clicked_at ? $recipient->clicked_at->format('M d, Y H:i') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">No recipients found</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $campaign->recipients()->paginate(20)->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Test Email Modal -->
<div class="modal fade" id="testEmailModal" tabindex="-1" aria-labelledby="testEmailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="testEmailForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="testEmailModalLabel">
                        <i class="material-icon">bug_report</i> Send Test Email
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="test_email" class="form-label">Test Email Address</label>
                        <input type="email" class="form-control" id="test_email" name="test_email" value="{{ auth()->user()->email }}" required>
                        <div class="form-text">Enter the email address to send the test to</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="material-btn material-btn-text" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="material-btn material-btn-primary">
                        <i class="material-icon">send</i>
                        <span>Send Test</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Global functions for button actions - these will be available globally
window.prepareRecipientsAction = function() {
    console.log('Prepare recipients action called');
    
    // Check if this is a scheduled campaign
    const campaignStatus = '{{ $campaign->status }}';
    if (campaignStatus === 'scheduled') {
        const confirmMessage = 'This will prepare recipients and change the campaign status from "Scheduled" to "Draft".\n\nThis means the campaign will no longer be automatically sent at the scheduled time.\n\nDo you want to continue?';
        if (!confirm(confirmMessage)) {
            return;
        }
    }
    
    // Find the button that was clicked (either draft or scheduled)
    const btn = document.getElementById('prepareRecipientsBtnDraft') || 
                document.getElementById('prepareRecipientsBtnScheduled') || 
                document.getElementById('prepareRecipientsBtn');
    
    if (!btn) {
        console.error('Prepare recipients button not found');
        alert('Button not found. Please refresh the page.');
        return;
    }
    
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Preparing...</span>';
    btn.disabled = true;

    fetch('{{ route("admin.mail-campaigns.prepare-recipients", $campaign) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
            .then(data => {
            if (data.success) {
                let message = data.message;
                if (data.status_changed) {
                    message += '\n\nCampaign status has been changed from "Scheduled" to "Draft".';
                }
                alert(message);
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to prepare recipients'));
            }
        })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to prepare recipients');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
};

window.sendCampaignAction = function() {
    console.log('Send campaign action called');
    if (!confirm('Are you sure you want to send this campaign? This action cannot be undone.')) {
        return;
    }

    const btn = document.getElementById('sendCampaignBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Sending...</span>';
    btn.disabled = true;

    fetch('{{ route("admin.mail-campaigns.send", $campaign) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to send campaign'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to send campaign');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
};

window.sendNowAction = function() {
    console.log('Send now action called');
    if (!confirm('This will prepare recipients and send the campaign immediately. Continue?')) {
        return;
    }

    const btn = document.getElementById('sendNowBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Preparing & Sending...</span>';
    btn.disabled = true;

    // First prepare recipients
    fetch('{{ route("admin.mail-campaigns.prepare-recipients", $campaign) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Then send the campaign
            return fetch('{{ route("admin.mail-campaigns.send", $campaign) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            });
        } else {
            throw new Error(data.message || 'Failed to prepare recipients');
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Campaign sent successfully! ' + data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to send campaign'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
};

window.sendScheduledAction = function() {
    console.log('Send scheduled action called');
    if (!confirm('This will send the scheduled campaign immediately. Continue?')) {
        return;
    }

    const btn = document.getElementById('sendScheduledBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Sending...</span>';
    btn.disabled = true;

    fetch('{{ route("admin.mail-campaigns.send-scheduled", $campaign) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Scheduled campaign sent successfully! ' + data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to send scheduled campaign'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to send scheduled campaign');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
};

window.debugButtons = function() {
    console.log('=== DEBUG BUTTONS ===');
    console.log('Campaign Status:', '{{ $campaign->status }}');
    console.log('Total Recipients:', {{ $campaign->total_recipients }});
    console.log('Scheduled At:', '{{ $campaign->scheduled_at ? $campaign->scheduled_at->format("Y-m-d H:i:s") : "None" }}');
    
    const buttons = {
        'prepareRecipientsBtn': document.getElementById('prepareRecipientsBtn'),
        'prepareRecipientsBtnDraft': document.getElementById('prepareRecipientsBtnDraft'),
        'prepareRecipientsBtnScheduled': document.getElementById('prepareRecipientsBtnScheduled'),
        'prepareRecipientsBtn2': document.getElementById('prepareRecipientsBtn2'),
        'prepareRecipientsBtn3': document.getElementById('prepareRecipientsBtn3'),
        'sendCampaignBtn': document.getElementById('sendCampaignBtn'),
        'sendNowBtn': document.getElementById('sendNowBtn'),
        'sendScheduledBtn': document.getElementById('sendScheduledBtn'),
        'sendTestBtn': document.getElementById('sendTestBtn')
    };
    
    console.log('Button Status:');
    Object.keys(buttons).forEach(key => {
        console.log(`  ${key}: ${buttons[key] ? 'FOUND' : 'NOT FOUND'}`);
        if (buttons[key]) {
            console.log(`    - Text: ${buttons[key].textContent.trim()}`);
            console.log(`    - Visible: ${buttons[key].offsetParent !== null}`);
            console.log(`    - Disabled: ${buttons[key].disabled}`);
        }
    });
    
    alert('Debug info logged to console. Press F12 to view.');
};

document.addEventListener('DOMContentLoaded', function() {
    console.log('Mail campaign page loaded');
    
    const prepareRecipientsBtn = document.getElementById('prepareRecipientsBtn');
    const prepareRecipientsBtnDraft = document.getElementById('prepareRecipientsBtnDraft');
    const prepareRecipientsBtnScheduled = document.getElementById('prepareRecipientsBtnScheduled');
    const prepareRecipientsBtn2 = document.getElementById('prepareRecipientsBtn2');
    const prepareRecipientsBtn3 = document.getElementById('prepareRecipientsBtn3');
    const sendCampaignBtn = document.getElementById('sendCampaignBtn');
    const sendNowBtn = document.getElementById('sendNowBtn');
    const sendScheduledBtn = document.getElementById('sendScheduledBtn');
    const testEmailForm = document.getElementById('testEmailForm');

    console.log('Buttons found:', {
        prepareRecipientsBtn: !!prepareRecipientsBtn,
        prepareRecipientsBtnDraft: !!prepareRecipientsBtnDraft,
        prepareRecipientsBtnScheduled: !!prepareRecipientsBtnScheduled,
        prepareRecipientsBtn2: !!prepareRecipientsBtn2,
        prepareRecipientsBtn3: !!prepareRecipientsBtn3,
        sendCampaignBtn: !!sendCampaignBtn,
        sendNowBtn: !!sendNowBtn,
        sendScheduledBtn: !!sendScheduledBtn,
        testEmailForm: !!testEmailForm
    });

    // Add event listener for the second prepare recipients button
    if (prepareRecipientsBtn2) {
        prepareRecipientsBtn2.addEventListener('click', window.prepareRecipientsAction);
    }
    // Add event listener for the third prepare recipients button
    if (prepareRecipientsBtn3) {
        prepareRecipientsBtn3.addEventListener('click', window.prepareRecipientsAction);
    }

    // Send campaign
    function sendCampaign() {
        if (!confirm('Are you sure you want to send this campaign? This action cannot be undone.')) {
            return;
        }

        const originalText = this.innerHTML;
        this.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Sending...</span>';
        this.disabled = true;

        fetch('{{ route("admin.mail-campaigns.send", $campaign) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to send campaign'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: Failed to send campaign');
        })
        .finally(() => {
            this.innerHTML = originalText;
            this.disabled = false;
        });
    }

    if (sendCampaignBtn) {
        sendCampaignBtn.addEventListener('click', sendCampaign);
    }

    // Send now (prepare recipients first, then send)
    if (sendNowBtn) {
        sendNowBtn.addEventListener('click', function() {
            if (!confirm('This will prepare recipients and send the campaign immediately. Continue?')) {
                return;
            }

            const originalText = this.innerHTML;
            this.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Preparing & Sending...</span>';
            this.disabled = true;

            // First prepare recipients
            fetch('{{ route("admin.mail-campaigns.prepare-recipients", $campaign) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Then send the campaign
                    return fetch('{{ route("admin.mail-campaigns.send", $campaign) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        }
                    });
                } else {
                    throw new Error(data.message || 'Failed to prepare recipients');
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Campaign sent successfully! ' + data.message);
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to send campaign'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            })
            .finally(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    }

    // Send test email
    if (testEmailForm) {
        testEmailForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Sending...</span>';
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch('{{ route("admin.mail-campaigns.send-test", $campaign) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('testEmailModal')).hide();
                } else {
                    alert('Error: ' + (data.message || 'Failed to send test email'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: Failed to send test email');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});
</script>

<style>
.stat-item {
    padding: 8px;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1976d2;
}

.stat-label {
    font-size: 0.75rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>
@endpush 