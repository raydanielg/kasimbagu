<div class="table-responsive">
    <table class="table table-hover admin-data-table mb-0">
        <thead>
            <tr>
                <th scope="col">Service</th>
                <th scope="col">Service Code</th>
                <th scope="col">Category</th>
                <th scope="col">Status</th>
                <th scope="col">Created</th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>
                        <a href="{{ route('admin.services.show', $service->id) }}" class="admin-row-title">{{ $service->name }}</a>
                        <div class="text-muted small mt-1">{{ Str::limit($service->short_description, 85) }}</div>
                    </td>
                    <td><code class="admin-code">{{ $service->slug }}</code></td>
                    <td><span class="badge badge-light admin-category-badge">{{ ucfirst($service->category) }}</span></td>
                    <td>
                        @if($service->is_active)
                            <span class="badge badge-success admin-status-badge">Active</span>
                        @else
                            <span class="badge badge-secondary admin-status-badge">Inactive</span>
                        @endif
                        @if($service->is_featured)
                            <span class="badge badge-warning admin-status-badge admin-featured-badge ml-1">Featured</span>
                        @endif
                    </td>
                    <td class="text-nowrap">{{ optional($service->created_at)->format('M d, Y') }}</td>
                    <td class="text-right">
                        <div class="btn-group btn-group-sm admin-row-actions" role="group" aria-label="Actions for {{ $service->name }}">
                            <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-default" title="View service" aria-label="View {{ $service->name }}">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-default" title="Edit service" aria-label="Edit {{ $service->name }}">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('admin.services.toggle', $service->id) }}" method="POST" class="d-inline admin-async-form" data-confirm="toggle-service" data-service-name="{{ $service->name }}" data-service-active="{{ $service->is_active ? '1' : '0' }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-default {{ $service->is_active ? 'text-warning' : 'text-success' }}" title="{{ $service->is_active ? 'Deactivate service' : 'Activate service' }}" aria-label="{{ $service->is_active ? 'Deactivate' : 'Activate' }} {{ $service->name }}">
                                    <i class="fas fa-{{ $service->is_active ? 'pause' : 'play' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline admin-async-form" data-confirm="delete-service" data-confirm-title="Delete service?" data-confirm-text="This service will be permanently removed from the website." data-confirm-button="Delete service">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-default text-danger" title="Delete service" aria-label="Delete {{ $service->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="admin-empty-state">
                            <i class="fas fa-briefcase" aria-hidden="true"></i>
                            <h4>No services found</h4>
                            <p>Try changing your filters, or add a service to get started.</p>
                            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">Add New Service</a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card-footer clearfix">
    <div class="float-left text-muted small pt-2 admin-table-range">
        @if($services->total())
            Showing {{ $services->firstItem() }}–{{ $services->lastItem() }} of {{ $services->total() }}
        @else
            Showing 0 services
        @endif
    </div>
    @if($services->hasPages())
        <div class="float-right">{{ $services->links('pagination::bootstrap-4') }}</div>
    @endif
</div>
