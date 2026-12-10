@extends('layouts.admin')

@section('title', 'Newsletter Subscribers | Kasimbagu Admin')
@section('page_title', 'Newsletter Subscribers')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage newsletter subscriptions and delivery status.</p>
    <div class="admin-search-control">
        <label for="newsletterSearch" class="sr-only">Search subscribers</label>
        <input id="newsletterSearch" type="search" class="form-control" placeholder="Search email or IP address">
    </div>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Subscribers</h3><span class="card-tools text-muted small">{{ $newsletters->total() }} total</span></div>
    <div class="table-responsive">
        <table class="table table-hover admin-data-table mb-0">
            <thead>
                <tr>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col">IP Address</th>
                    <th scope="col">Subscribed</th>
                    <th scope="col" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($newsletters->count() > 0)
                    @foreach($newsletters as $newsletter)
                    <tr class="newsletter-row" data-search-text="{{ strtolower($newsletter->email . ' ' . ($newsletter->ip_address ?? '')) }}">
                        <td>
                            <div class="fw-bold text-dark">{{ $newsletter->email }}</div>
                        </td>
                        <td>
                            @if($newsletter->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                            <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $newsletter->ip_address ?? 'N/A' }}</td>
                        <td>{{ optional($newsletter->subscribed_at)->format('M d, Y') ?? '—' }}</td>
                        <td class="text-right">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Actions for {{ $newsletter->email }}">
                                <a href="mailto:{{ $newsletter->email }}" class="btn btn-default" title="Email subscriber">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                @if($newsletter->is_active)
                                <form action="{{ route('admin.newsletters.toggle', $newsletter->id) }}" method="POST" class="admin-async-form" data-confirm="toggle-subscriber" data-service-active="1" data-confirm-title="Deactivate subscriber?" data-confirm-button="Deactivate" data-toggle-subscriber>
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-warning" title="Deactivate" aria-label="Deactivate {{ $newsletter->email }}">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.newsletters.toggle', $newsletter->id) }}" method="POST" class="admin-async-form" data-confirm="toggle-subscriber" data-service-active="0" data-confirm-title="Activate subscriber?" data-confirm-button="Activate" data-toggle-subscriber>
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-success" title="Activate" aria-label="Activate {{ $newsletter->email }}">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.newsletters.destroy', $newsletter->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete subscriber?" data-confirm-text="This subscriber will be permanently removed." data-confirm-button="Delete subscriber" data-record-label="subscriber">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete" aria-label="Delete subscriber {{ $newsletter->email }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fas fa-inbox text-muted mb-2"></i>
                            <p class="mb-0">No subscribers found.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($newsletters->hasPages())
    <div class="card-footer clearfix">
        {{ $newsletters->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('newsletterSearch');
        const tableBody = document.querySelector('.admin-data-table tbody');
        const rows = Array.from(document.querySelectorAll('.newsletter-row'));
    input.addEventListener('input', function () {
        const query = this.value.trim().toLowerCase();
        rows.forEach(function (row) {
        row.hidden = query !== '' && !row.dataset.searchText.includes(query);
        });
        if (tableBody) {
            const hasVisibleRows = rows.some(function (row) { return !row.hidden; });
            let emptyRow = tableBody.querySelector('.newsletter-filter-empty');
            if (!hasVisibleRows && !emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.className = 'newsletter-filter-empty';
                emptyRow.innerHTML = '<td colspan="5"><div class="admin-empty-state"><i class="fas fa-search" aria-hidden="true"></i><h4>No matching subscribers</h4><p>Try a different email address or IP address.</p></div></td>';
                tableBody.appendChild(emptyRow);
            } else if (hasVisibleRows && emptyRow) {
                emptyRow.remove();
            }
        }
    });

    document.addEventListener('admin:row-deleted', function (event) {
        if (event.detail.row && event.detail.row.classList.contains('newsletter-row')) {
            event.detail.row.remove();
            rows.splice(rows.indexOf(event.detail.row), 1);
            input.dispatchEvent(new Event('input'));
        }
    });
});
</script>
@endpush
