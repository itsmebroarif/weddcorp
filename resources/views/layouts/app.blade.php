<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'WedFlow CRM') }}</title>

    {{-- AdminLTE 3 lokal (prd.md M0-02) --}}
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/overlay-scrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">
    @php($appearance = app(\App\Modules\Settings\Support\Appearance::class))
    @if ($appearance->accentCss() !== '')
        <style>{!! $appearance->accentCss() !!}</style>
    @endif

    {{-- Fallback minimal bila asset AdminLTE belum terpasang --}}
    <style>
        body { font-family: "Source Sans Pro", "Segoe UI", Arial, sans-serif; background: #f4f6f9; }
        .app-main { padding: 1.25rem; }
        .content-wrapper { min-height: calc(100vh - 57px); }
        table.table { background: #fff; }
        .kpi-card { border-left: 4px solid #007bff; }
        .kpi-card.kpi-green { border-left-color: #28a745; }
        .kpi-card.kpi-orange { border-left-color: #fd7e14; }
        .kpi-card.kpi-red { border-left-color: #dc3545; }
        .badge-status { font-size: .85em; }
        .nav-sidebar .nav-link.active { background: #007bff; color: #fff; }
        .brand-link { font-weight: 700; letter-spacing: .5px; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('partials.navbar')

    @include('partials.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger m-3" role="alert">
                <strong>Ada data yang belum valid:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="app-main">
            @yield('content')
        </div>
    </div>

    <footer class="main-footer">
        <strong>WedFlow CRM</strong> — All-in-One Wedding Organizer OS
        <div class="float-right d-none d-sm-inline-block">v3.0</div>
    </footer>
</div>

<script src="{{ asset('template/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('template/plugins/overlay-scrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('template/dist/js/adminlte.min.js') }}"></script>
@stack('scripts')
</body>
</html>
