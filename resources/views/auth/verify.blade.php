@extends('layouts.auth_split')

@section('content')
<h1 class="h4 text-center mb-3">{{ __('Verify Your Email Address') }}</h1>

@if (session('resent'))
    <div class="alert alert-success" role="alert">
        {{ __('A fresh verification link has been sent to your email address.') }}
    </div>
@endif

<p class="text-muted">{{ __('Before proceeding, please check your email for a verification link.') }}</p>
<div class="mb-0">
    {{ __('If you did not receive the email') }},
    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn btn-link p-0 align-baseline">{{ __('click here to request another') }}</button>.
    </form>
</div>
@endsection
