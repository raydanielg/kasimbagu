@extends('layouts.auth_split')

@section('content')
<div class="text-center mb-4">
    <h1 class="h4 mb-1">{{ __('Confirm Password') }}</h1>
    <p class="auth-message">{{ __('Please confirm your password before continuing.') }}</p>
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="form-group">
        <label for="password">{{ __('Password') }}</label>
        <div class="input-group">
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>
        @error('password')
            <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-block">{{ __('Confirm Password') }}</button>
    @if(Route::has('password.request'))
        <a class="d-block text-center small mt-3" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
    @endif
</form>
@endsection
