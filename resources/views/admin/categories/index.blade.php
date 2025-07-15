@extends('layouts.admin')

@section('title', 'Categories Management')

@section('header', 'Categories')

@section('header-extras')
    <a href="{{ route('admin.categories.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">add</i>
        <span>Add Category</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Categories Management</h1>
                <p class="text-muted mb-0">Manage article categories and classifications</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.categories.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Add Category</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div class="data-table-title">
                <i class="material-icon">category</i>
                <span>Article Categories</span>
                <span class="data-table-count">({{ $categories->total() }} total)</span>
            </div>
            <div class="data-table-actions">
                <!-- Search Input -->
                <div class="data-table-search">
                    <div class="search-input-wrapper">
                        <i class="material-icon search-icon">search</i>
                        <input type="text" id="categorySearch" class="search-input" placeholder="Search categories...">
                        <button type="button" class="search-clear" id="searchClear" style="display: none;">
                            <i class="material-icon">close</i>
                        </button>
                    </div>
                </div>
                
                <!-- Filter Dropdown -->
                <div class="dropdown">
                    <button class="material-btn material-btn-outlined dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="material-icon">filter_list</i>
                        <span>Filter</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-filter="all">All Categories</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="active">Active Only</a></li>
                        <li><a class="dropdown-item" href="#" data-filter="inactive">Inactive Only</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="data-table-content">
            @if($categories->count() > 0)
                <div class="table-responsive">
                    <table class="table material-table">
                        <thead>
                            <tr>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Category</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Slug</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Description</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Status</span>
                                    </div>
                                </th>
                                <th class="table-header">
                                    <div class="table-header-content">
                                        <span>Created</span>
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
                            @foreach($categories as $category)
                                <tr class="table-row" data-category-name="{{ strtolower($category->name) }}" data-category-slug="{{ strtolower($category->slug) }}" data-category-status="{{ $category->is_active ? 'active' : 'inactive' }}">
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="category-info">
                                                <div class="category-color" style="background-color: {{ $category->color ?? '#e0e0e0' }};"></div>
                                                <div class="category-details">
                                                    <div class="category-name">{{ $category->name }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <code class="category-slug">{{ $category->slug }}</code>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="category-description">
                                                {{ $category->description ? Str::limit($category->description, 80) : 'No description' }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            @if($category->is_active)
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
                                            <div class="category-date">
                                                {{ $category->created_at->format('M d, Y') }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <div class="table-cell-content">
                                            <div class="table-actions">
                                                <a href="{{ route('admin.categories.show', $category) }}" class="material-btn material-btn-icon" title="View Details">
                                                    <i class="material-icon">visibility</i>
                                                </a>
                                                <a href="{{ route('admin.categories.edit', $category) }}" class="material-btn material-btn-icon" title="Edit">
                                                    <i class="material-icon">edit</i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline delete-form" onsubmit="return confirm('Are you sure you want to delete this category?')">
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
                        <i class="material-icon">category</i>
                    </div>
                    <h3 class="material-empty-state-title">No Categories Found</h3>
                    <p class="material-empty-state-subtitle">Start by creating your first article category</p>
                    <a href="{{ route('admin.categories.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                        <i class="material-icon">add</i>
                        <span>Add Category</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Categories pagination">
                {{ $categories->links() }}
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
    const searchInput = document.getElementById('categorySearch');
    const searchClear = document.getElementById('searchClear');
    const tableRows = document.querySelectorAll('.table-row');
    const filterButtons = document.querySelectorAll('[data-filter]');
    
    let currentFilter = 'all';
    
    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        tableRows.forEach(row => {
            const categoryName = row.getAttribute('data-category-name');
            const categorySlug = row.getAttribute('data-category-slug');
            const categoryStatus = row.getAttribute('data-category-status');
            
            const matchesSearch = categoryName.includes(searchTerm) || categorySlug.includes(searchTerm);
            const matchesFilter = currentFilter === 'all' || categoryStatus === currentFilter;
            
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