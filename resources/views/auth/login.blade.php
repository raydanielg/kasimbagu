@extends('layouts.auth_split')

@section('title', __('Login'))

@section('content')
<div class="text-center mb-4">
    <h1 class="h4 mb-1">{{ __('Sign in') }}</h1>
    <p class="auth-message mb-0">Enter your account details to continue.</p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label for="email">{{ __('Email Address') }}</label>
        <div class="input-group">
            <input
                id="email"
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
            >
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="password">{{ __('Password') }}</label>
        <div class="input-group">
            <input
                id="password"
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password"
                required
                autocomplete="current-password"
            >
            <div class="input-group-append">
                <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-6">
            <div class="icheck-primary">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">{{ __('Remember Me') }}</label>
            </div>
        </div>
        <div class="col-6 text-right">
            @if(Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
            @endif
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-block mt-3">{{ __('Sign In') }}</button>

</form>
@endsection
