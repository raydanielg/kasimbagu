@extends('layouts.admin')

@section('title', 'Add User | Kasimbagu Admin')
@section('page_title', 'Add User')
@section('breadcrumb_parent', 'Users')
@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Create an account and assign its access role.</p>
    <a href="{{ route('admin.users') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Back to Users</a>
</div>

<div class="row">
    <div class="col-xl-8">
        <form action="{{ route('admin.users.store') }}" method="POST" data-loading-form>
            @csrf
            <div class="card admin-card">
                <div class="card-header">
                    <h3 class="card-title">Account details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userFirstName">First name <span class="text-danger">*</span></label>
                                <input id="userFirstName" type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" autocomplete="given-name" maxlength="255" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userLastName">Last name <span class="text-danger">*</span></label>
                                <input id="userLastName" type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" autocomplete="family-name" maxlength="255" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="userEmail">Email address <span class="text-danger">*</span></label>
                        <input id="userEmail" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userPassword">Password <span class="text-danger">*</span></label>
                                <input id="userPassword" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                                <small class="form-text text-muted">Use at least 8 characters.</small>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userPasswordConfirmation">Confirm password <span class="text-danger">*</span></label>
                                <input id="userPasswordConfirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="userRole">Account role <span class="text-danger">*</span></label>
                        <select id="userRole" name="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <small class="form-text text-muted">Administrators can access the admin panel. Assign this role only when needed.</small>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('admin.users') }}" class="btn btn-default mr-2">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus mr-1" aria-hidden="true"></i>Create User</button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-xl-4">
        <div class="card admin-card">
            <div class="card-body">
                <h3 class="h6 font-weight-bold">Before you create an account</h3>
                <p class="text-muted small mb-3">Check the email address carefully. It will be used to identify the account and cannot be shared with another user.</p>
                <div class="d-flex align-items-start text-muted small">
                    <i class="fas fa-shield-alt text-success mr-2 mt-1" aria-hidden="true"></i>
                    <span>Passwords are securely hashed before they are stored.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
