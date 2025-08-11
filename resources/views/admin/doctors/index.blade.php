@extends('layouts.admin')

@section('title', 'Doctors Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Doctors Management</h1>
                <p class="page-header-subtitle">Manage doctor database and import from Excel</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.doctors.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Add Doctor</span>
                </a>
                <button type="button" class="material-btn material-btn-secondary material-btn-elevated" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="material-icon">upload_file</i>
                    <span>Import Excel</span>
                </button>
                {{-- <a href="{{ route('admin.doctors.export', request()->query()) }}" class="material-btn material-btn-secondary material-btn-elevated">
                    <i class="material-icon">download</i>
                    <span>Export Excel</span>
                </a> --}}
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.doctors.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search by name or email...">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>Unsubscribed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="material-btn material-btn-secondary">
                            <i class="material-icon">search</i>
                            <span>Search</span>
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.doctors.index') }}" class="material-btn material-btn-text">
                                <i class="material-icon">clear</i>
                                <span>Clear</span>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Doctors Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Doctors</h3>
                <p class="text-muted mb-0">{{ $doctors->total() }} doctors found</p>
            </div>
            <div class="data-table-actions">
                <button type="button" id="bulkUpdateBtn" class="material-btn material-btn-primary material-btn-elevated" disabled>
                    <i class="material-icon">edit</i>
                    <span>Bulk Update (<span id="selectedCount">0</span>)</span>
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Info 1</th>
                        <th>Info 2</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input doctor-checkbox" value="{{ $doctor->id }}" data-email="{{ $doctor->email }}" data-name="{{ $doctor->full_name }}">
                        </td>
                        <td>
                            <div>
                                <strong>{{ $doctor->full_name }}</strong>
                                @if($doctor->notes)
                                    <small class="text-muted d-block">{{ Str::limit($doctor->notes, 50) }}</small>
                                @endif
                            </div>
                        </td>
                        <td>{{ $doctor->email }}</td>
                        <td>{{ Str::limit($doctor->info1, 30) }}</td>
                        <td>{{ Str::limit($doctor->info2, 30) }}</td>
                        <td>
                            <span class="badge bg-{{ $doctor->status === 'active' ? 'success' : ($doctor->status === 'inactive' ? 'warning' : 'danger') }}">
                                {{ ucfirst($doctor->status) }}
                            </span>
                        </td>
                        <td>{{ $doctor->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.doctors.show', $doctor) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="material-icon">visibility</i>
                                </a>
                                <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="material-icon">edit</i>
                                </a>
                                <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this doctor?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="material-icon">delete</i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="material-icon" style="font-size: 48px;">people</i>
                                <p class="mt-2">No doctors found</p>
                                <a href="{{ route('admin.doctors.create') }}" class="material-btn material-btn-primary">
                                    <i class="material-icon">add</i>
                                    <span>Add First Doctor</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $doctors->links() }}
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.doctors.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">
                        <i class="material-icon">upload_file</i> Import Doctors from Excel
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="material-icon">info</i>
                        <strong>Excel Format Required:</strong><br>
                        Columns: first_name, last_name, email, info1, info2, notes<br>
                        First row should contain headers.
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="excel_file" class="form-label">Excel File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="excel_file" name="excel_file" accept=".xlsx,.xls" required>
                        <div class="form-text">Supported formats: .xlsx, .xls</div>
                    </div>
                    
                    @if($errors->has('excel_file'))
                        <div class="alert alert-danger">
                            {{ $errors->first('excel_file') }}
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="material-btn material-btn-text" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="material-btn material-btn-primary">
                        <i class="material-icon">upload</i>
                        <span>Import</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Update Modal -->
<div class="modal fade" id="bulkUpdateModal" tabindex="-1" aria-labelledby="bulkUpdateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bulkUpdateForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkUpdateModalLabel">
                        <i class="material-icon">edit</i> Bulk Update Doctors
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="material-icon">info</i>
                        <strong>Selected:</strong> <span id="bulkUpdateCount">0</span> doctors
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="bulkStatus" class="form-label">Update Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="bulkStatus" name="status" required>
                            <option value="">Select Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="unsubscribed">Unsubscribed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="material-btn material-btn-text" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="material-btn material-btn-primary">
                        <i class="material-icon">save</i>
                        <span>Update</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const doctorCheckboxes = document.querySelectorAll('.doctor-checkbox');
    const bulkUpdateBtn = document.getElementById('bulkUpdateBtn');
    const selectedCountSpan = document.getElementById('selectedCount');
    const bulkUpdateModal = new bootstrap.Modal(document.getElementById('bulkUpdateModal'));
    const bulkUpdateForm = document.getElementById('bulkUpdateForm');
    const bulkUpdateCountSpan = document.getElementById('bulkUpdateCount');

    // Handle select all checkbox
    selectAllCheckbox.addEventListener('change', function() {
        doctorCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Handle individual checkboxes
    doctorCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            updateSelectAllState();
        });
    });

    // Update selected count and button state
    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.doctor-checkbox:checked').length;
        selectedCountSpan.textContent = selectedCount;
        bulkUpdateBtn.disabled = selectedCount === 0;
    }

    // Update select all checkbox state
    function updateSelectAllState() {
        const checkedCount = document.querySelectorAll('.doctor-checkbox:checked').length;
        const totalCount = doctorCheckboxes.length;
        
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

    // Handle bulk update button click
    bulkUpdateBtn.addEventListener('click', function() {
        const selectedDoctors = getSelectedDoctors();
        bulkUpdateCountSpan.textContent = selectedDoctors.length;
        bulkUpdateModal.show();
    });

    // Get selected doctors data
    function getSelectedDoctors() {
        const selectedDoctors = [];
        document.querySelectorAll('.doctor-checkbox:checked').forEach(checkbox => {
            selectedDoctors.push({
                id: checkbox.value,
                email: checkbox.dataset.email,
                name: checkbox.dataset.name
            });
        });
        return selectedDoctors;
    }

    // Handle bulk update form submission
    bulkUpdateForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const selectedDoctors = getSelectedDoctors();
        const formData = new FormData(this);
        formData.append('doctor_ids', JSON.stringify(selectedDoctors.map(d => d.id)));

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="material-icon">hourglass_empty</i><span>Updating...</span>';
        submitBtn.disabled = true;

        fetch('{{ route("admin.doctors.bulk-update") }}', {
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
                alert('Doctors updated successfully!');
                bulkUpdateModal.hide();
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to update doctors'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: Failed to update doctors');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});
</script>
@endpush 