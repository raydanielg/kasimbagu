@extends('layouts.admin')

@section('title', 'View Inquiry | Kasimbagu Admin')
@section('page_title', 'Inquiry Details')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Review the submitted customer message and contact details.</p>
    <div class="d-flex gap-2">
        <a href="mailto:{{ $inquiry->email }}" class="btn btn-primary">
            <i class="fas fa-envelope mr-1"></i>Reply via Email
        </a>
        <a href="{{ route('admin.inquiries') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Customer Information</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Full Name</label>
                        <div class="text-dark fw-bold">{{ $inquiry->name }}</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Email</label>
                        <div class="text-dark">
                            <a href="mailto:{{ $inquiry->email }}" class="text-decoration-none font-weight-bold">{{ $inquiry->email }}</a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Phone</label>
                        <div class="text-dark fw-semibold">{{ $inquiry->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Service</label>
                        <div>
                            @if($inquiry->service)
                                <span class="badge badge-info">{{ $inquiry->service }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Destination</label>
                        <div class="text-dark fw-semibold">{{ $inquiry->destination ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Subject</label>
                        <div class="text-dark fw-semibold">{{ $inquiry->subject ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Message</h3></div>
            <div class="card-body">
                <div class="text-dark" style="white-space: pre-wrap; line-height: 1.8;">{{ $inquiry->message }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Inquiry Details</h3></div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Inquiry ID</label>
                    <div class="text-dark fw-bold">#{{ $inquiry->id }}</div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Source</label>
                    <div class="text-dark fw-semibold">{{ $inquiry->source ?? 'Direct' }}</div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Submitted At</label>
                    <div class="text-dark fw-semibold">{{ $inquiry->created_at->format('M d, Y - g:i A') }}</div>
                </div>

                <div class="mb-0">
                    <label class="text-muted small fw-semibold">Status</label>
                    <div class="mt-1">
                        <span class="badge badge-warning">New</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Actions</h3></div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="mailto:{{ $inquiry->email }}" class="btn btn-primary">
                        <i class="fas fa-envelope mr-1"></i>Send Email
                    </a>
                    <a href="https://wa.me/255653291058" target="_blank" rel="noopener" class="btn btn-success">
                        <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                    </a>
                    <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete inquiry?" data-confirm-text="This customer inquiry will be permanently removed." data-confirm-button="Delete inquiry" data-record-label="inquiry">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-block">
                            <i class="fas fa-trash mr-1"></i>Delete Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
