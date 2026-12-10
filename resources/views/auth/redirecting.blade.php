<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Redirecting') }} - {{ config('app.name', 'Kasimbagu') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        body { min-height:100vh; background:#f4f6f9; }
        .redirect-card { width:100%; max-width:420px; border-top:3px solid #007bff; }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="card redirect-card">
        <div class="card-body text-center p-4">
            <div class="text-primary mb-3"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            <h1 class="h5">{{ __('Signing you in') }}</h1>
            <p class="text-muted mb-0">{{ __('Please wait while we redirect you.') }}</p>
        </div>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = @json($to);
        }, 700);
    </script>
</body>
</html>
