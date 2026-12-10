@extends('layouts.admin')

@section('title', 'Admin Dashboard | Kasimbagu')
@section('page_title', 'Dashboard')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">A live overview of consultancy and travel activity.</p>
                    <span class="text-muted small"><i class="fas fa-sync-alt mr-1" aria-hidden="true"></i>Updated {{ now()->format('M d, Y - H:i') }}</span>
</div>

<div class="row" aria-label="Key performance indicators">
    <div class="col-sm-6 col-xl-3 dashboard-kpi">
        <div class="small-box bg-info admin-stat-box dashboard-kpi-box">
            <div class="inner">
                <h3>{{ number_format($stats['inquiries']) }}</h3>
                <p>Total Inquiries</p>
            </div>
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <a href="{{ route('admin.inquiries') }}" class="small-box-footer"><strong>{{ number_format($stats['new_inquiries']) }}</strong> received this month <i class="fas fa-arrow-circle-right float-right mt-1"></i></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 dashboard-kpi">
        <div class="small-box bg-warning admin-stat-box dashboard-kpi-box">
            <div class="inner">
                <h3>{{ number_format($stats['pending_bookings']) }}</h3>
                <p>Pending Bookings</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <a href="{{ route('admin.bookings') }}" class="small-box-footer">Review bookings <i class="fas fa-arrow-circle-right float-right mt-1"></i></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 dashboard-kpi">
        <div class="small-box bg-success admin-stat-box dashboard-kpi-box">
            <div class="inner">
                <h3>{{ number_format($stats['active_services']) }}</h3>
                <p>Active Services</p>
            </div>
            <div class="icon"><i class="fas fa-briefcase"></i></div>
            <a href="{{ route('admin.services') }}" class="small-box-footer">Manage services <i class="fas fa-arrow-circle-right float-right mt-1"></i></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 dashboard-kpi">
        <div class="small-box bg-danger admin-stat-box dashboard-kpi-box">
            <div class="inner">
                <h3>{{ number_format($stats['destinations']) }}</h3>
                <p>Active Destinations</p>
            </div>
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <a href="{{ route('admin.destinations') }}" class="small-box-footer">Manage destinations <i class="fas fa-arrow-circle-right float-right mt-1"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <section class="col-lg-8">
        <div class="card admin-card dashboard-chart-card">
            <div class="card-header">
                <div>
                    <h3 class="card-title font-weight-semibold">Activity overview</h3>
                    <div class="text-muted small mt-1">Inquiries and travel bookings over the last six months</div>
                </div>
                <div class="card-tools dashboard-chart-legend" aria-label="Chart legend">
                    <span><i style="background:#176b52"></i>Inquiries</span>
                    <span><i style="background:#e2ad48"></i>Bookings</span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="activityChart" role="img" aria-label="Monthly inquiries and booking activity chart">
                    <p>Monthly activity data: @foreach($dashboardCharts['months'] as $index => $month) {{ $month }}: {{ $dashboardCharts['inquiries'][$index] }} inquiries and {{ $dashboardCharts['bookings'][$index] }} bookings; @endforeach</p>
                </canvas>
                <div class="sr-only" aria-hidden="true">
                    @foreach($dashboardCharts['months'] as $index => $month)
                        {{ $month }}: {{ $dashboardCharts['inquiries'][$index] }} inquiries and {{ $dashboardCharts['bookings'][$index] }} bookings.
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="col-lg-4">
        <div class="card admin-card dashboard-chart-card">
            <div class="card-header">
                <div>
                    <h3 class="card-title font-weight-semibold">Booking status</h3>
                    <div class="text-muted small mt-1">{{ number_format($stats['bookings']) }} total bookings</div>
                </div>
            </div>
            <div class="card-body">
                <canvas id="bookingStatusChart" role="img" aria-label="Breakdown of booking statuses">
                    <p>Booking status totals: Pending {{ $dashboardCharts['booking_status'][0] }}, confirmed {{ $dashboardCharts['booking_status'][1] }}, cancelled {{ $dashboardCharts['booking_status'][2] }}.</p>
                </canvas>
                <div class="sr-only" aria-hidden="true">
                    Pending: {{ $dashboardCharts['booking_status'][0] }}.
                    Confirmed: {{ $dashboardCharts['booking_status'][1] }}.
                    Cancelled: {{ $dashboardCharts['booking_status'][2] }}.
                </div>
            </div>
        </div>
    </section>
