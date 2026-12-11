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
    <link rel="stylesheet" href="{{ asset('template/plugins/sweetalert2/sweetalert2.min.css') }}">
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

        {{-- Bento grid (dashboard) --}}
        .bento-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 1rem; }
        .bento-grid > * { grid-column: span 12; }
        .bento-card { border: 0; border-radius: .9rem; box-shadow: 0 .125rem .35rem rgba(0, 0, 0, .06); height: 100%; }
        .bento-card .card-header { background: transparent; border-bottom: 1px solid rgba(0, 0, 0, .06); font-weight: 600; }
        .bento-kpi .kpi-icon { width: 2.75rem; height: 2.75rem; border-radius: .75rem; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .bento-kpi .kpi-value { font-size: 1.35rem; font-weight: 700; line-height: 1.2; }
        @media (min-width: 576px) {
            .bento-grid > .b-sm-6 { grid-column: span 6; }
        }
        @media (min-width: 768px) {
            .bento-grid > .b-md-3 { grid-column: span 3; }
            .bento-grid > .b-md-4 { grid-column: span 4; }
            .bento-grid > .b-md-5 { grid-column: span 5; }
            .bento-grid > .b-md-6 { grid-column: span 6; }
            .bento-grid > .b-md-7 { grid-column: span 7; }
            .bento-grid > .b-md-8 { grid-column: span 8; }
            .bento-grid > .b-md-9 { grid-column: span 9; }
        }
        @media (min-width: 992px) {
            .bento-grid > .b-lg-3 { grid-column: span 3; }
            .bento-grid > .b-lg-4 { grid-column: span 4; }
            .bento-grid > .b-lg-5 { grid-column: span 5; }
            .bento-grid > .b-lg-6 { grid-column: span 6; }
            .bento-grid > .b-lg-7 { grid-column: span 7; }
            .bento-grid > .b-lg-8 { grid-column: span 8; }
        }
        .chart-box { position: relative; height: 240px; }
        .chart-box.chart-sm { height: 210px; }

        {{-- Animasi transisi halus (dihormati prefers-reduced-motion) --}}
        @keyframes crm-fade-up {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .app-main > * { animation: crm-fade-up .35s ease-out both; }
        .app-main > *:nth-child(2) { animation-delay: .04s; }
        .app-main > *:nth-child(3) { animation-delay: .08s; }
        .app-main > *:nth-child(4) { animation-delay: .12s; }
        .card { transition: box-shadow .2s ease, transform .2s ease; }
        .card-animate:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, .09); }
        .table-hover tbody tr { transition: background-color .15s ease; }
        .nav-sidebar .nav-link { transition: background-color .15s ease, color .15s ease, padding-left .15s ease; }
        .btn { transition: background-color .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease; }
        .swal2-popup { border-radius: .9rem !important; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('partials.navbar')

    @include('partials.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @php($swalFlash = [])
        @if (session('success'))
            @php($swalFlash[] = ['icon' => 'success', 'title' => session('success')])
        @endif
        @if (session('error'))
            @php($swalFlash[] = ['icon' => 'error', 'title' => session('error')])
        @endif
        @if ($swalFlash !== [])
            <div id="flash-data" class="d-none" data-flash="{{ json_encode($swalFlash) }}"></div>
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

{{-- Vendor JS: data-turbo-eval="false" agar tidak dievaluasi ulang tiap navigasi Turbo --}}
<script src="{{ asset('template/plugins/jquery/jquery.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/overlay-scrollbars/js/jquery.overlayScrollbars.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/dist/js/adminlte.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/sweetalert2/sweetalert2.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/chartjs/chart.umd.min.js') }}" data-turbo-eval="false"></script>

<script>
    (function () {
        'use strict';

        var SIDEBAR_KEY = 'wedd_sidebar_state';

        /* ---- state sidebar: buka/tutup bertahan antar halaman (SPA) ---- */
        function applySidebarState() {
            try {
                if (localStorage.getItem(SIDEBAR_KEY) === 'collapsed') {
                    document.body.classList.add('sidebar-collapse');
                }
            } catch (e) { /* storage tidak tersedia */ }
        }

        function rememberSidebarState() {
            try {
                localStorage.setItem(
                    SIDEBAR_KEY,
                    document.body.classList.contains('sidebar-collapse') ? 'collapsed' : 'open'
                );
            } catch (e) { /* storage tidak tersedia */ }
        }

        applySidebarState();

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-widget="pushmenu"]');
            if (trigger) {
                window.setTimeout(rememberSidebarState, 50);
            }
        }, true);

        /* ---- SweetAlert2: konfirmasi form (data-confirm) ---- */
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!(form instanceof HTMLFormElement)) return;

            var message = form.getAttribute('data-confirm');
            if (!message || form.getAttribute('data-confirm-accepted') === '1') return;

            event.preventDefault();

            window.Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.setAttribute('data-confirm-accepted', '1');
                    form.requestSubmit();
                }
            });
        }, true);

        /* ---- SweetAlert2: pesan flash sukses/gagal ---- */
        function showFlashMessages() {
            var flash = document.getElementById('flash-data');
            if (!flash || !window.Swal) return;

            var items;
            try {
                items = JSON.parse(flash.getAttribute('data-flash'));
            } catch (e) {
                return;
            }

            (items || []).forEach(function (item) {
                window.Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: item.icon,
                    title: item.title,
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true
                });
            });
        }

        showFlashMessages();
        document.addEventListener('turbo:load', showFlashMessages);
    })();
</script>
@stack('scripts')
</body>
</html>
