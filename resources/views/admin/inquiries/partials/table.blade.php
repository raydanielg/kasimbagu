<div class="table-responsive">
    <table class="table table-hover admin-data-table mb-0">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Phone</th>
                <th scope="col">Service</th>
                <th scope="col">Subject</th>
                <th scope="col">Date</th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($inquiries->count() > 0)
                @foreach($inquiries as $inquiry)
                <tr>
                    <td>
                        <div class="fw-bold text-dark">{{ $inquiry->name }}</div>
                    </td>
                    <td>{{ $inquiry->email }}</td>
                    <td>{{ $inquiry->phone ?? 'N/A' }}</td>
                    <td>
                        @if($inquiry->service)
                            <span class="badge badge-info">{{ $inquiry->service }}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ $inquiry->subject ?? 'N/A' }}</td>
                    <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                    <td class="text-right">
                        <div class="btn-group btn-group-sm" role="group" aria-label="Actions for inquiry from {{ $inquiry->name }}">
                            <a href="{{ route('admin.inquiries.show', $inquiry->id) }}" class="btn btn-default" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete inquiry?" data-confirm-text="This customer inquiry will be permanently removed." data-confirm-button="Delete inquiry" data-record-label="inquiry">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" title="Delete" aria-label="Delete inquiry from {{ $inquiry->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="fas fa-inbox text-muted mb-2"></i>
                        <p class="mb-0">No inquiries found matching search criteria.</p>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@if($inquiries->hasPages())
<div class="card-footer clearfix">
    {{ $inquiries->links('pagination::bootstrap-4') }}
</div>
@endif
