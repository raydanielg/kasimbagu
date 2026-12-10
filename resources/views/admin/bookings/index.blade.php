@extends('layouts.admin')

@section('title', 'Travel Bookings Management | Kasimbagu Admin')
@section('page_title', 'Travel Bookings')

@section('content')
<div class="admin-page-heading"><p class="text-muted mb-0">Manage passenger bookings, flight requests, and visa applications.</p></div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Travel Bookings</h3><span class="card-tools text-muted small">{{ $bookings->total() }} total</span></div>
    <div class="table-responsive">
        <table class="table table-hover admin-data-table mb-0">
            <thead>
                <tr>
                    <th scope="col">Customer</th>
                    <th scope="col">Booking Type</th>
                    <th scope="col">Destination</th>
                    <th scope="col">Departure / Return</th>
                    <th scope="col">Passengers</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($bookings->count() > 0)
                    @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $booking->name }}</div>
                            <div class="text-muted small">{{ $booking->email }}</div>
                            <div class="text-muted small">{{ $booking->phone }}</div>
                        </td>
                        <td>
                            <span class="badge badge-light">
                                {{ $booking->booking_type }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $booking->destination ?? 'N/A' }}</td>
                        <td>
                            @if($booking->departure_date)
                                <div class="text-dark small"><i class="fas fa-plane-departure mr-1"></i>{{ $booking->departure_date->format('M d, Y') }}</div>
                                @if($booking->return_date)
                                    <div class="text-muted small"><i class="fas fa-plane-arrival mr-1"></i>{{ $booking->return_date->format('M d, Y') }}</div>
                                @endif
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td class="text-center text-dark fw-bold">{{ $booking->passengers }}</td>
                        <td class="booking-status-cell">
                            @if($booking->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="badge badge-success">Confirmed</span>
                            @else
                                <span class="badge badge-danger">Cancelled</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="d-flex align-items-center justify-content-end">
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="d-inline admin-booking-status-form" data-status-url="{{ route('admin.bookings.status', $booking->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" aria-label="Booking status for {{ $booking->name }}" data-current-status="{{ $booking->status }}" class="form-control form-control-sm mr-2" style="width:120px;">
                                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete booking?" data-confirm-text="This customer booking request will be permanently removed." data-confirm-button="Delete booking" data-record-label="booking">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete booking" aria-label="Delete booking from {{ $booking->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @if($booking->message)
                    <tr>
                        <td colspan="7" class="bg-light p-3" style="font-size: 0.82rem; border-top: none;">
                            <strong class="text-dark d-block mb-1">Customer Message:</strong>
                            <span class="text-muted">{{ $booking->message }}</span>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-calendar2-x" style="font-size: 3rem; opacity: 0.5;"></i>
                            <p class="mt-3 mb-0">No travel bookings found yet.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="card-footer clearfix">
        {{ $bookings->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection
