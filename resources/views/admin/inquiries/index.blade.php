@extends('layouts.admin')

@section('title', 'Inquiries Management | Kasimbagu Admin')
@section('page_title', 'Inquiries')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage customer inquiries and messages.</p>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Inquiries</h3></div>
    <div class="card-body admin-filter-bar">
        <div class="form-group mb-0 admin-search-control">
            <label for="searchFilter">Search</label>
            <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                <input type="search" id="searchFilter" class="form-control" placeholder="Name, email or phone">
            </div>
        </div>
    </div>
    <div id="inquiriesTableContainer" class="position-relative" aria-live="polite">
        @include('admin.inquiries.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchFilter');
        const container = document.getElementById('inquiriesTableContainer');

        let timeout = null;
        let controller;

        function fetchInquiries(page = 1) {
            if (controller) controller.abort();
            controller = new AbortController();
            container.classList.add('admin-loading');
            container.setAttribute('aria-busy', 'true');
            container.insertAdjacentHTML('beforeend', '<div class="table-loading-overlay" role="status"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span>Loading inquiries...</div>');
            const params = new URLSearchParams();
            if (page > 1) params.set('page', page);
            if (searchInput.value) params.set('search', searchInput.value);
            const query = params.toString();

            fetch(`{{ route('admin.inquiries') }}${query ? '?' + query : ''}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: controller.signal
            })
            .then(res => {
                if (!res.ok) throw new Error('Failed to fetch inquiries');
                return res.text();
            })
            .then(html => {
                container.innerHTML = html;
                bindPagination();
                history.replaceState({}, '', `{{ route('admin.inquiries') }}${query ? '?' + query : ''}`);
            })
            .catch(err => { if (err.name !== 'AbortError') window.AdminUI.showError('Inquiries could not be loaded. Please try again.'); })
            .finally(() => {
                container.classList.remove('admin-loading');
                container.removeAttribute('aria-busy');
                container.querySelector('.table-loading-overlay')?.remove();
            });
        }

        function bindPagination() {
            container.querySelectorAll('.pagination a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    const page = url.searchParams.get('page') || 1;
                    fetchInquiries(page);
                });
            });
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                fetchInquiries(1);
            }, 300);
        });

        // Initial bind for page-load pagination links
        bindPagination();
    });
</script>
@endpush
