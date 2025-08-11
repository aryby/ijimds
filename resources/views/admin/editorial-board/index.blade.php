@extends('layouts.admin')

@section('title', 'Editorial Board Management')

@section('header', 'Editorial Board')

@section('header-extras')
    <a href="{{ route('admin.editorial-board.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">person_add</i>
        <span>Add Member</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Editorial Board Management</h1>
                <p class="text-muted mb-0">Manage editorial board members and their roles</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.editorial-board.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">person_add</i>
                    <span>Add Member</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div class="data-table-title">
                <i class="material-icon">groups</i>
                <span>Editorial Board Members</span>
                <span class="data-table-count">({{ $members->total() }} total)</span>
            </div>
            <div class="data-table-actions">
                <!-- Search Input -->
                <div class="data-table-search">
                    <div class="search-input-wrapper">
                        <i class="material-icon search-icon">search</i>
                        <input type="text" id="memberSearch" class="search-input" placeholder="Search members...">
                        <button type="button" class="search-clear" id="searchClear" style="display: none;">
                            <i class="material-icon">close</i>
                        </button>
                    </div>
                </div>
                
                <!-- Filter Dropdown -->
                <div class="dropdown">
                    <button class="material-btn material-btn-outlined dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="material-icon">filter_list</i>
                        <span>Filter by Role</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-filter="all">All Roles</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="editor_in_chief">Editor-in-Chief</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="associate_editor">Associate Editor</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="board_member">Board Member</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="data-table-content">
            @if($members->count() > 0)
                <div class="table-responsive">
                    <table class="table material-table">
                        <thead>
                            <tr>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Member</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Role</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Affiliation</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Country</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Specialization</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Contact</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Status</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Actions</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($members as $member)
                                @php
                                    $roleColors = [
                                        'editor_in_chief' => 'error',
                                        'associate_editor' => 'primary',
                                        'board_member' => 'secondary'
                                    ];
                                    $roleLabels = [
                                        'editor_in_chief' => 'Editor-in-Chief',
                                        'associate_editor' => 'Associate Editor',
                                        'board_member' => 'Board Member'
                                    ];
                                @endphp
                                <tr class="table-row" data-member-name="{{ strtolower($member->name) }}" data-member-role="{{ $member->role }}" data-member-country="{{ strtolower($member->country) }}" data-member-status="{{ $member->is_active ? 'active' : 'inactive' }}">
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="member-info">
                                                <div class="member-avatar">
                                                    @if($member->profile_image)
                                                        <img src="/pro/public{{ $member->profile_image }}" alt="{{ $member->name }}" class="member-avatar-img">
                                                    @else
                                                        <div class="member-avatar-placeholder">
                                                            <i class="material-icon">person</i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="member-details">
                                                    <div class="member-name">{{ $member->name }}</div>
                                                    <div class="member-sort-order">Order: {{ $member->sort_order ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <span class="material-chip material-chip-{{ $roleColors[$member->role] ?? 'secondary' }}">
                                                {{ $roleLabels[$member->role] ?? ucfirst(str_replace('_', ' ', $member->role)) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="member-affiliation">
                                                {{ Str::limit($member->affiliation, 60) }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="member-country">
                                                <i class="material-icon">location_on</i>
                                                <span>{{ $member->country }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="member-specialization">
                                                {{ $member->specialization ? Str::limit($member->specialization, 50) : 'Not specified' }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="member-contact">
                                                @if($member->email)
                                                    <div class="member-email">
                                                        <i class="material-icon">email</i>
                                                        <span>{{ Str::limit($member->email, 30) }}</span>
                                                    </div>
                                                @endif
                                                <div class="member-links">
                                                    @if($member->scopus_link)
                                                        <a href="{{ $member->scopus_link }}" target="_blank" class="member-link" title="Scopus Profile">
                                                            <i class="material-icon">link</i>
                                                        </a>
                                                    @endif
                                                    @if($member->website_link)
                                                        <a href="{{ $member->website_link }}" target="_blank" class="member-link" title="Website">
                                                            <i class="material-icon">language</i>
                                                        </a>
                                                    @endif
                                                    @if($member->orcid_link)
                                                        <a href="{{ $member->orcid_link }}" target="_blank" class="member-link" title="ORCID">
                                                            <i class="material-icon">badge</i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            @if($member->is_active)
                                                <span class="material-chip material-chip-success">
                                                    <i class="material-icon">check_circle</i>
                                                    <span>Active</span>
                                                </span>
                                            @else
                                                <span class="material-chip material-chip-secondary">
                                                    <i class="material-icon">block</i>
                                                    <span>Inactive</span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="table-actions">
                                                <a href="{{ route('admin.editorial-board.show', $member) }}" class="material-btn material-btn-icon" title="View Details">
                                                    <i class="material-icon">visibility</i>
                                                </a>
                                                <a href="{{ route('admin.editorial-board.edit', $member) }}" class="material-btn material-btn-icon" title="Edit">
                                                    <i class="material-icon">edit</i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.editorial-board.destroy', $member) }}" class="d-inline delete-form" onsubmit="return confirm('Are you sure you want to delete this member?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="material-btn material-btn-icon" title="Delete">
                                                        <i class="material-icon">delete</i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="material-empty-state">
                    <div class="material-empty-state-icon">
                        <i class="material-icon">groups</i>
                    </div>
                    <h3 class="material-empty-state-title">No Editorial Board Members</h3>
                    <p class="material-empty-state-subtitle">Start by adding your first editorial board member</p>
                    <a href="{{ route('admin.editorial-board.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                        <i class="material-icon">person_add</i>
                        <span>Add Member</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($members->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Editorial board pagination">
                {{ $members->links() }}
            </nav>
        </div>
    @endif
</div>

<style>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('memberSearch');
    const searchClear = document.getElementById('searchClear');
    const tableRows = document.querySelectorAll('.table-row');
    const filterButtons = document.querySelectorAll('[data-filter]');
    
    let currentFilter = 'all';
    
    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        tableRows.forEach(row => {
            const memberName = row.getAttribute('data-member-name');
            const memberRole = row.getAttribute('data-member-role');
            const memberCountry = row.getAttribute('data-member-country');
            const memberStatus = row.getAttribute('data-member-status');
            
            const matchesSearch = memberName.includes(searchTerm) || memberCountry.includes(searchTerm);
            const matchesFilter = currentFilter === 'all' || memberRole === currentFilter;
            
            if (matchesSearch && matchesFilter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        // Show/hide clear button
        searchClear.style.display = searchTerm ? 'block' : 'none';
    }
    
    // Search input event
    searchInput.addEventListener('input', performSearch);
    
    // Clear search
    searchClear.addEventListener('click', function() {
        searchInput.value = '';
        performSearch();
        searchInput.focus();
    });
    
    // Filter functionality
    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            currentFilter = this.getAttribute('data-filter');
            
            // Update active state
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            performSearch();
        });
    });
    
    // Initialize with "all" filter active
    document.querySelector('[data-filter="all"]').classList.add('active');
});
</script>
@endsection 