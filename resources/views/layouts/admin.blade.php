<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin | Kasimbagu')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayScrollbars@1.13.3/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4@5/bootstrap-4.min.css">
    <style>
        :root {
            --admin-primary:#176b52; --admin-primary-dark:#125640; --admin-ink:#24332f;
            --admin-muted:#6c7b76; --admin-border:#e2e9e6; --admin-canvas:#f4f7f6;
            --admin-radius:.45rem; --admin-shadow:0 2px 8px rgba(30,54,45,.045);
        }
        body, .content-wrapper { color:var(--admin-ink); background:var(--admin-canvas); }
        .brand-link { display:flex; align-items:center; gap:.65rem; min-height:57px; }
        .brand-link img { width:30px; height:30px; object-fit:contain; }
        .brand-link .brand-text { font-weight:600; }
        .main-sidebar .nav-sidebar .nav-link p { font-size:.92rem; margin-bottom:0; }
        .content-wrapper { min-height:calc(100vh - 57px) !important; }
        .content-header { padding:1.15rem 0 .5rem; }
        .content-header h1 { color:var(--admin-ink); font-size:1.45rem; font-weight:600; }
        .content > .container-fluid { padding-bottom:1.5rem; }
        .main-footer { padding:.75rem 1.25rem; }
        .navbar-white { border-bottom:1px solid var(--admin-border); }
        .main-header { min-height:57px; }
        .main-header > .navbar-nav { flex-direction:row; }
        .main-header .navbar-nav .nav-item { min-width:0; }
        .main-header .navbar-nav.ml-auto { margin-left:auto !important; }
        .main-header > .navbar-nav.ml-auto { margin-left:auto !important; }
        .main-header .navbar-nav .nav-link { white-space:nowrap; }
        .main-header .nav-item.dropdown { position:relative; }
        .admin-account-toggle { display:flex; align-items:center; gap:.65rem; padding:.35rem .55rem !important; border-radius:.4rem; color:var(--admin-ink) !important; }
        .admin-account-toggle::after { margin-left:.35rem; }
        .admin-account-toggle:hover, .admin-account-toggle[aria-expanded="true"] { background:#f3f7f5; }
        .admin-account-avatar { width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; flex:0 0 34px; border-radius:50%; background:#e5f0eb; color:var(--admin-primary); font-size:.88rem; font-weight:700; }
        .admin-account-copy { display:flex; flex-direction:column; align-items:flex-start; line-height:1.2; }
        .admin-account-name { display:block; max-width:180px; overflow:hidden; color:var(--admin-ink); font-size:.82rem; font-weight:600; text-overflow:ellipsis; white-space:nowrap; }
        .admin-account-role { margin-top:.18rem; color:var(--admin-muted); font-size:.68rem; }
        .admin-account-menu { min-width:245px; padding:.45rem; border:1px solid var(--admin-border); border-radius:.5rem; box-shadow:0 10px 28px rgba(30,54,45,.13); }
        .main-header .admin-account-menu { top:100%; right:0; left:auto; margin-top:.25rem; }
        .admin-account-menu .dropdown-header { padding:.75rem .8rem; white-space:normal; }
        .admin-account-menu .dropdown-item { padding:.55rem .8rem; border-radius:.3rem; color:#45564f; font-size:.85rem; }
        .admin-account-menu .dropdown-item i { width:1.2rem; margin-right:.45rem; color:#7c8b85; text-align:center; }
        .admin-account-menu .dropdown-item:hover, .admin-account-menu .dropdown-item:focus { background:#f3f7f5; color:var(--admin-primary); }
        .admin-account-menu .dropdown-item.text-danger i { color:inherit; }
        .admin-settings-profile { display:flex; align-items:center; gap:.85rem; }
        .admin-settings-avatar { width:52px; height:52px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; background:#e5f0eb; color:var(--admin-primary); font-size:1.1rem; font-weight:700; }
        .admin-settings-details > div { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; padding:.8rem 0; border-bottom:1px solid #edf1ef; }
        .admin-settings-details > div:first-child { padding-top:0; }
        .admin-settings-details > div:last-child { padding-bottom:0; border-bottom:0; }
        .admin-settings-details dt { margin:0; color:var(--admin-muted); font-size:.8rem; font-weight:500; }
        .admin-settings-details dd { margin:0; color:var(--admin-ink); font-size:.82rem; font-weight:600; text-align:right; }
        .admin-settings-note { display:flex; align-items:flex-start; gap:.75rem; padding:1rem; border:1px solid #dce9e2; border-radius:var(--admin-radius); background:#f7faf8; color:var(--admin-muted); font-size:.8rem; line-height:1.5; }
        .admin-settings-note > i { margin-top:.15rem; color:var(--admin-primary); }
        .admin-settings-note strong { display:block; margin-bottom:.25rem; color:var(--admin-ink); }
        .admin-page-heading { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin:0 0 1.25rem; }
        .admin-page-heading > p { max-width:60rem; }
        .admin-page-heading .btn { flex-shrink:0; }
        .admin-card, .data-table, .data-table-container, .dashboard-panel-card {
            background:#fff; border:1px solid var(--admin-border); border-radius:var(--admin-radius);
            box-shadow:var(--admin-shadow); overflow:hidden;
        }
        .card.admin-card { margin-bottom:1.25rem; }
        .admin-card > .card-header, .admin-card > .card-footer { background:#fff; border-color:var(--admin-border); }
        .admin-card > .card-header { padding:.9rem 1.1rem; }
        .admin-card > .card-body { padding:1.1rem; }
        .card > .card-header + .card-body { padding:1.1rem; }
        .admin-page-heading .d-flex { flex-wrap:wrap; }
        .admin-page-heading > .d-flex { gap:.5rem; }
        .admin-page-heading a, .admin-page-heading button { max-width:100%; }
        .data-table .table, .data-table-container .table { margin-bottom:0; }
        .data-table .table thead th, .data-table-container .table thead th {
            border-top:0; background:#f8faf9; color:#63716c; font-size:.75rem;
            font-weight:600; text-transform:uppercase; letter-spacing:.035em;
        }
        .data-table .table td,.data-table .table th,.admin-data-table td,.admin-data-table th { vertical-align:middle; }
        .admin-data-table thead th { white-space:nowrap; background:#f8faf9; color:#63716c; font-size:.75rem; text-transform:uppercase; letter-spacing:.035em; }
        .admin-data-table tbody tr { min-height:3.5rem; }
        .admin-row-title { color:var(--admin-ink); font-weight:600; }
        .admin-row-title:hover { color:var(--admin-primary); }
        .admin-code { color:#52635d; font-size:.78rem; white-space:nowrap; }
        .admin-category-badge { border:1px solid var(--admin-border); color:#53645e; font-weight:500; }
        .admin-status-badge { font-size:.74rem; font-weight:600; padding:.35em .55em; }
        .admin-row-actions .btn { min-width:2rem; }
        .admin-row-actions .spinner-border { width:.85rem; height:.85rem; border-width:.12em; }
        .admin-filter-bar { border-bottom:1px solid var(--admin-border); }
        .admin-filter-bar label { color:#45564f; font-size:.8rem; font-weight:600; margin-bottom:.35rem; }
        .admin-filter-bar .form-control { min-width:0; }
        .admin-search-control { max-width:360px; }
        .admin-empty-state { padding:2.25rem 1rem; text-align:center; color:var(--admin-muted); }
        .admin-empty-state > i { display:block; margin-bottom:.75rem; color:#a7b4af; font-size:1.7rem; }
        .admin-empty-state h4 { color:var(--admin-ink); font-size:1rem; font-weight:600; margin-bottom:.35rem; }
        .admin-empty-state p { margin-bottom:.85rem; }
        .admin-stats-row { margin-bottom:.25rem; }
        .admin-stat-box { min-height:112px; border:0; border-radius:var(--admin-radius); box-shadow:var(--admin-shadow); }
        .admin-stat-box .inner { padding:1rem 1.1rem; }
        .admin-stat-box .inner h3 { font-size:1.85rem; font-weight:600; }
        .admin-stat-box .inner p { font-size:.88rem; margin-bottom:0; }
        .admin-stat-box .icon { top:.75rem; right:.85rem; font-size:2.5rem; opacity:.2; }
        .dashboard-kpi { min-height:132px; transition:transform .2s ease, box-shadow .2s ease; animation:dashboard-rise .45s ease both; }
        .dashboard-kpi:nth-child(2) { animation-delay:.06s; }
        .dashboard-kpi:nth-child(3) { animation-delay:.12s; }
        .dashboard-kpi:nth-child(4) { animation-delay:.18s; }
        .dashboard-kpi:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(30,54,45,.09); }
        .dashboard-kpi .small-box { overflow:hidden; }
        .dashboard-kpi .small-box-footer { padding:.55rem 1rem; text-align:left; background:rgba(0,0,0,.08); color:rgba(255,255,255,.94); font-size:.78rem; }
        .dashboard-kpi .small-box-footer:hover { background:rgba(0,0,0,.14); color:#fff; }
        .dashboard-kpi .icon { opacity:.22; transition:transform .25s ease, opacity .25s ease; }
        .dashboard-kpi:hover .icon { opacity:.3; transform:scale(1.08); }
        .dashboard-chart-card { min-height:340px; }
        .dashboard-chart-card .card-body { height:280px; }
        .dashboard-chart-card canvas { width:100% !important; height:100% !important; }
        .dashboard-chart-legend { display:flex; flex-wrap:wrap; gap:1rem; color:var(--admin-muted); font-size:.78rem; }
        .dashboard-chart-legend span { display:inline-flex; align-items:center; gap:.4rem; }
        .dashboard-chart-legend i { width:.55rem; height:.55rem; border-radius:50%; display:inline-block; }
        @keyframes dashboard-rise { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
        .admin-color-input { height:2.4rem; padding:.25rem; }
        .admin-record-actions { display:flex; align-items:center; flex-wrap:wrap; gap:.5rem; }
        .admin-record-actions form { margin:0; }
        .admin-record-actions .btn { white-space:nowrap; }
        .admin-option-list { border:1px solid var(--admin-border); border-radius:.35rem; padding:.85rem; }
        .admin-image-upload { padding:.9rem; border:1px dashed #b9c9c2; border-radius:var(--admin-radius); background:#fafcfb; }
        .admin-image-upload .form-control-file { max-width:100%; }
        .admin-image-preview img { display:block; width:100%; max-height:240px; object-fit:cover; border:1px solid var(--admin-border); background:#fff; }
        .form-group label { color:#45564f; font-size:.86rem; font-weight:600; }
        .form-control { border-color:#d6dfdb; }
        .form-control:focus { border-color:#77a995; box-shadow:0 0 0 .15rem rgba(23,107,82,.12); }
        .btn { border-radius:.3rem; transition:background-color .15s ease, border-color .15s ease, box-shadow .15s ease; }
        .btn-primary { background-color:var(--admin-primary); border-color:var(--admin-primary); }
        .btn-primary:hover, .btn-primary:focus { background-color:var(--admin-primary-dark); border-color:var(--admin-primary-dark); }
        .btn:focus, a:focus, input:focus, select:focus, textarea:focus { outline-offset:2px; }
        .pagination { margin-bottom:0; }
        .data-table-header { padding:1rem; border-bottom:1px solid var(--admin-border); background:#fff; }
        .data-table-footer { padding:1rem; border-top:1px solid var(--admin-border); }
        .admin-loading { min-height:160px; opacity:.58; pointer-events:none; }
        .admin-loading { position:relative; }
        .admin-async-form.is-loading { opacity:.65; pointer-events:none; }
        .admin-async-form.is-loading .btn { min-width:2rem; }
        .admin-loading:after {
            content:""; position:absolute; z-index:2; top:1rem; right:1rem; width:1.5rem; height:1.5rem;
            border:2px solid #d6e2dd; border-top-color:var(--admin-primary); border-radius:50%;
            animation:admin-spin .7s linear infinite;
        }
        @keyframes admin-spin { to { transform:rotate(360deg); } }
        .table-loading-overlay {
            position:absolute; inset:0; z-index:3; display:flex; align-items:center; justify-content:center;
            background:rgba(255,255,255,.74); color:var(--admin-primary); font-size:.85rem; font-weight:600;
        }
        .table-loading-overlay .spinner-border { margin-right:.5rem; }
        .admin-toast { border-radius:.4rem; box-shadow:0 8px 24px rgba(30,54,45,.16); }
        .swal2-popup { border-radius:.55rem !important; }
        .swal2-styled.swal2-confirm { background-color:var(--admin-primary) !important; }
        .swal2-styled.swal2-cancel { background:#e9eeeb !important; color:#35433e !important; }
        .swal2-timer-progress-bar { background:var(--admin-primary) !important; }
        @media(max-width:767.98px) {
            .content-header h1 { font-size:1.25rem; }
            .admin-page-heading { align-items:flex-start; flex-direction:column; }
            .admin-page-heading .btn { align-self:stretch; }
            .admin-page-heading .admin-search-control { width:100%; max-width:none; }
            .admin-filter-bar .form-group { margin-bottom:.75rem !important; }
            .admin-stats-row .col-sm-6 { margin-bottom:.5rem; }
            .admin-card > .card-body { padding:.85rem; }
            .dashboard-chart-card { min-height:300px; }
            .dashboard-chart-card .card-body { height:240px; }
            .main-footer { padding:.75rem 1rem; }
            .admin-account-toggle { gap:.35rem; padding:.3rem !important; }
            .admin-account-avatar { width:32px; height:32px; flex-basis:32px; }
            .admin-account-menu { right:0; left:auto; }
            .admin-data-table { min-width:720px; }
            .admin-table-range { float:none !important; padding:0 0 .75rem !important; }
            .admin-table-range + .float-right { float:none !important; }
            .card-footer .pagination { flex-wrap:wrap; }
        }
        @media(prefers-reduced-motion:reduce) {
            .dashboard-kpi { animation:none !important; }
        }
        @media(prefers-reduced-motion:reduce) {
            *, *::before, *::after { animation-duration:.01ms !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            @php
                $adminUser = auth()->user();
                $adminName = trim(($adminUser->first_name ?? '') . ' ' . ($adminUser->last_name ?? ''));
                $adminName = $adminName !== '' ? $adminName : $adminUser->email;
                $adminInitials = collect(preg_split('/\s+/', $adminName))->filter()->take(2)->map(function ($part) {
                    return mb_strtoupper(mb_substr($part, 0, 1));
                })->implode('');
            @endphp
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle admin-account-toggle" href="#" id="adminAccountMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Account menu for {{ $adminName }}">
                    <span class="admin-account-avatar" aria-hidden="true">{{ $adminInitials }}</span>
                    <span class="admin-account-copy d-none d-sm-flex">
                        <span class="admin-account-name">{{ $adminName }}</span>
                        <span class="admin-account-role">{{ ucfirst($adminUser->role ?? 'admin') }}</span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right admin-account-menu" aria-labelledby="adminAccountMenu">
                    <h6 class="dropdown-header">
                        <span class="d-block font-weight-bold text-dark">{{ $adminName }}</span>
                        <span class="d-block text-muted small mt-1">{{ $adminUser->email }}</span>
                    </h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="fas fa-user-circle" aria-hidden="true"></i>My profile
                    </a>
                    <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="fas fa-sliders-h" aria-hidden="true"></i>Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>Sign out
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('logo_kasimbagu_agency-removebg-preview.png') }}" alt="Kasimbagu">
            <span class="brand-text font-weight-light">Kasimbagu Admin</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">MAIN</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-header">CONTENT & OPERATIONS</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.services') }}" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-briefcase"></i><p>Services</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.inquiries') }}" class="nav-link {{ request()->is('admin/inquiries*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-envelope"></i><p>Inquiries</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.bookings') }}" class="nav-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-check"></i><p>Travel Bookings</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.destinations') }}" class="nav-link {{ request()->is('admin/destinations*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-map-marked-alt"></i><p>Destinations</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.blogs') }}" class="nav-link {{ request()->is('admin/blogs*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-newspaper"></i><p>Blogs</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.events') }}" class="nav-link {{ request()->is('admin/events*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i><p>Events</p>
                        </a>
                    </li>
                    <li class="nav-header">PEOPLE</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i><p>Users</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsletters') }}" class="nav-link {{ request()->is('admin/newsletters*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-mail-bulk"></i><p>Newsletters</p>
                        </a>
                    </li>
                    <li class="nav-header">WEBSITE</li>
                    <li class="nav-item">
                        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="nav-link">
                            <i class="nav-icon fas fa-external-link-alt"></i><p>View Website</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 align-items-center">
                    <div class="col-12"><h1 class="m-0">@yield('page_title', 'Dashboard')</h1></div>
                </div>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    @hasSection('breadcrumb_parent')
                        <li class="breadcrumb-item"><a href="{{ route('admin.services') }}">@yield('breadcrumb_parent')</a></li>
                    @endif
                    <li class="breadcrumb-item active">@yield('page_title', 'Dashboard')</li>
                </ol>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} Kasimbagu Consultancy Agency.</strong>
        <div class="float-right d-none d-sm-inline-block"><b>Admin</b> dashboard</div>
    </footer>

    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayScrollbars@1.13.3/js/jquery.overlayScrollbars.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        customClass: { popup: 'admin-toast' }
    });

    window.AdminUI = {
        showSuccess: function (message) { return Toast.fire({ icon: 'success', title: message }); },
        showError: function (message) { return Toast.fire({ icon: 'error', title: message }); },
        showWarning: function (message) { return Toast.fire({ icon: 'warning', title: message }); },
        showInfo: function (message) { return Toast.fire({ icon: 'info', title: message }); },
        confirmAction: function (options) {
            return Swal.fire({
                icon: options.icon || 'warning',
                title: options.title || 'Are you sure?',
                text: options.text || 'This action cannot be undone.',
                showCancelButton: true,
                confirmButtonText: options.confirmButtonText || 'Confirm',
                cancelButtonText: options.cancelButtonText || 'Cancel',
                reverseButtons: true,
                focusCancel: true
            });
        },
        showLoading: function (message) {
            return Swal.fire({
                title: message || 'Please wait',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function () { Swal.showLoading(); }
            });
        },
        dismissLoading: function () { return Swal.close(); }
    };

    @if(session('success')) AdminUI.showSuccess(@json(session('success'))); @endif
    @if(session('error')) AdminUI.showError(@json(session('error'))); @endif
    @if($errors->any()) AdminUI.showError(@json($errors->first())); @endif

    function showDeleteEmptyState(container, form) {
        const tbody = container && container.querySelector('tbody');
        if (!tbody) return;
        const colspan = container.querySelector('thead tr')?.children.length || 1;
        const label = form.dataset.confirmTitle
            ? form.dataset.confirmTitle.replace(/^delete\s+/i, '').replace(/\?$/, '').toLowerCase()
            : 'records';
        const emptyLabel = form.dataset.recordLabel || label;
        tbody.innerHTML = '<tr><td colspan="' + colspan + '"><div class="admin-empty-state"><i class="fas fa-inbox" aria-hidden="true"></i><h4>No ' + emptyLabel + ' records found</h4><p>There are no records to display.</p></div></td></tr>';
    }

    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form[data-loading-form]');
        if (!form) return;
        const button = form.querySelector('[type="submit"]');
        if (button && form.checkValidity()) {
            button.disabled = true;
            button.dataset.originalHtml = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Saving...';
        }
    });

    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form.admin-async-form');
        if (!form || form.dataset.submitting === 'true') return;
        event.preventDefault();

        if (form.dataset.confirm && form.dataset.confirmed !== 'true') {
            const action = form.dataset.confirm;
            const deleting = action === 'delete-service' || action === 'delete-record';
            const activating = form.dataset.serviceActive !== '1';
            const label = form.dataset.confirmTitle
                ? form.dataset.confirmTitle.replace(/\?$/, '').toLowerCase()
                : (deleting ? 'Delete service' : 'Confirm action');
            AdminUI.confirmAction({
                title: form.dataset.confirmTitle || label + '?',
                text: form.dataset.confirmText || 'This action cannot be undone.',
                confirmButtonText: form.dataset.confirmButton || (deleting ? 'Delete service' : (activating ? 'Activate' : 'Deactivate'))
            }).then(function (result) {
                if (!result.isConfirmed) return;
                form.dataset.confirmed = 'true';
                form.requestSubmit();
            });
            return;
        }

        form.dataset.submitting = 'true';
        form.classList.add('is-loading');
        const button = form.querySelector('[type="submit"]');
        const originalButtonHtml = button ? button.innerHTML : '';
        if (button) {
            button.dataset.originalHtml = originalButtonHtml;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Saving...</span>';
        }

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            return response.json().catch(function () { return {}; }).then(function (data) {
                if (!response.ok) throw new Error(data.message || 'Unable to complete this action.');
                return data;
            });
        })
        .then(function (data) {
            if (!data.success) throw new Error(data.message || 'Unable to complete this action.');

            if (form.dataset.confirm === 'delete-service' || form.dataset.confirm === 'delete-record') {
                const row = form.closest('tr');
                const container = form.closest('#servicesTableContainer, #blogsTableContainer, #eventsTableContainer, .card');
                if (row) row.remove();
                AdminUI.showSuccess(data.message || 'Record deleted successfully.');
                if (container && (container.querySelectorAll('tbody tr').length === 0 || (container.querySelectorAll('tbody tr').length === 1 && container.querySelector('tbody tr td[colspan]')))) showDeleteEmptyState(container, form);
                const isEmpty = container && container.querySelector('tbody tr td[colspan]');
                if (isEmpty) container.querySelector('tbody tr td').colSpan = container.querySelector('thead tr')?.children.length || 1;
                if (form.dataset.confirm === 'delete-service' && container && isEmpty) {
                    setTimeout(function () { window.location.reload(); }, 450);
                }
                return;
            }

            const row = form.closest('tr');
            if (form.hasAttribute('data-toggle-subscriber')) {
                const statusCell = row && row.querySelector('td:nth-child(2)');
                if (statusCell) statusCell.innerHTML = data.is_active
                    ? '<span class="badge badge-success">Active</span>'
                    : '<span class="badge badge-secondary">Inactive</span>';
                if (button) {
                    button.disabled = false;
                    button.innerHTML = originalButtonHtml;
                    button.classList.toggle('btn-warning', !data.is_active);
                    button.classList.toggle('btn-success', data.is_active);
                    button.title = data.is_active ? 'Deactivate' : 'Activate';
                    form.dataset.serviceActive = data.is_active ? '1' : '0';
                    form.dataset.confirmTitle = data.is_active ? 'Deactivate subscriber?' : 'Activate subscriber?';
                    form.dataset.confirmButton = data.is_active ? 'Deactivate' : 'Activate';
                    form.dataset.confirmed = 'false';
                }
                AdminUI.showSuccess(data.message || 'Subscriber status updated.');
                return;
            }

            if (row && button && form.dataset.confirm === 'toggle-service') {
                const active = data.is_active;
                const statusCell = row.querySelector('td:nth-child(4)');
                if (statusCell) {
                    const featured = statusCell.querySelector('.admin-featured-badge');
                    statusCell.innerHTML = '<span class="badge ' + (active ? 'badge-success' : 'badge-secondary') + ' admin-status-badge">' + (active ? 'Active' : 'Inactive') + '</span>';
                    if (featured) statusCell.appendChild(featured);
                }
                button.classList.toggle('text-warning', active);
                button.classList.toggle('text-success', !active);
                button.title = active ? 'Deactivate service' : 'Activate service';
                button.innerHTML = '<i class="fas fa-' + (active ? 'pause' : 'play') + '"></i>';
                button.disabled = false;
                form.dataset.serviceActive = active ? '1' : '0';
                form.dataset.confirmed = 'false';
            }
            AdminUI.showSuccess(data.message || 'Changes saved.');
        })
        .catch(function (error) {
            AdminUI.showError(error.message || 'Something went wrong. Please try again.');
            form.dataset.submitting = 'false';
            form.classList.remove('is-loading');
            if (button) {
                button.disabled = false;
                button.innerHTML = originalButtonHtml || 'Save';
            }
        });
    });

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.admin-publish-toggle');
        if (!button || button.disabled) return;
        const published = button.hasAttribute('data-item-status')
            ? button.dataset.isPublished === '1'
            : button.classList.contains('btn-outline-warning');
        const itemType = button.dataset.itemType || 'item';
        AdminUI.confirmAction({
            title: (published ? 'Unpublish this ' : 'Publish this ') + itemType + '?',
            text: published ? 'It will no longer be shown on the public website.' : 'It will become visible on the public website.',
            confirmButtonText: published ? 'Unpublish' : 'Publish'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            const original = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Updating...</span>';
            fetch(button.dataset.publishUrl, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (!response.ok) throw new Error(data.message || 'Unable to update publication status.');
                    return data;
                });
            })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Unable to update publication status.');
                const statusBadge = button.closest('tr')?.querySelector('.admin-published-badge')
                    || document.querySelector('.blog-status-cell .admin-published-badge, .event-status-cell .admin-published-badge');
                if (statusBadge) {
                    statusBadge.textContent = data.is_published ? 'Published' : 'Draft';
                    statusBadge.classList.toggle('badge-success', data.is_published);
                    statusBadge.classList.toggle('badge-warning', !data.is_published);
                }
                button.classList.toggle('btn-outline-warning', data.is_published);
                button.classList.toggle('btn-outline-success', !data.is_published);
                button.title = data.is_published ? 'Unpublish' : 'Publish';
                button.setAttribute('aria-label', (data.is_published ? 'Unpublish ' : 'Publish ') + itemType);
                button.innerHTML = button.hasAttribute('data-item-status')
                    ? '<i class="fas fa-' + (data.is_published ? 'eye-slash' : 'check') + '"></i>'
                    : '<i class="bi bi-' + (data.is_published ? 'eye-slash' : 'check-lg') + '"></i>';
                if (button.hasAttribute('data-item-status')) button.dataset.isPublished = data.is_published ? '1' : '0';
                button.disabled = false;
                AdminUI.showSuccess(data.message || 'Publication status updated.');
            })
            .catch(function (error) {
                button.disabled = false;
                button.innerHTML = original;
                AdminUI.showError(error.message || 'Unable to update publication status.');
            });
        });
    });

    document.addEventListener('change', function (event) {
        const select = event.target.closest('.admin-booking-status-form select[name="status"]');
        if (!select) return;
        const form = select.form;
        const previousStatus = select.dataset.currentStatus;
        if (select.value === previousStatus) return;
        const labels = { pending: 'Pending', confirmed: 'Confirmed', cancelled: 'Cancelled' };
        AdminUI.confirmAction({
            title: 'Update booking status?',
            text: 'Change this booking from ' + (labels[previousStatus] || previousStatus) + ' to ' + (labels[select.value] || select.value) + '?',
            confirmButtonText: 'Update status'
        }).then(function (result) {
            if (!result.isConfirmed) {
                select.value = previousStatus;
                return;
            }
            const row = select.closest('tr');
            const originalStatus = previousStatus;
            select.disabled = true;
            fetch(form.dataset.statusUrl, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (!response.ok) throw new Error(data.message || 'Unable to update booking status.');
                    return data;
                });
            })
            .then(function (data) {
                if (!data.success) throw new Error(data.message || 'Unable to update booking status.');
                select.dataset.currentStatus = data.status;
                const statusCell = row && row.querySelector('.booking-status-cell');
                if (statusCell) {
                    const badges = {
                        pending: 'badge-warning',
                        confirmed: 'badge-success',
                        cancelled: 'badge-danger'
                    };
                    statusCell.innerHTML = '<span class="badge ' + badges[data.status] + '">' + (labels[data.status] || data.status) + '</span>';
                }
                AdminUI.showSuccess(data.message || 'Booking status updated.');
            })
            .catch(function (error) {
                select.value = originalStatus;
                AdminUI.showError(error.message || 'Unable to update booking status.');
            })
            .finally(function () {
                select.disabled = false;
            });
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>
