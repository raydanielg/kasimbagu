@extends('layouts.admin')

@section('title', 'Services Management | Kasimbagu Admin')
@section('page_title', 'Services Management')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage the services displayed across your website.</p>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-1"></i> Add New Service
    </a>
</div>

<div class="row admin-stats-row" aria-label="Service overview">
    <div class="col-sm-6 col-xl-3">
        <div class="small-box bg-white admin-stat-box">
            <div class="inner"><h3>{{ number_format($serviceStats['total']) }}</h3><p>Total Services</p></div>
            <div class="icon text-primary"><i class="fas fa-briefcase"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="small-box bg-white admin-stat-box">
            <div class="inner"><h3>{{ number_format($serviceStats['active']) }}</h3><p>Active Services</p></div>
            <div class="icon text-success"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="small-box bg-white admin-stat-box">
            <div class="inner"><h3>{{ number_format($serviceStats['inactive']) }}</h3><p>Inactive Services</p></div>
            <div class="icon text-secondary"><i class="fas fa-pause-circle"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="small-box bg-white admin-stat-box">
            <div class="inner"><h3>{{ number_format($serviceStats['featured']) }}</h3><p>Featured Services</p></div>
            <div class="icon text-warning"><i class="fas fa-star"></i></div>
        </div>
    </div>
</div>

<div class="card admin-card">
    <div class="card-header">
        <h3 class="card-title">All Services</h3>
        <div class="card-tools text-muted small"><span id="servicesTotalCount">{{ $services->total() }} total</span></div>
    </div>

    <div class="card-body admin-filter-bar">
        <form id="serviceFilters" method="GET" action="{{ route('admin.services') }}" class="row align-items-end">
            <div class="col-xl-4 col-lg-6 col-md-12 form-group mb-2">
                <label for="serviceSearch">Search</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                    <input id="serviceSearch" type="search" name="search" class="form-control" placeholder="Name, code or description" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 form-group mb-2">
                <label for="serviceCategory">Category</label>
                <select id="serviceCategory" name="category" class="form-control">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category === 'TRA' ? 'TRA' : ucfirst($category) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 form-group mb-2">
                <label for="serviceStatus">Status</label>
                <select id="serviceStatus" name="status" class="form-control">
                    <option value="">All statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 form-group mb-2">
                <label for="serviceFeatured">Featured</label>
                <select id="serviceFeatured" name="is_featured" class="form-control">
                    <option value="">All</option>
                    <option value="yes" {{ request('is_featured') === 'yes' ? 'selected' : '' }}>Featured</option>
                    <option value="no" {{ request('is_featured') === 'no' ? 'selected' : '' }}>Not featured</option>
                </select>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 form-group mb-2">
                <label for="serviceSort">Sort by</label>
                <select id="serviceSort" name="sort" class="form-control">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Name</option>
                    <option value="category" {{ $sort === 'category' ? 'selected' : '' }}>Category</option>
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end mt-2">
                <a id="clearServiceFilters" href="{{ route('admin.services') }}" class="btn btn-default btn-sm mr-2">Clear filters</a>
                <button type="submit" class="btn btn-primary btn-sm">Apply filters</button>
            </div>
        </form>
    </div>

    <div id="servicesTableContainer" class="position-relative" aria-live="polite">
        @include('admin.services.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.getElementById('serviceFilters');
    const container = document.getElementById('servicesTableContainer');
    const search = document.getElementById('serviceSearch');
    const clearFilters = document.getElementById('clearServiceFilters');
    let debounce;
    let controller;

    function bindPagination() {
        container.querySelectorAll('.pagination a').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                loadServices(this.href);
            });
        });
    }

    function loadServices(url) {
        if (controller) controller.abort();
        controller = new AbortController();
        container.classList.add('admin-loading');
        container.setAttribute('aria-busy', 'true');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            signal: controller.signal
        })
        .then(function (response) {
            if (!response.ok) throw new Error('Unable to load services.');
            return response.text();
        })
        .then(function (html) {
            container.innerHTML = html;
            bindPagination();
            history.replaceState({}, '', url);
            const count = document.getElementById('servicesTotalCount');
            const range = container.querySelector('.admin-table-range');
            if (count) {
                const countText = range ? range.textContent.trim() : 'Showing 0 services';
                const totalMatch = countText.match(/\bof\s+([\d,]+)/i);
                count.textContent = totalMatch ? totalMatch[1] + ' total' : countText;
            }
        })
        .catch(function (error) {
            if (error.name !== 'AbortError') {
                window.AdminUI.showError('Services could not be loaded. Please try again.');
            }
        })
        .finally(function () {
            container.classList.remove('admin-loading');
            container.removeAttribute('aria-busy');
        });
    }

    function submitFilters() {
        const url = new URL(filters.action, window.location.origin);
        new FormData(filters).forEach(function (value, key) {
            if (value !== '') url.searchParams.set(key, value);
        });
        url.searchParams.delete('page');
        const nextUrl = url.toString();
        loadServices(nextUrl);
    }

    filters.addEventListener('submit', function (event) {
        event.preventDefault();
        submitFilters();
    });
    filters.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', submitFilters);
    });
    clearFilters.addEventListener('click', function (event) {
        event.preventDefault();
        filters.reset();
        loadServices(clearFilters.href);
    });
    search.addEventListener('input', function () {
        clearTimeout(debounce);
        debounce = setTimeout(submitFilters, 350);
    });

    bindPagination();
});
</script>
@endpush
