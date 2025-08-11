@extends('layouts.admin')

@section('title', 'Doctor Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="material-icon">person</i> Doctor Details: {{ $doctor->full_name }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>First Name:</strong></td>
                                    <td>{{ $doctor->first_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last Name:</strong></td>
                                    <td>{{ $doctor->last_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $doctor->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $doctor->status === 'active' ? 'success' : ($doctor->status === 'inactive' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($doctor->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Info 1:</strong></td>
                                    <td>{{ $doctor->info1 ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Info 2:</strong></td>
                                    <td>{{ $doctor->info2 ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $doctor->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated:</strong></td>
                                    <td>{{ $doctor->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($doctor->notes)
                    <div class="mt-4">
                        <h6>Notes:</h6>
                        <div class="border rounded p-3 bg-light">
                            {{ $doctor->notes }}
                        </div>
                    </div>
                    @endif

                    <div class="mt-4">
                        <h6>Mail Campaign History:</h6>
                        @if($doctor->mailRecipients->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Campaign</th>
                                        <th>Status</th>
                                        <th>Sent At</th>
                                        <th>Opened At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($doctor->mailRecipients as $recipient)
                                    <tr>
                                        <td>{{ $recipient->campaign->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $recipient->status === 'opened' ? 'success' : ($recipient->status === 'sent' ? 'primary' : ($recipient->status === 'failed' ? 'danger' : 'secondary')) }}">
                                                {{ ucfirst($recipient->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $recipient->sent_at ? $recipient->sent_at->format('M d, Y H:i') : '-' }}</td>
                                        <td>{{ $recipient->opened_at ? $recipient->opened_at->format('M d, Y H:i') : '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-muted">
                            <i class="material-icon">email</i>
                            No mail campaigns sent to this doctor yet.
                        </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.doctors.index') }}" class="material-btn material-btn-text">
                            <i class="material-icon">arrow_back</i>
                            <span>Back to Doctors</span>
                        </a>
                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="material-btn material-btn-primary">
                            <i class="material-icon">edit</i>
                            <span>Edit Doctor</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 