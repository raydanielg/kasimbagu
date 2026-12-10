@extends('layouts.admin')

@section('title', 'Travel Destinations | Kasimbagu Admin')
@section('page_title', 'Travel Destinations')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage destinations displayed on the travel website.</p>
    <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-1"></i>Add Destination
    </a>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Destinations</h3><span class="card-tools text-muted small">{{ $destinations->total() }} total</span></div>
    <div class="table-responsive">
        <table class="table table-hover admin-data-table mb-0">
            <thead>
                <tr>
                <th scope="col">Destination</th>
                <th scope="col">Region</th>
                <th scope="col">Visa Status</th>
                <th scope="col">Flight Duration</th>
                <th scope="col">Popular</th>
                <th scope="col">Active</th>
                <th scope="col" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($destinations->count() > 0)
                    @foreach($destinations as $destination)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($destination->image_url)
                                    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" style="width: 50px; height: 35px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <div style="width: 50px; height: 35px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-image" style="font-size: 1rem;"></i></div>
                                @endif
                                <div>
                                    <div class="fw-bold text-dark">{{ $destination->name }}</div>
                                    <div class="text-muted small">{{ $destination->country }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($destination->region) }}</span>
                        </td>
                        <td>
                            @if($destination->visa_required)
                                <span class="badge badge-warning">{{ $destination->visa_type ?? 'Visa Required' }}</span>
                            @else
                                <span class="badge badge-success">No Visa Required</span>
                            @endif
                        </td>
                        <td class="text-dark font-monospace">{{ $destination->flight_duration ?? 'N/A' }}</td>
                        <td>
                            @if($destination->is_popular)
                                <span class="badge badge-success">Yes</span>
                            @else
                                <span class="badge badge-warning">No</span>
                            @endif
                        </td>
                        <td>
                            @if($destination->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Actions for {{ $destination->name }}">
                                <a href="{{ route('admin.destinations.edit', $destination->id) }}" class="btn btn-default" title="Edit destination">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <form action="{{ route('admin.destinations.destroy', $destination->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete destination?" data-confirm-text="This destination will be permanently removed." data-confirm-button="Delete destination" data-record-label="destination">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete destination" aria-label="Delete {{ $destination->name }}">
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
                            <i class="fas fa-map-marker-alt text-muted mb-2"></i>
                            <p class="mb-0">No destinations configured yet.</p>
                            <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary btn-sm mt-2">Add Destination</a>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($destinations->hasPages())
    <div class="card-footer clearfix">
        {{ $destinations->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection
