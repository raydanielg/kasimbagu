<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') - {{ config('app.name', 'Kasimbagu') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition login-page auth-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="{{ url('/') }}">
                @if(file_exists(public_path('logo_kasimbagu_agency-removebg-preview.png')))
                    <img src="{{ asset('logo_kasimbagu_agency-removebg-preview.png') }}" alt="Kasimbagu" style="max-height:58px;max-width:210px;">
                @else
                    Kasim<span class="text-primary">bagu</span>
                @endif
            </a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                @yield('content')
            </div>
        </div>
        <p class="text-center text-muted small mt-3">&copy; {{ date('Y') }} Kasimbagu Consultancy Agency</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    @stack('scripts')
</body>
</html>
