@extends('layouts.admin')

@section('title', 'Account Settings | Kasimbagu Admin')
@section('page_title', 'Account Settings')
@section('content')
@php
    $settingsName = trim($user->first_name . ' ' . $user->last_name);
    $settingsInitials = collect(preg_split('/\s+/', $settingsName))->filter()->take(2)->map(function ($part) {
        return mb_strtoupper(mb_substr($part, 0, 1));
    })->implode('');
@endphp

<div class="admin-page-heading">
    <p class="text-muted mb-0">Manage your profile and account security.</p>
    <span class="text-muted small"><i class="fas fa-shield-alt text-success mr-1" aria-hidden="true"></i>{{ ucfirst($user->role ?? 'user') }} account</span>
</div>

<div class="row">
    <div class="col-xl-8">
        <section class="card admin-card mb-4">
            <div class="card-header">
                <h2 class="card-title h6 font-weight-bold mb-0">Profile information</h2>
            </div>
            <div class="card-body">
                <div class="admin-settings-profile mb-4">
                    <span class="admin-settings-avatar" aria-hidden="true">{{ $settingsInitials }}</span>
                    <div>
                        <div class="font-weight-bold text-dark">{{ $settingsName }}</div>
                        <div class="text-muted small">{{ $user->email }}</div>
                    </div>
                </div>

                <form action="{{ route('admin.settings.profile') }}" method="POST" data-loading-form>
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settingsFirstName">First name <span class="text-danger">*</span></label>
                                <input id="settingsFirstName" type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $user->first_name) }}" autocomplete="given-name" maxlength="255" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="settingsLastName">Last name <span class="text-danger">*</span></label>
                                <input id="settingsLastName" type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $user->last_name) }}" autocomplete="family-name" maxlength="255" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="settingsEmail">Email address <span class="text-danger">*</span></label>
                        <input id="settingsEmail" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                        <small class="form-text text-muted">Changing your email address clears its verified status.</small>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1" aria-hidden="true"></i>Save profile</button>
                    </div>
                </form>
            </div>
        </section>

        <section class="card admin-card">
            <div class="card-header">
                <h2 class="card-title h6 font-weight-bold mb-0">Change password</h2>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-4">Confirm your current password before setting a new one.</p>
                <form action="{{ route('admin.settings.password') }}" method="POST" data-loading-form>
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="currentPassword">Current password <span class="text-danger">*</span></label>
                        <input id="currentPassword" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="newPassword">New password <span class="text-danger">*</span></label>
                                <input id="newPassword" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                                <small class="form-text text-muted">At least 8 characters.</small>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirmNewPassword">Confirm new password <span class="text-danger">*</span></label>
                                <input id="confirmNewPassword" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-key mr-1" aria-hidden="true"></i>Update password</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <aside class="col-xl-4">
        <section class="card admin-card">
            <div class="card-header"><h2 class="card-title h6 font-weight-bold mb-0">Account overview</h2></div>
            <div class="card-body">
                <dl class="admin-settings-details mb-0">
                    <div><dt>Access role</dt><dd>{{ ucfirst($user->role ?? 'user') }}</dd></div>
                    <div><dt>Email status</dt><dd>
                        @if($user->email_verified_at)
                            <span class="badge badge-success">Verified</span>
                        @else
                            <span class="badge badge-secondary">Not verified</span>
                        @endif
                    </dd></div>
                    <div><dt>Member since</dt><dd>{{ optional($user->created_at)->format('M d, Y') ?? '—' }}</dd></div>
                    <div><dt>Last updated</dt><dd>{{ optional($user->updated_at)->format('M d, Y') ?? '—' }}</dd></div>
                </dl>
            </div>
        </section>
        <div class="admin-settings-note">
            <i class="fas fa-lock" aria-hidden="true"></i>
            <div><strong>Keep your account secure</strong><p class="mb-0">Never share your password. Choose a unique password that is difficult to guess.</p></div>
        </div>
    </aside>
</div>
@endsection