</div>

<div class="row">
    <section class="col-lg-7">
        <div class="card admin-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-envelope mr-1"></i> Latest Inquiries</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.inquiries') }}" class="btn btn-tool">View all</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $inquiry)
                            <tr>
                                <td>
                                    <strong>{{ $inquiry->name }}</strong>
                                    <div class="text-muted small">{{ $inquiry->email }}</div>
                                </td>
                                <td>{{ $inquiry->service ?: 'General' }}</td>
                                <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.inquiries.show', $inquiry->id) }}" class="btn btn-sm btn-default">Open</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No inquiries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section class="col-lg-5">
        <div class="card admin-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-check mr-1"></i> Pending Bookings</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.bookings') }}" class="btn btn-tool">View all</a>
                </div>
            </div>
            <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-2 pr-2">
                    @forelse($pendingBookings as $booking)
                    <li class="item">
                        <div class="product-img">
                            <span class="img-size-50 d-flex align-items-center justify-content-center text-warning">
                                <i class="fas fa-plane"></i>
                            </span>
                        </div>
                        <div class="product-info">
                            <a href="{{ route('admin.bookings') }}" class="product-title">
                                {{ \Illuminate\Support\Str::limit(strip_tags($booking->name), 46) }}
                                <span class="badge badge-warning float-right">Pending</span>
                            </a>
                            <span class="product-description">
                                {{ \Illuminate\Support\Str::limit(strip_tags($booking->destination ?: 'Destination to be confirmed'), 54) }}
                                @if($booking->created_at)
                                    &middot; {{ $booking->created_at->format('M d, Y') }}
                                @endif
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="item text-center text-muted py-3">No pending bookings.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) {
        window.AdminUI.showError('Dashboard charts could not be loaded. Please refresh the page.');
        return;
    }

    const months = @json($dashboardCharts['months']);
    const inquiryData = @json($dashboardCharts['inquiries']);
    const bookingData = @json($dashboardCharts['bookings']);
    const statusData = @json($dashboardCharts['booking_status']);
    const gridColor = 'rgba(36, 51, 47, 0.08)';
    const fontFamily = getComputedStyle(document.body).fontFamily;

    Chart.defaults.font.family = fontFamily;
    Chart.defaults.color = '#6c7b76';
    Chart.defaults.animation.duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 850;

    const activityCanvas = document.getElementById('activityChart');
    if (activityCanvas) {
        new Chart(activityCanvas, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Inquiries',
                        data: inquiryData,
                        borderColor: '#176b52',
                        backgroundColor: 'rgba(23, 107, 82, 0.09)',
                        pointBackgroundColor: '#176b52',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Bookings',
                        data: bookingData,
                        borderColor: '#d59a2a',
                        backgroundColor: 'rgba(213, 154, 42, 0.05)',
                        pointBackgroundColor: '#d59a2a',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2,
                        fill: false,
                        tension: 0.35
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#24332f', padding: 10, usePointStyle: true }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, stepSize: 1 },
                        grid: { color: gridColor, drawBorder: false },
                        border: { display: false }
                    }
                }
            }
        });
    }

    const statusCanvas = document.getElementById('bookingStatusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Cancelled'],
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#e2ad48', '#176b52', '#d96c65'],
                    borderColor: '#fff',
                    borderWidth: 4,
                    hoverOffset: 5
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 18, boxWidth: 8 }
                    },
                    tooltip: { backgroundColor: '#24332f', padding: 10 }
                }
            }
        });
    }
});
</script>
@endpush
