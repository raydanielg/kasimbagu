@extends('layouts.admin')

@section('title', 'Events Management')
@section('page_title', 'Events')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage company and travel events.</p>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-1"></i>Add Event
    </a>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Events</h3><span class="card-tools text-muted small">{{ $events->total() }} total</span></div>
    <div class="card-body admin-filter-bar">
        <div class="row align-items-end">
            <div class="col-md-4 form-group mb-2">
                <label for="eventSearch">Search</label>
                <input type="search" id="eventSearch" class="form-control" placeholder="Title, location or details" value="{{ request('search') }}">
            </div>
            <div class="col-lg-3 col-md-6 form-group mb-2">
                <label for="eventStatus">Status</label>
                <select id="eventStatus" class="form-control">
                    <option value="">All statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 form-group mb-2">
                <label for="eventSort">Sort by</label>
                <select id="eventSort" class="form-control">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Upcoming / recent</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="title" {{ $sort === 'title' ? 'selected' : '' }}>Title</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 form-group mb-2 d-flex align-items-end justify-content-end">
                <button id="resetFilters" type="button" class="btn btn-default btn-sm">Clear filters</button>
            </div>
        </div>
    </div>

    <div id="eventsTableContainer">
        @include('admin.events.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('eventSearch');
    const statusSelect = document.getElementById('eventStatus');
    const sortSelect = document.getElementById('eventSort');
    const resetButton = document.getElementById('resetFilters');
    const container = document.getElementById('eventsTableContainer');
    let requestController;

    function loadEvents() {
        const url = new URL(window.location.pathname, window.location.origin);
        if (searchInput.value) url.searchParams.set('search', searchInput.value);
        if (statusSelect.value) url.searchParams.set('status', statusSelect.value);
        if (sortSelect.value !== 'newest') url.searchParams.set('sort', sortSelect.value);
        fetchEvents(url.toString());
    }

    function fetchEvents(url) {
        if (requestController) requestController.abort();
        requestController = new AbortController();
        container.classList.add('admin-loading');
        container.setAttribute('aria-busy', 'true');
        container.insertAdjacentHTML('beforeend', '<div class="table-loading-overlay" role="status"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>Loading events...</div>');
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            signal: requestController.signal
        })
        .then(response => { if (!response.ok) throw new Error('Unable to load events.'); return response.text(); })
        .then(html => {
            container.innerHTML = html;
            bindPagination();
            history.replaceState({}, '', url);
        })
        .catch(error => { if (error.name !== 'AbortError') window.AdminUI.showError('Events could not be loaded. Please try again.'); })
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
            if (statusSelect.value) url.searchParams.set('status', statusSelect.value);
            if (sortSelect.value !== 'newest') url.searchParams.set('sort', sortSelect.value);
            fetchEvents(url.toString());
        }));
    }

    let debounceTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadEvents, 500);
    });

    statusSelect.addEventListener('change', loadEvents);
    sortSelect.addEventListener('change', loadEvents);

    resetButton.addEventListener('click', function() {
        searchInput.value = '';
        statusSelect.value = '';
        sortSelect.value = 'newest';
        loadEvents();
    });
    bindPagination();
});
</script>
@endpush
