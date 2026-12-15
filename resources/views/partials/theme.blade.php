@php
    $appearance = app(\App\Modules\Settings\Support\Appearance::class);
    $accentColor = $appearance->accentColor();
@endphp
<style>
    /* ============================================================
       WedFlow · Material Design 3 UI kit
       Token warna, bentuk, elevasi, dan komponen dasar yang dipakai
       ulang oleh layout, dashboard, panduan, presentasi, dan laporan.
       Semua warna solid — tanpa gradient.
       ============================================================ */
    :root {
        --crm-accent: {{ $accentColor }};

        /* --- Peran warna MD3 --- */
        --md-primary: var(--crm-accent);
        --md-on-primary: #ffffff;
        --md-primary-container: color-mix(in srgb, var(--crm-accent) 13%, #ffffff);
        --md-on-primary-container: color-mix(in srgb, var(--crm-accent) 78%, #000000);
        --md-primary-soft: var(--md-primary-container);

        --md-secondary: #4b5563;
        --md-on-secondary: #ffffff;
        --md-secondary-container: #e5eaf2;
        --md-on-secondary-container: #374151;

        --md-success: #16a34a;
        --md-on-success: #ffffff;
        --md-success-container: #e4f8ec;
        --md-on-success-container: #116634;

        --md-warning: #d97706;
        --md-warning-container: #fdf1e0;
        --md-on-warning-container: #8a4a05;

        --md-danger: #dc2626;
        --md-danger-container: #fdeaea;
        --md-on-danger-container: #991b1b;

        --md-info: #0284c7;
        --md-info-container: #e3f4fd;
        --md-on-info-container: #075985;

        /* Alias lama (dipakai presentasi/laporan) */
        --md-success-soft: var(--md-success-container);
        --md-warning-soft: var(--md-warning-container);
        --md-danger-soft: var(--md-danger-container);
        --md-info-soft: var(--md-info-container);

        --md-surface: #ffffff;
        --md-surface-container-lowest: #ffffff;
        --md-surface-container-low: #f8fafc;
        --md-surface-2: var(--md-surface-container-low);
        --md-surface-container: #f2f5fa;
        --md-surface-3: #eaf0f7;
        --md-surface-container-high: #e9eef6;
        --md-surface-container-highest: #e1e8f2;

        --md-on-surface: #191c22;
        --md-on-surface-variant: #5a6373;
        --md-outline: #e0e6ef;
        --md-outline-strong: #c5cedb;

        /* --- Bentuk (MD3 shape scale) --- */
        --md-radius-xs: 8px;
        --md-radius-sm: 12px;
        --md-radius: 16px;
        --md-radius-lg: 20px;
        --md-radius-xl: 28px;
        --md-radius-full: 999px;

        /* --- Elevasi --- */
        --md-elev-1: 0 1px 2px rgba(16, 24, 40, .05);
        --md-elev-2: 0 4px 12px rgba(16, 24, 40, .08);
        --md-elev-3: 0 14px 34px rgba(16, 24, 40, .14);
    }

    {!! $appearance->accentCss() !!}

    * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
    *, *::before, *::after { box-sizing: border-box; }

    body {
        background: var(--md-surface-container);
        color: var(--md-on-surface);
        font-family: "Roboto", "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        font-size: .9375rem;
        line-height: 1.5;
    }

    h1, h2, h3, h4, h5, h6 { color: var(--md-on-surface); letter-spacing: -.01em; }
    .text-muted { color: var(--md-on-surface-variant) !important; }

    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-thumb { background: #cbd4e1; border-radius: 999px; border: 3px solid transparent; background-clip: content-box; }
    ::-webkit-scrollbar-thumb:hover { background: #aab6c7; background-clip: content-box; }
    ::-webkit-scrollbar-track { background: transparent; }

    :focus-visible { outline: 2px solid var(--crm-accent); outline-offset: 2px; }

    .gap-1 { gap: .25rem; }
    .gap-2 { gap: .5rem; }
    .gap-3 { gap: .75rem; }
    .gap-4 { gap: 1rem; }

    /* ------------------------------------------------------ Tombol */
    .btn {
        border-radius: var(--md-radius-full);
        font-weight: 600;
        font-size: .875rem;
        letter-spacing: .01em;
        padding: .5rem 1.05rem;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        position: relative;
        overflow: hidden;
        transition: background-color .15s ease, box-shadow .15s ease, border-color .15s ease, color .15s ease;
    }
    .btn:active { transform: translateY(1px); }
    .btn:focus { box-shadow: none; }
    .btn-sm { border-radius: var(--md-radius-full); padding: .3rem .8rem; min-height: 32px; font-size: .8rem; }
    .btn-lg { border-radius: var(--md-radius-full); padding: .7rem 1.4rem; min-height: 48px; font-size: .95rem; }
    .btn-block { width: 100%; }

    .btn-primary {
        background-color: var(--crm-accent);
        border-color: var(--crm-accent);
        color: #fff;
        box-shadow: 0 1px 2px rgba(16, 24, 40, .12);
    }
    .btn-primary:hover, .btn-primary:focus, .btn-primary:active, .btn-primary:not(:disabled):not(.disabled):active {
        background-color: color-mix(in srgb, var(--crm-accent) 86%, #000000);
        border-color: color-mix(in srgb, var(--crm-accent) 86%, #000000);
        color: #fff;
        box-shadow: 0 2px 6px rgba(16, 24, 40, .16);
    }
    .btn-outline-primary {
        color: var(--crm-accent);
        border: 1px solid var(--md-outline-strong);
        background: var(--md-surface);
    }
    .btn-outline-primary:hover, .btn-outline-primary:focus {
        background: var(--md-primary-container);
        color: var(--md-on-primary-container);
        border-color: color-mix(in srgb, var(--crm-accent) 30%, #ffffff);
    }
    .btn-light {
        background: var(--md-surface-container);
        border: 1px solid transparent;
        color: var(--md-on-surface);
    }
    .btn-light:hover, .btn-light:focus {
        background: var(--md-surface-container-high);
        border-color: transparent;
        color: var(--md-on-surface);
    }
    .btn-secondary { background: var(--md-secondary); border-color: var(--md-secondary); color: #fff; }
    .btn-secondary:hover, .btn-secondary:focus { background: #3b4453; border-color: #3b4453; color: #fff; }
    .btn-danger { background: var(--md-danger); border-color: var(--md-danger); color: #fff; }
    .btn-danger:hover, .btn-danger:focus { background: #b91c1c; border-color: #b91c1c; color: #fff; }
    .btn-success { background: var(--md-success); border-color: var(--md-success); color: #fff; }
    .btn-icon { width: 40px; min-width: 40px; height: 40px; min-height: 40px; padding: 0; border-radius: 50%; }

    /* --------------------------------------------------------- Form */
    .form-control, .custom-select, .custom-select-sm {
        border-radius: var(--md-radius-sm);
        border: 1px solid var(--md-outline-strong);
        min-height: 44px;
        background-color: var(--md-surface);
        color: var(--md-on-surface);
        font-size: .9rem;
        transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }
    .form-control:focus, .custom-select:focus {
        border-color: var(--crm-accent);
        background-color: var(--md-surface);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--crm-accent) 16%, transparent);
    }
    .form-control::placeholder { color: #98a2b3; }
    .form-control:disabled, .form-control[readonly] { background: var(--md-surface-container); }
    label { font-weight: 600; color: #3c4556; font-size: .84rem; }
    .input-group-text {
        border-radius: var(--md-radius-sm);
        border-color: var(--md-outline-strong);
        background: var(--md-surface-container);
        color: var(--md-on-surface-variant);
    }
    .custom-control-input:checked ~ .custom-control-label::before { background-color: var(--crm-accent); border-color: var(--crm-accent); }
    .custom-checkbox .custom-control-label::before { border-radius: 5px; }
    .custom-switch .custom-control-input:checked ~ .custom-control-label::after { background-color: #fff; }

    /* --------------------------------------------------------- Kartu */
    .card {
        border: 1px solid var(--md-outline);
        border-radius: var(--md-radius);
        box-shadow: var(--md-elev-1);
        background: var(--md-surface);
        overflow: hidden;
    }
    .card-header {
        background: transparent;
        border-bottom: 1px solid var(--md-outline);
        padding: .95rem 1.15rem;
        font-weight: 700;
    }
    .card-body { padding: 1.15rem; }
    .card-footer { background: var(--md-surface-container-low); border-top: 1px solid var(--md-outline); }

    .md-card {
        background: var(--md-surface);
        border: 1px solid var(--md-outline);
        border-radius: var(--md-radius);
        box-shadow: var(--md-elev-1);
        height: 100%;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .md-card__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .95rem 1.15rem;
        border-bottom: 1px solid var(--md-outline);
    }
    .md-card__heading { display: flex; align-items: center; gap: .65rem; min-width: 0; }
    .md-card__icon {
        width: 36px; height: 36px; flex: 0 0 36px;
        border-radius: var(--md-radius-sm);
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--md-primary-container);
        color: var(--md-on-primary-container);
        font-size: .9rem;
    }
    .md-card__title { font-size: .94rem; font-weight: 700; margin: 0; line-height: 1.3; }
    .md-card__subtitle { font-size: .75rem; color: var(--md-on-surface-variant); margin: .1rem 0 0; }
    .md-card__actions { display: flex; align-items: center; gap: .35rem; flex-shrink: 0; }
    .md-card__body { padding: 1.1rem 1.15rem; flex: 1 1 auto; min-height: 0; }
    .md-card__body--flush { padding: 0; }
    .md-card--hover { transition: box-shadow .18s ease; }
    .md-card--hover:hover { box-shadow: var(--md-elev-2); }

    /* --------------------------------------------------------- Lencana */
    .badge {
        border-radius: var(--md-radius-full);
        font-weight: 600;
        font-size: .72rem;
        letter-spacing: .01em;
        padding: .38em .7em;
    }
    .badge-primary { background: var(--md-primary-container); color: var(--md-on-primary-container); }
    .badge-info { background: var(--md-info-container); color: var(--md-on-info-container); }
    .badge-success { background: var(--md-success-container); color: var(--md-on-success-container); }
    .badge-warning { background: var(--md-warning-container); color: var(--md-on-warning-container); }
    .badge-danger { background: var(--md-danger-container); color: var(--md-on-danger-container); }
    .badge-secondary { background: var(--md-surface-container-highest); color: #475569; }
    .badge-light { background: #f1f5f9; color: #334155; }
    .badge-status { font-size: .72em; }

    .md-chip {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .22rem .6rem;
        border-radius: var(--md-radius-full);
        font-size: .73rem;
        font-weight: 700;
        background: var(--md-surface-container-high);
        color: var(--md-on-surface-variant);
        white-space: nowrap;
    }
    .md-chip--up { background: var(--md-success-container); color: var(--md-on-success-container); }
    .md-chip--down { background: var(--md-danger-container); color: var(--md-on-danger-container); }
    .md-chip--primary { background: var(--md-primary-container); color: var(--md-on-primary-container); }

    /* ---------------------------------------------------------- Tabel */
    .table { color: var(--md-on-surface); margin-bottom: 0; }
    .table thead th {
        border-top: 0;
        border-bottom: 1px solid var(--md-outline);
        background: var(--md-surface-container-low);
        color: #6b7280;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        padding: .65rem .95rem;
        white-space: nowrap;
    }
    .table td, .table th {
        border-top: 1px solid var(--md-outline);
        padding: .72rem .95rem;
        vertical-align: middle;
    }
    .table tbody tr:first-child td { border-top: 0; }
    .table-hover tbody tr { transition: background-color .15s ease; }
    .table-hover tbody tr:hover { background-color: var(--md-surface-container-low); }
    .table-striped tbody tr:nth-of-type(odd) { background-color: var(--md-surface-container-low); }
    .table td a { color: var(--md-on-surface); font-weight: 600; }
    .table td a:hover { color: var(--crm-accent); text-decoration: none; }

    .md-progress {
        height: 8px;
        border-radius: var(--md-radius-full);
        background: var(--md-surface-container-high);
        overflow: hidden;
    }
    .md-progress__bar { display: block; height: 100%; border-radius: var(--md-radius-full); background: var(--crm-accent); transition: width .5s ease; }
    .md-progress__bar--green { background: var(--md-success); }
    .md-progress__bar--orange { background: var(--md-warning); }
    .md-progress__bar--red { background: var(--md-danger); }
    .md-progress__bar--info { background: var(--md-info); }

    /* -------------------------------------------------------- Lain-lain */
    .alert { border: 0; border-radius: var(--md-radius-sm); font-size: .88rem; }
    .alert-danger { background: var(--md-danger-container); color: var(--md-on-danger-container); }
    .alert-success { background: var(--md-success-container); color: var(--md-on-success-container); }
    .alert-warning { background: var(--md-warning-container); color: var(--md-on-warning-container); }
    .alert-info { background: var(--md-info-container); color: var(--md-on-info-container); }

    .modal-content { border: 0; border-radius: var(--md-radius-xl); box-shadow: var(--md-elev-3); }
    .modal-header { border-bottom: 1px solid var(--md-outline); padding: 1.1rem 1.4rem; }
    .modal-footer { border-top: 1px solid var(--md-outline); padding: .9rem 1.4rem; }
    .modal-title { font-weight: 700; font-size: 1.05rem; }
    .modal-body { padding: 1.2rem 1.4rem; }

    .nav-tabs { border-bottom: 0; gap: .3rem; flex-wrap: wrap; }
    .nav-tabs .nav-link {
        border: 0;
        border-radius: var(--md-radius-full);
        color: var(--md-on-surface-variant);
        font-weight: 600;
        font-size: .86rem;
        padding: .5rem 1rem;
    }
    .nav-tabs .nav-link:hover { background: var(--md-surface-container); color: var(--md-on-surface); }
    .nav-tabs .nav-link.active {
        background: var(--md-primary-container);
        color: var(--md-on-primary-container);
    }

    .dropdown-menu {
        border: 1px solid var(--md-outline);
        border-radius: var(--md-radius);
        box-shadow: var(--md-elev-2);
        padding: .4rem;
        font-size: .87rem;
    }
    .dropdown-item { border-radius: var(--md-radius-xs); padding: .5rem .7rem; }
    .dropdown-item:hover, .dropdown-item:focus { background: var(--md-surface-container); color: var(--md-on-surface); }
    .dropdown-header { font-size: .74rem; color: var(--md-on-surface-variant); text-transform: uppercase; letter-spacing: .04em; }

    .page-link { border: 0; border-radius: var(--md-radius-xs) !important; margin: 0 2px; color: var(--md-on-surface-variant); }
    .page-item.active .page-link { background: var(--crm-accent); border-color: var(--crm-accent); color: #fff; }
    .list-group-item { border-color: var(--md-outline); }

    .md-eyebrow {
        text-transform: uppercase;
        letter-spacing: .1em;
        font-size: .7rem;
        font-weight: 700;
        color: var(--md-on-surface-variant);
    }
    .md-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: var(--md-primary-container);
        color: var(--md-on-primary-container);
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .85rem;
        flex: 0 0 38px;
        text-transform: uppercase;
    }
    .md-logo {
        width: 34px; height: 34px; flex: 0 0 34px;
        border-radius: var(--md-radius-sm);
        display: inline-flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 800; font-size: 1rem;
        background: var(--crm-accent);
    }
    .md-empty { text-align: center; color: var(--md-on-surface-variant); padding: 2rem 1rem; font-size: .87rem; }
    .md-empty i { display: block; font-size: 1.6rem; margin-bottom: .5rem; opacity: .5; }
    .md-divider { height: 1px; background: var(--md-outline); margin: .85rem 0; }
    .md-scroll-x { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* --------------------------------------------------- Efek ripple */
    .btn, .nav-sidebar .nav-link, .md-quick, .md-tab, .bottom-nav__item, .md-stat, .bottom-more__item { position: relative; overflow: hidden; }
    .md-ripple {
        position: absolute;
        border-radius: 50%;
        background: currentColor;
        opacity: .2;
        transform: scale(0);
        pointer-events: none;
        animation: mdRipple .55s ease-out forwards;
    }
    @keyframes mdRipple {
        to { transform: scale(1); opacity: 0; }
    }

    /* ------------------------------------------------------ Animasi */
    @keyframes crmFadeUp {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .md-animate { animation: crmFadeUp .35s ease-out both; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }

    /* -------------------------------------------------------- Cetak */
    @media print {
        .no-print { display: none !important; }
        body { background: #fff !important; }
        a { color: inherit !important; text-decoration: none !important; }
    }
</style>
