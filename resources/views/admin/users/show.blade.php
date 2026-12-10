@extends('layouts.admin')

@section('title', 'View User | Kasimbagu Admin')
@section('page_title', 'User Details')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Review account details and access role.</p>
    <div class="d-flex gap-2">
        @if($user->role !== 'admin')
        <a href="mailto:{{ $user->email }}" class="btn btn-primary">
            <i class="fas fa-envelope mr-1"></i>Contact User
        </a>
        @endif
        <a href="{{ route('admin.users') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-2"></i>Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">User Information</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">First Name</label>
                        <div class="text-dark fw-bold">{{ $user->first_name }}</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Last Name</label>
                        <div class="text-dark fw-bold">{{ $user->last_name }}</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Email</label>
                        <div class="text-dark">
                            <a href="mailto:{{ $user->email }}" class="text-decoration-none font-weight-bold">{{ $user->email }}</a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small fw-semibold">Role</label>
                        <div class="mt-1">
                            @if($user->role === 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @else
                                <span class="badge badge-success">User</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Account Details</h3></div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="text-muted small fw-semibold">User ID</label>
                    <div class="text-dark fw-bold">#{{ $user->id }}</div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Email Verified</label>
                    <div class="mt-1">
                        @if($user->email_verified_at)
                            <span class="badge badge-success">Yes</span>
                            <div class="text-muted small mt-1">{{ $user->email_verified_at->format('M d, Y') }}</div>
                        @else
                            <span class="badge badge-warning">No</span>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Joined At</label>
                    <div class="text-dark">{{ $user->created_at->format('M d, Y - g:i A') }}</div>
                </div>

                <div class="mb-0">
                    <label class="text-muted small fw-semibold">Last Updated</label>
                    <div class="text-dark">{{ $user->updated_at->format('M d, Y - g:i A') }}</div>
                </div>
            </div>
        </div>

        @if($user->role !== 'admin')
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Actions</h3></div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="mailto:{{ $user->email }}" class="btn btn-primary">
                        <i class="fas fa-envelope mr-1"></i>Send Email
                    </a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete user?" data-confirm-text="This account will be permanently removed." data-confirm-button="Delete user" data-record-label="user">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-block">
                            <i class="fas fa-trash mr-1"></i>Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
