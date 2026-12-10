@extends('layouts.admin')

@section('title', 'Users Management | Kasimbagu Admin')
@section('page_title', 'Users')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage registered accounts and access roles.</p>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus mr-1" aria-hidden="true"></i>Add User
    </a>
</div>

<div class="card admin-card">
    <div class="card-header"><h3 class="card-title">All Users</h3><span class="card-tools text-muted small">{{ $users->total() }} total</span></div>
    <div class="table-responsive">
        <table class="table table-hover admin-data-table mb-0">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Joined</th>
                    <th scope="col" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($users->count() > 0)
                    @foreach($users as $user)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $user->first_name }} {{ $user->last_name }}</div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @else
                                <span class="badge badge-success">User</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="text-right">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Actions for {{ $user->email }}">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-default" title="View user">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($user->role !== 'admin')
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="admin-async-form" data-confirm="delete-record" data-confirm-title="Delete user?" data-confirm-text="This user account will be permanently removed." data-confirm-button="Delete user" data-record-label="user">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Delete user" aria-label="Delete {{ $user->first_name }} {{ $user->last_name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fas fa-users text-muted mb-2"></i>
                            <p class="mb-0">No users found.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer clearfix">
        {{ $users->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection
