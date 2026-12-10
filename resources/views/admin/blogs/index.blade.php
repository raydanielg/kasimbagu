@extends('layouts.admin')

@section('title', 'Blogs Management')
@section('page_title', 'Blogs')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage blog posts and articles.</p>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-1"></i>Add Blog
    </a>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Blog Posts</h3><span class="card-tools text-muted small">{{ $blogs->total() }} total</span></div>
    <div class="card-body admin-filter-bar">
        <div class="row align-items-end">
            <div class="col-md-4 form-group mb-2">
                <label for="blogSearch">Search</label>
                <input type="search" id="blogSearch" class="form-control" placeholder="Title or content" value="{{ request('search') }}">
            </div>
            <div class="col-lg-3 col-md-6 form-group mb-2">
                <label for="blogCategory">Category</label>
                <select id="blogCategory" class="form-control">
                    <option value="">All Categories</option>
                    <option value="Legal" {{ request('category') === 'Legal' ? 'selected' : '' }}>Legal</option>
                    <option value="Research" {{ request('category') === 'Research' ? 'selected' : '' }}>Research</option>
                    <option value="Compliance" {{ request('category') === 'Compliance' ? 'selected' : '' }}>Compliance</option>
                    <option value="Business" {{ request('category') === 'Business' ? 'selected' : '' }}>Business</option>
                    <option value="Travel" {{ request('category') === 'Travel' ? 'selected' : '' }}>Travel</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 form-group mb-2">
                <label for="blogStatus">Status</label>
                <select id="blogStatus" class="form-control">
                    <option value="">All statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 form-group mb-2">
                <label for="blogSort">Sort by</label>
                <select id="blogSort" class="form-control">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="title" {{ $sort === 'title' ? 'selected' : '' }}>Title</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 form-group mb-2 d-flex align-items-end justify-content-end">
                <button id="resetFilters" type="button" class="btn btn-default btn-sm">Clear filters</button>
            </div>
        </div>
    </div>

    <div id="blogsTableContainer">
        @include('admin.blogs.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('blogSearch');
    const categorySelect = document.getElementById('blogCategory');
    const statusSelect = document.getElementById('blogStatus');
    const sortSelect = document.getElementById('blogSort');
    const resetButton = document.getElementById('resetFilters');
    const container = document.getElementById('blogsTableContainer');
    let requestController;
    let debounceTimer;

    function loadBlogs() {
        const url = new URL(window.location.pathname, window.location.origin);
        if (searchInput.value) url.searchParams.set('search', searchInput.value);
        if (categorySelect.value) url.searchParams.set('category', categorySelect.value);
        if (statusSelect.value) url.searchParams.set('status', statusSelect.value);
        if (sortSelect.value !== 'newest') url.searchParams.set('sort', sortSelect.value);
        fetchTable(url.toString());
    }

    function fetchTable(url) {
        if (requestController) requestController.abort();
        requestController = new AbortController();
        container.classList.add('admin-loading');
        container.setAttribute('aria-busy', 'true');
        container.insertAdjacentHTML('beforeend', '<div class="table-loading-overlay" role="status"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>Loading blog posts...</div>');
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, signal: requestController.signal })
            .then(response => { if (!response.ok) throw new Error('Unable to load blog posts.'); return response.text(); })
            .then(html => { container.innerHTML = html; bindPagination(); history.replaceState({}, '', url); })
            .catch(error => { if (error.name !== 'AbortError') window.AdminUI.showError('Blog posts could not be loaded. Please try again.'); })
            .finally(() => {
                container.classList.remove('admin-loading');
                container.removeAttribute('aria-busy');
                container.querySelector('.table-loading-overlay')?.remove();
            });
    }

    function bindPagination() {
        container.querySelectorAll('.pagination a').forEach(link => link.addEventListener('click', function (event) {
            event.preventDefault();
            const url = new URL(this.href);
            if (searchInput.value) url.searchParams.set('search', searchInput.value);
            if (categorySelect.value) url.searchParams.set('category', categorySelect.value);
            if (statusSelect.value) url.searchParams.set('status', statusSelect.value);
            if (sortSelect.value !== 'newest') url.searchParams.set('sort', sortSelect.value);
            fetchTable(url.toString());
        }));
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadBlogs, 500);
    });

    categorySelect.addEventListener('change', loadBlogs);
    statusSelect.addEventListener('change', loadBlogs);
    sortSelect.addEventListener('change', loadBlogs);

    resetButton.addEventListener('click', function() {
        searchInput.value = '';
        categorySelect.value = '';
        statusSelect.value = '';
        sortSelect.value = 'newest';
        loadBlogs();
    });
    bindPagination();
});
</script>
@endpush
