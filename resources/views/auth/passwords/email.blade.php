@extends('layouts.auth_split')

@section('title', 'Reset Password')

@section('content')
<div class="text-center mb-4">
    <h1 class="h4 mb-1">Forgot your password?</h1>
    <p class="auth-message">Enter your email and we will send you a reset link.</p>
</div>

@if (session('status'))
    <div class="alert alert-success mb-4" role="alert">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="form-group">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
        </div>
        @error('email')
            <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-block mb-3">
        Send Password Reset Link
    </button>

    <p class="text-center mt-4">
        <a href="{{ route('login') }}">Back to sign in</a>
    </p>
</form>
@endsection
