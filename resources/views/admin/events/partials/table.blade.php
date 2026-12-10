<div class="table-responsive">
    <table class="table table-hover admin-data-table mb-0">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Date</th>
                <th scope="col">Location</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>
                    <div class="fw-bold">{{ $event->title }}</div>
                    <div class="text-secondary small">{{ Str::limit($event->description, 50) }}</div>
                </td>
                <td>
                    <div>{{ $event->event_date ? $event->event_date->format('M d, Y') : '-' }}</div>
                    <small class="text-secondary">{{ $event->event_time ?? '' }}</small>
                </td>
                <td>{{ $event->location }}</td>
                <td class="event-status-cell">
                    @if($event->is_published)
                        <span class="badge badge-success admin-published-badge">Published</span>
                    @else
                        <span class="badge badge-warning admin-published-badge">Draft</span>
                    @endif
                </td>
                <td class="text-right">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Actions for {{ $event->title }}">
                        <a href="{{ route('admin.events.show', $event->id) }}" class="btn btn-outline-secondary" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-outline-primary" title="Edit">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <button type="button" data-publish-url="{{ route('admin.events.toggle', $event->id) }}" data-publish-label="{{ $event->is_published ? 'Unpublish' : 'Publish' }}" data-item-status data-is-published="{{ $event->is_published ? '1' : '0' }}" class="btn btn-outline-{{ $event->is_published ? 'warning' : 'success' }} admin-publish-toggle" title="{{ $event->is_published ? 'Unpublish' : 'Publish' }}" aria-label="{{ $event->is_published ? 'Unpublish' : 'Publish' }} {{ $event->title }}" data-item-type="event">
                            <i class="fas fa-{{ $event->is_published ? 'eye-slash' : 'check' }}"></i>
                        </button>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete event?" data-confirm-text="This event will be permanently removed." data-confirm-button="Delete event" data-record-label="event">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" title="Delete" aria-label="Delete {{ $event->title }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr data-event-row="{{ $event->id }}">
                <td colspan="5" class="text-center py-5">
                    <div class="text-secondary">
                        <i class="bi bi-calendar-x display-4 d-block mb-2"></i>
                        <p>No events found</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($events->hasPages())
<div class="card-footer clearfix">
    {{ $events->links('pagination::bootstrap-4') }}
</div>
@endif
