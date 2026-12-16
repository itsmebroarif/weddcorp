<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="WedFlow">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'WedFlow CRM') }}</title>

    {{-- AdminLTE 3 lokal (prd.md M0-02) --}}
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/overlay-scrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">

    @include('partials.theme')

    {{-- data-turbo-track="reload": perubahan CSS ini memaksa Turbo memuat ulang halaman
         penuh, bukan memakai <style> lama dari sesi SPA yang sudah terbuka. --}}
    <style data-turbo-track="reload">
        /* ============================================================
           App shell Material 3: top app bar, navigation drawer, konten
           ============================================================ */
        html { scroll-behavior: smooth; overscroll-behavior-x: none; }
        /* Wrapper flex column: konten mengisi sisa viewport dan footer menempel
           di bawah, sehingga dasar kolom konten sejajar dengan dasar sidebar
           (fixed setinggi viewport) — tidak pincang di halaman pendek. */
        .wrapper { background: transparent; display: flex; flex-direction: column; min-height: 100vh; min-height: 100dvh; }
        .wrapper > .content-wrapper { flex: 1 0 auto; min-height: 0; }

        /* -------------------------------------------------- Top app bar */
        /* Satu sumber tinggi app bar: dipakai header fixed, offset konten,
           dan tinggi brand sidebar agar semuanya sejajar. */
        :root { --appbar-height: 60px; }
        .main-header.md-appbar {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            height: var(--appbar-height);
            padding: 0 8px 0 12px;
            background: var(--md-surface);
            border: 0;
            box-shadow: 0 1px 0 var(--md-outline);
            z-index: 1035;
            gap: .5rem;
            /* Geser header mengikuti lebar sidebar (margin-left diatur AdminLTE
               sesuai status sidebar-mini/sidebar-collapse) tetap halus. */
            transition: margin-left .25s ease, box-shadow .2s ease;
        }
        .main-header.md-appbar.is-scrolled { box-shadow: var(--md-elev-2); }
        .md-appbar__left, .md-appbar__right { display: flex; align-items: center; min-width: 0; }
        .md-appbar__left { gap: .35rem; flex: 1 1 auto; }
        .md-appbar__right { gap: .2rem; flex: 0 0 auto; margin-left: auto; }
        .md-appbar__right .dropdown { flex: 0 0 auto; }
        .md-appbar__brand { display: inline-flex; align-items: center; gap: .6rem; margin-left: .25rem; flex: 0 0 auto; min-width: 0; }
        .md-appbar__brand:hover { text-decoration: none; }
        .md-logo {
            width: 32px; height: 32px; flex: 0 0 32px;
            border-radius: var(--md-radius-sm);
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 800; font-size: .95rem;
            background: var(--crm-accent);
        }
        .md-appbar__brand-text { font-weight: 800; letter-spacing: -.01em; font-size: .98rem; color: var(--md-on-surface); white-space: nowrap; }
        .md-appbar__brand-text span { font-weight: 500; color: var(--md-on-surface-variant); }
        .md-appbar__crumb {
            display: none; align-items: center; gap: .45rem;
            color: var(--md-on-surface-variant); font-size: .84rem; font-weight: 600;
            border-left: 1px solid var(--md-outline); margin-left: .55rem; padding-left: .85rem;
            flex: 0 1 auto; min-width: 0;
            white-space: nowrap; overflow: hidden;
        }
        .md-appbar__crumb-text { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .md-icon-btn {
            flex: 0 0 44px;
            width: 44px; height: 44px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            color: #46505f; background: transparent; border: 0;
            position: relative; overflow: hidden;
            transition: background-color .15s ease, color .15s ease;
        }
        .md-icon-btn:hover { background: var(--md-surface-container); color: var(--crm-accent); }
        .md-icon-btn:active { background: var(--md-surface-container-high); }
        .md-icon-btn i { font-size: 1rem; }
        .md-dot {
            position: absolute; top: 6px; right: 5px;
            min-width: 18px; height: 18px; padding: 0 4px;
            border-radius: var(--md-radius-full); background: var(--md-danger); color: #fff;
            font-size: .62rem; font-weight: 700; line-height: 18px; text-align: center;
            box-shadow: 0 0 0 2px var(--md-surface);
        }
        .md-user-chip {
            display: inline-flex; align-items: center; gap: .55rem;
            padding: .2rem .55rem .2rem .2rem; border-radius: var(--md-radius-full);
            background: var(--md-surface-container-low); border: 1px solid var(--md-outline);
            color: var(--md-on-surface); margin-left: .3rem;
        }
        .md-user-chip:hover { background: var(--md-surface-container); text-decoration: none; color: var(--md-on-surface); }
        .md-user-chip .md-avatar { width: 32px; height: 32px; flex-basis: 32px; font-size: .74rem; }
        .md-user-chip__name { font-size: .8rem; font-weight: 700; line-height: 1.1; max-width: 130px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .md-user-chip__role { font-size: .68rem; color: var(--md-on-surface-variant); line-height: 1.2; }
        .md-appbar__date {
            display: none; align-items: center; gap: .4rem;
            color: var(--md-on-surface-variant); font-size: .78rem; font-weight: 600;
            padding: .4rem .75rem; border-radius: var(--md-radius-full);
            background: var(--md-surface-container-low);
            margin-right: .25rem; white-space: nowrap;
        }
        @media (min-width: 768px) {
            .md-appbar__crumb { display: inline-flex; }
            .md-appbar__date { display: inline-flex; }
        }

        /* -------------------------------------------------- Drawer */
        .main-sidebar {
            height: 100vh;
            height: 100dvh;
            width: 252px;
            background: var(--md-surface);
            border-right: 1px solid var(--md-outline);
            box-shadow: none !important;
            transition: margin-left .25s ease, width .25s ease;
            overflow-x: hidden;
        }
        .main-sidebar .brand-link {
            height: var(--appbar-height);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: .65rem;
            padding: 0 18px;
            border-bottom: 1px solid var(--md-outline);
            color: var(--md-on-surface);
            font-weight: 800;
            letter-spacing: -.01em;
        }
        .main-sidebar .brand-link:hover { text-decoration: none; color: var(--md-on-surface); }
        .md-brand-mark {
            width: 34px; height: 34px; flex: 0 0 34px; border-radius: var(--md-radius-sm);
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1rem; font-weight: 800;
            background: var(--crm-accent);
        }
        .md-brand-copy { display: flex; flex-direction: column; line-height: 1.1; min-width: 0; }
        .md-brand-copy strong { font-size: .95rem; font-weight: 800; }
        .md-brand-copy small { font-size: .63rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--md-on-surface-variant); }
        .main-sidebar .sidebar { display: flex; flex-direction: column; padding: 8px 10px 0; }
        /* Tinggi drawer mengikuti tinggi brand bar agar tidak ada scroll berlebih */
        .layout-fixed .wrapper .main-sidebar .sidebar { height: calc(100vh - var(--appbar-height)); height: calc(100dvh - var(--appbar-height)); }
        .main-sidebar .sidebar nav { flex: 1 0 auto; }
        .main-sidebar .nav-sidebar { gap: 1px; }
        .md-nav-section { margin-top: .85rem; }
        .md-nav-section:first-child { margin-top: .1rem; }
        .md-nav-label {
            display: block;
            padding: .3rem .85rem .3rem;
            font-size: .64rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #98a2b3;
        }
        .main-sidebar .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .65rem;
            min-height: 44px;
            padding: .4rem .7rem .4rem .45rem;
            margin: 1px 0;
            border-radius: var(--md-radius-full);
            color: #464f60;
            font-size: .855rem;
            font-weight: 600;
            line-height: 1.25;
            transition: background-color .15s ease, color .15s ease;
        }
        .main-sidebar .nav-sidebar .nav-link p { margin: 0; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .main-sidebar .nav-sidebar .nav-link:hover { background: var(--md-surface-container); color: var(--md-on-surface); }
        .main-sidebar .nav-sidebar .nav-link:active { background: var(--md-surface-container-high); }
        .main-sidebar .nav-sidebar .nav-link:focus-visible { outline-offset: -2px; }
        .main-sidebar .nav-sidebar .nav-link .nav-icon {
            width: 34px; height: 34px; flex: 0 0 34px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%;
            background: var(--md-surface-container);
            color: #5a6373;
            font-size: .82rem;
            margin: 0;
            transition: background-color .15s ease, color .15s ease;
        }
        .main-sidebar .nav-sidebar .nav-link:hover .nav-icon { background: var(--md-surface-container-high); color: var(--md-on-surface); }
        .main-sidebar .nav-sidebar .nav-link.active,
        .main-sidebar .nav-sidebar .nav-link.active:hover,
        .main-sidebar .nav-sidebar .nav-link.active:focus {
            background: var(--crm-accent) !important;
            color: #fff !important;
        }
        .main-sidebar .nav-sidebar .nav-link.active .nav-icon,
        .main-sidebar .nav-sidebar .nav-link.active:hover .nav-icon {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }
        .md-nav-badge {
            margin-left: auto; min-width: 20px; height: 20px; padding: 0 6px;
            border-radius: var(--md-radius-full); background: var(--md-danger); color: #fff;
            font-size: .65rem; font-weight: 700; line-height: 20px; text-align: center;
        }
        .main-sidebar .nav-link.active .md-nav-badge { background: #fff; color: var(--crm-accent); }
        .md-sidebar-help {
            margin: 14px 2px 12px;
            padding: .9rem;
            border-radius: var(--md-radius);
            background: var(--md-primary-container);
            border: 1px solid color-mix(in srgb, var(--crm-accent) 16%, #ffffff);
        }
        .md-sidebar-help strong { display: block; font-size: .8rem; color: var(--md-on-primary-container); }
        .md-sidebar-help p { margin: .2rem 0 .6rem; font-size: .72rem; color: var(--md-on-surface-variant); line-height: 1.45; }
        .md-sidebar-help a {
            display: inline-flex; align-items: center; gap: .3rem;
            font-size: .74rem; font-weight: 700; color: var(--crm-accent);
        }
        .md-sidebar-help a:hover { text-decoration: none; color: var(--md-on-primary-container); }
        .md-sidebar-foot {
            display: flex; align-items: center; gap: .55rem;
            padding: .7rem .35rem .85rem;
            border-top: 1px solid var(--md-outline);
            margin-top: auto;
        }
        .md-sidebar-foot .md-user-chip__name { max-width: 118px; }
        .md-version { margin-left: auto; font-size: .66rem; font-weight: 700; color: #9aa3b2; }

        /* Mode gelap: tetap mengikuti skin yang dipilih di Pengaturan */
        .main-sidebar[class*="sidebar-dark"] { background: #141a26 !important; border-right-color: rgba(255, 255, 255, .08); }
        .main-sidebar[class*="sidebar-dark"] .brand-link { color: #fff; border-bottom-color: rgba(255, 255, 255, .08); }
        .main-sidebar[class*="sidebar-dark"] .brand-link:hover { color: #fff; }
        .main-sidebar[class*="sidebar-dark"] .md-brand-copy small { color: #8b96a9; }
        .main-sidebar[class*="sidebar-dark"] .md-nav-label { color: #78849a; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link { color: #c2cbda; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link .nav-icon { background: rgba(255, 255, 255, .07); color: #aab5c7; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:hover .nav-icon { background: rgba(255, 255, 255, .12); color: #fff; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link.active { background: var(--crm-accent) !important; color: #fff !important; }
        .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link.active .nav-icon { background: rgba(255, 255, 255, .2); color: #fff; }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-help { background: rgba(255, 255, 255, .05); border-color: rgba(255, 255, 255, .08); }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-help strong { color: #fff; }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-help p { color: #9ba6b8; }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-help a { color: #93b4ff; }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-foot { border-top-color: rgba(255, 255, 255, .08); }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-foot .md-user-chip__name { color: #e5eaf1; }
        .main-sidebar[class*="sidebar-dark"] .md-sidebar-foot .md-user-chip__role { color: #8b96a9; }
        .main-sidebar[class*="sidebar-dark"] .md-version { color: #6d788c; }

        /* Drawer ringkas: kunci lebar brand agar tidak melebar saat di-hover.
           Spesifikator ini menyamai aturan layout-fixed AdminLTE supaya menang. */
        .sidebar-mini.sidebar-collapse.layout-fixed .main-sidebar .brand-link,
        .sidebar-mini.sidebar-collapse.layout-fixed .main-sidebar:hover .brand-link { width: 100%; }
        @media (min-width: 768px) {
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .sidebar { padding: 8px 6px 0; }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-nav-label,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-nav-badge,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-brand-copy,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-sidebar-help,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-sidebar-foot {
                display: none !important;
            }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .md-nav-section { margin-top: .35rem; }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .nav-sidebar .nav-link {
                justify-content: center;
                padding: .4rem;
            }
            /* Saat ringkas, hover hanya menyorot ikon — bukan seluruh baris */
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .nav-sidebar .nav-link:not(.active):hover,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .nav-sidebar .nav-link:not(.active):active {
                background: transparent;
                color: var(--md-on-surface-variant);
            }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .nav-sidebar .nav-link:not(.active):hover .nav-icon,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .nav-sidebar .nav-link:not(.active):focus-visible .nav-icon {
                background: var(--md-surface-container-high);
                color: var(--md-on-surface);
            }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:not(.active):hover,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:not(.active):active {
                background: transparent;
                color: #c2cbda;
            }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:not(.active):hover .nav-icon,
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar[class*="sidebar-dark"] .nav-sidebar .nav-link:not(.active):focus-visible .nav-icon {
                background: rgba(255, 255, 255, .14);
                color: #fff;
            }
            body.sidebar-collapse:not(.sidebar-mini-md):not(.sidebar-mini-xs) .main-sidebar .brand-link { justify-content: center; padding: 0; }
        }

        /* -------------------------------------------------- Konten */
        /* Header fixed keluar dari flow, jadi konten diberi ruang setinggi app bar. */
        .content-wrapper { background: transparent; margin-top: var(--appbar-height); }
        .app-main { padding: 22px 24px 12px; }
        .main-footer {
            flex: 0 0 auto;
            background: transparent;
            border-top: 1px solid var(--md-outline);
            color: var(--md-on-surface-variant);
            font-size: .78rem;
            padding: .9rem 24px;
        }
        .md-footer-inner {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: .35rem 1rem;
        }
        .md-footer-meta { display: inline-flex; flex-wrap: wrap; align-items: center; gap: .6rem; }
        .md-footer-version {
            padding: .1rem .5rem; border-radius: var(--md-radius-full);
            background: var(--md-surface-container-low); font-size: .68rem; font-weight: 700;
        }

        .md-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.1rem;
        }
        .md-page-header__title { font-size: 1.5rem; font-weight: 800; margin: 0; letter-spacing: -.02em; }
        .md-page-header__subtitle { margin: .18rem 0 0; font-size: .85rem; color: var(--md-on-surface-variant); }
        .md-page-header__actions { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

        /* -------------------------------------------------- Hero */
        .md-hero {
            position: relative;
            overflow: hidden;
            border-radius: var(--md-radius-lg);
            padding: 1.5rem 1.6rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            color: #fff;
            background: var(--crm-accent);
            box-shadow: var(--md-elev-2);
        }
        .md-hero__eyebrow { font-size: .68rem; letter-spacing: .14em; text-transform: uppercase; color: rgba(255, 255, 255, .75); font-weight: 700; }
        .md-hero__title { color: #fff; font-size: 1.45rem; font-weight: 800; margin: .35rem 0 .35rem; letter-spacing: -.02em; }
        .md-hero__text { color: rgba(255, 255, 255, .86); font-size: .85rem; margin: 0 0 1rem; max-width: 42rem; }
        .md-hero__actions { display: flex; flex-wrap: wrap; gap: .5rem; }
        .btn-hero { background: #fff; color: var(--md-on-surface); border-color: #fff; }
        .btn-hero:hover { background: #eef1f7; border-color: #eef1f7; color: var(--md-on-surface); }
        .btn-hero-ghost { background: rgba(255, 255, 255, .16); border: 1px solid rgba(255, 255, 255, .45); color: #fff; }
        .btn-hero-ghost:hover { background: rgba(255, 255, 255, .26); border-color: rgba(255, 255, 255, .65); color: #fff; }

        .md-ring { position: relative; width: 112px; height: 112px; flex: 0 0 112px; }
        .md-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
        .md-ring__track { fill: none; stroke: rgba(255, 255, 255, .26); stroke-width: 10; }
        .md-ring__value { fill: none; stroke: #ffffff; stroke-width: 10; stroke-linecap: round; transition: stroke-dashoffset .6s ease; }
        .md-ring__label {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            line-height: 1.1; text-align: center;
        }
        .md-ring__label strong { font-size: 1.2rem; font-weight: 800; color: #fff; }
        .md-ring__label span { font-size: .6rem; text-transform: uppercase; letter-spacing: .08em; color: rgba(255, 255, 255, .75); margin-top: .2rem; }

        /* -------------------------------------------------- Statistik */
        .md-stat {
            display: flex; align-items: flex-start; gap: .8rem;
            padding: 1rem 1.05rem;
            background: var(--md-surface);
            border: 1px solid var(--md-outline);
            border-radius: var(--md-radius);
            box-shadow: var(--md-elev-1);
            height: 100%;
            color: var(--md-on-surface);
            text-decoration: none;
            transition: box-shadow .18s ease, border-color .18s ease;
        }
        a.md-stat:hover { color: var(--md-on-surface); text-decoration: none; box-shadow: var(--md-elev-2); border-color: var(--md-outline-strong); }
        .md-stat__icon {
            width: 44px; height: 44px; flex: 0 0 44px;
            border-radius: var(--md-radius-sm);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .98rem;
            background: var(--md-primary-container); color: var(--crm-accent);
        }
        .md-stat--success .md-stat__icon { background: var(--md-success-container); color: var(--md-success); }
        .md-stat--warning .md-stat__icon { background: var(--md-warning-container); color: var(--md-warning); }
        .md-stat--danger .md-stat__icon { background: var(--md-danger-container); color: var(--md-danger); }
        .md-stat--info .md-stat__icon { background: var(--md-info-container); color: var(--md-info); }
        .md-stat--neutral .md-stat__icon { background: var(--md-surface-container-high); color: #64748b; }
        .md-stat__body { display: flex; flex-direction: column; min-width: 0; }
        .md-stat__label { font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--md-on-surface-variant); }
        .md-stat__value { font-size: 1.3rem; font-weight: 800; line-height: 1.3; letter-spacing: -.02em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .md-stat__foot { display: flex; align-items: center; gap: .35rem; flex-wrap: wrap; margin-top: .15rem; }
        .md-stat__hint { font-size: .7rem; color: var(--md-on-surface-variant); }

        .md-spotlight {
            background: var(--md-primary-container);
            border: 1px solid color-mix(in srgb, var(--crm-accent) 18%, #ffffff);
        }
        .md-money { font-size: 1.55rem; font-weight: 800; letter-spacing: -.025em; line-height: 1.15; }
        .md-spotlight__sub { display: flex; gap: 1.1rem; flex-wrap: wrap; margin-top: .9rem; padding-top: .85rem; border-top: 1px solid color-mix(in srgb, var(--crm-accent) 18%, #ffffff); }
        .md-spotlight__sub div span { display: block; font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; color: var(--md-on-surface-variant); font-weight: 700; }
        .md-spotlight__sub div strong { font-size: .9rem; font-weight: 700; }

        .md-list { display: flex; flex-direction: column; }
        .md-list__item { display: flex; align-items: center; gap: .65rem; padding: .6rem 0; border-bottom: 1px solid var(--md-outline); min-width: 0; }
        .md-list__item:first-child { padding-top: .15rem; }
        .md-list__item:last-child { border-bottom: 0; padding-bottom: 0; }
        .md-list__main { flex: 1 1 auto; min-width: 0; }
        .md-list__title { display: block; font-size: .84rem; font-weight: 600; color: var(--md-on-surface); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .md-list__title:hover { color: var(--crm-accent); text-decoration: none; }
        .md-list__meta { display: block; font-size: .72rem; color: var(--md-on-surface-variant); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .md-list__value { flex: 0 0 auto; font-size: .82rem; font-weight: 700; text-align: right; }
        .md-list__value small { display: block; font-size: .68rem; font-weight: 500; color: var(--md-on-surface-variant); }

        .chart-box { position: relative; height: 250px; }
        .chart-box.chart-sm { height: 210px; }
        .chart-box.chart-lg { height: 300px; }

        .md-legend { display: flex; flex-wrap: wrap; gap: .9rem; align-items: center; }
        .md-legend span { display: inline-flex; align-items: center; gap: .4rem; font-size: .72rem; color: var(--md-on-surface-variant); font-weight: 600; }
        .md-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }

        .md-source-row { display: flex; align-items: center; gap: .65rem; padding: .45rem 0; }
        .md-source-row__name { flex: 0 0 96px; font-size: .78rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .md-source-row__track { flex: 1 1 auto; }
        .md-source-row__count { flex: 0 0 auto; font-size: .72rem; color: var(--md-on-surface-variant); font-variant-numeric: tabular-nums; min-width: 54px; text-align: right; }

        .md-quick-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .55rem; }
        .md-quick {
            display: flex; align-items: center; gap: .55rem;
            padding: .7rem .75rem; border-radius: var(--md-radius-sm);
            background: var(--md-surface-container-low); border: 1px solid var(--md-outline);
            color: var(--md-on-surface); font-size: .78rem; font-weight: 600;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .md-quick:hover { background: var(--md-primary-container); border-color: color-mix(in srgb, var(--crm-accent) 25%, #fff); color: var(--md-on-primary-container); text-decoration: none; }
        .md-quick i { color: var(--crm-accent); }

        .md-section-note { font-size: .74rem; color: var(--md-on-surface-variant); }

        /* -------------------------------------------- Animasi interaksi & transisi halaman */
        .btn, .md-quick, .md-stat, .bottom-more__item {
            transition: transform .16s ease, box-shadow .18s ease, border-color .18s ease, background-color .16s ease, color .16s ease;
        }
        .form-control, select.form-control {
            transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
        }
        ::placeholder { color: #98a2b3 !important; opacity: 1; }
        @media (hover: hover) {
            .btn:hover { transform: translateY(-1px); }
            .md-quick:hover { transform: translateY(-2px); }
            .md-stat:hover { transform: translateY(-2px); }
            .bottom-more__item:hover { transform: translateY(-1px); }
        }
        .btn:active, .md-quick:active, .md-stat:active, .bottom-more__item:active, .bottom-nav__item:active {
            transform: scale(.97);
        }
        .form-control:focus { transform: translateY(-1px); }
        /* Aplikasi memakai form inline (tanpa popup): backdrop modal tidak boleh tampil */
        .modal-backdrop { display: none !important; }
        /* Pagination: panah kiri/kanan kecil dan konsisten (Bootstrap 4) */
        .pagination .page-link { font-size: .85rem; line-height: 1; padding: .45rem .65rem; }
        .pagination .pagination-arrow { font-size: .68rem; display: inline-flex; align-items: center; justify-content: center; min-width: 2rem; }
        .pagination svg { width: 14px; height: 14px; }
        .pagination .page-item.active .page-link { background: var(--crm-accent); border-color: var(--crm-accent); }
        .vendor-new-category-in { animation: vendorNewCategoryIn .28s ease both; }
        @keyframes vendorNewCategoryIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pageSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .app-main.page-enter { animation: pageSlideUp .45s cubic-bezier(.22,.61,.36,1) both; }
        @media (prefers-reduced-motion: reduce) {
            .app-main.page-enter, .vendor-new-category-in { animation: none; }
            .btn:hover, .md-quick:hover, .md-stat:hover, .bottom-more__item:hover, .form-control:focus { transform: none; }
        }

        /* -------------------------------------------- Bottom nav (mobile) */
        .bottom-nav, .bottom-more-sheet, .bottom-more-backdrop { display: none; }
        @media (max-width: 767.98px) {
            .app-main { padding: 14px 12px 10px; }
            /* Ruang bawah footer = tinggi bottom-nav + jarak aman agar teks tidak tertutup */
            .main-footer { padding: .9rem 14px calc(78px + env(safe-area-inset-bottom, 0px)); }
            .md-footer-inner { flex-direction: column; align-items: flex-start; gap: .25rem; }
            .md-footer-meta { font-size: .7rem; }
            .md-page-header__title { font-size: 1.25rem; }
            .md-hero { padding: 1.2rem; border-radius: var(--md-radius); }
            .md-hero__title { font-size: 1.2rem; }
            .md-ring { display: none; }
            .md-appbar__brand-text span { display: none; }
            .md-appbar__brand-text { font-size: .9rem; }
            :root { --appbar-height: 56px; }
            .main-sidebar .brand-link { height: var(--appbar-height); }
            /* Overlay drawer AdminLTE: cegah scroll konten ikut bergerak di belakang drawer */
            #sidebar-overlay { overscroll-behavior: contain; }

            .bottom-nav {
                display: flex;
                position: fixed; left: 0; right: 0; bottom: 0;
                z-index: 1029;
                background: var(--md-surface);
                border-top: 1px solid var(--md-outline);
                box-shadow: 0 -2px 12px rgba(16, 24, 40, .06);
                padding: .3rem .4rem calc(.3rem + env(safe-area-inset-bottom, 0px));
            }
            .bottom-nav__item {
                position: relative;
                flex: 1 1 0;
                display: flex; flex-direction: column; align-items: center; gap: .15rem;
                padding: .4rem .2rem;
                border-radius: var(--md-radius-sm);
                color: var(--md-on-surface-variant);
                font-size: .66rem; font-weight: 600;
                text-align: center;
                min-height: 52px;
                justify-content: center;
            }
            .bottom-nav__item i { font-size: 1.05rem; }
            .bottom-nav__item:hover { text-decoration: none; color: var(--md-on-surface); background: var(--md-surface-container-low); }
            .bottom-nav__item.active { color: var(--md-on-primary-container); background: var(--md-primary-container); }
            .bottom-nav__dot {
                position: absolute; top: 4px; right: 50%; margin-right: -22px;
                min-width: 17px; height: 17px; padding: 0 4px; border-radius: var(--md-radius-full);
                background: var(--md-danger); color: #fff;
                font-size: .58rem; font-weight: 700; line-height: 17px; text-align: center;
                box-shadow: 0 0 0 2px var(--md-surface);
            }
            #bottom-more-toggle { border: 0; background: transparent; cursor: pointer; }
            #bottom-more-toggle[aria-expanded="true"] { color: var(--md-on-primary-container); background: var(--md-primary-container); }

            /* Panel menu "Lainnya" — lembar bawah di atas bottom nav.
               Saat tertutup wajib display:none (bukan sekadar visibility) agar
               tidak pernah bocor sebagai teks di dasar halaman. */
            .bottom-more-backdrop {
                display: none; position: fixed; inset: 0; z-index: 1028;
                background: rgba(16, 24, 40, .42);
            }
            .bottom-more-backdrop.is-open { display: block; }
            .bottom-more-sheet {
                display: none; position: fixed; left: 8px; right: 8px;
                bottom: calc(64px + env(safe-area-inset-bottom, 0px));
                z-index: 1031;
                max-height: min(70vh, 520px); overflow-y: auto; overscroll-behavior: contain;
                background: var(--md-surface); border: 1px solid var(--md-outline);
                border-radius: var(--md-radius); box-shadow: 0 12px 32px rgba(16, 24, 40, .18);
                padding: .4rem .65rem .75rem;
            }
            .bottom-more-sheet.is-open { display: block; animation: bottom-more-in .18s ease; }
            @keyframes bottom-more-in {
                from { opacity: 0; transform: translateY(12px); }
                to { opacity: 1; transform: none; }
            }
            .bottom-more-sheet__handle {
                width: 36px; height: 4px; border-radius: var(--md-radius-full);
                background: var(--md-outline); margin: .2rem auto .55rem;
            }
            .bottom-more__group + .bottom-more__group { margin-top: .6rem; }
            .bottom-more__label {
                display: block; margin: 0 0 .35rem .15rem;
                font-size: .63rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;
                color: var(--md-on-surface-variant);
            }
            .bottom-more__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .35rem; }
            .bottom-more__item {
                display: flex; flex-direction: column; align-items: center; gap: .3rem;
                padding: .55rem .25rem; border-radius: var(--md-radius-sm);
                color: var(--md-on-surface-variant); font-size: .68rem; font-weight: 600; text-align: center;
                text-decoration: none; min-height: 74px; justify-content: center;
            }
            .bottom-more__item:hover, .bottom-more__item:active { text-decoration: none; background: var(--md-surface-container-low); color: var(--md-on-surface); }
            .bottom-more__item.active { background: var(--md-primary-container); color: var(--md-on-primary-container); }
            .bottom-more__item--danger { color: var(--md-danger); }
            .bottom-more__item--danger .bottom-more__icon { background: color-mix(in srgb, var(--md-danger) 12%, transparent); color: var(--md-danger); }
            .bottom-more__icon {
                width: 34px; height: 34px; flex: 0 0 34px; border-radius: 50%;
                display: inline-flex; align-items: center; justify-content: center;
                background: var(--md-surface-container); color: var(--crm-accent); font-size: .85rem;
            }
        }

        /* Di luar ponsel, bottom nav + panel "Lainnya" tidak boleh tampil sama sekali */
        @media (min-width: 768px) {
            .bottom-nav, .bottom-more-sheet, .bottom-more-backdrop { display: none !important; }
        }

        /* -------------------------------------------- Responsif tablet & ponsel */
        @media (min-width: 768px) and (max-width: 1199.98px) {
            .main-sidebar { width: 218px; }
            .app-main { padding: 18px 16px 16px; }
        }
        @media (max-width: 991.98px) {
            .md-appbar__crumb { display: none !important; }
        }
        /* Layar sangat kecil: cukup logo + ikon penting agar app bar tidak sesak.
           Panduan tetap tersedia dari menu akun, sidebar, dan panel "Lainnya". */
        @media (max-width: 575.98px) {
            .main-header.md-appbar { padding: 0 4px 0 8px; }
            .md-appbar__brand { margin-left: 0; }
            .md-appbar__guide { display: none; }
            .md-user-chip { margin-left: .15rem; padding-right: .2rem; }
        }
        @media (max-width: 767.98px) {
            .nav-tabs { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 2px; }
            .nav-tabs .nav-link { white-space: nowrap; padding: .65rem .85rem; }
            .btn, .form-control, .select2-selection { min-height: 42px; }
            .btn-sm { min-height: 36px; }
            .form-row > [class*="col-"] { padding-bottom: .35rem; }
            .card-body { padding: .9rem; }
            .table { font-size: .78rem; }
            .table td, .table th { padding: .5rem .45rem; }
            .md-page-header__actions { width: 100%; }
        }

        @media print {
            .wrapper { display: block; }
            .main-header, .main-sidebar, .main-footer, .bottom-nav, .bottom-more-sheet, .bottom-more-backdrop, .no-print { display: none !important; }
            .content-wrapper { margin: 0 !important; }
            .app-main { padding: 0 !important; }
            .md-card, .md-stat, .md-hero { box-shadow: none !important; break-inside: avoid; }
            .md-hero { color: #111827 !important; background: #f2f5fa !important; }
            .md-hero__title, .md-hero__eyebrow, .md-hero__text,
            .md-ring__label strong, .md-ring__label span { color: #111827 !important; }
            .md-ring__track { stroke: #d7dee9; }
            .md-ring__value { stroke: #111827; }
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed @yield('body-class')">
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

    <footer class="main-footer no-print">
        <div class="md-footer-inner">
            <span><strong>WedFlow CRM</strong> — All-in-One Wedding Organizer OS</span>
            <span class="md-footer-meta">
                <span>© {{ date('Y') }} Kafeinarts. Hak cipta dilindungi.</span>
                <span class="md-footer-version">v3.0</span>
            </span>
        </div>
    </footer>
</div>

@include('partials.bottom-nav')

{{-- Vendor JS: data-turbo-eval="false" agar tidak dievaluasi ulang tiap navigasi Turbo --}}
<script src="{{ asset('template/plugins/jquery/jquery.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/overlay-scrollbars/js/jquery.overlayScrollbars.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/dist/js/adminlte.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/sweetalert2/sweetalert2.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/chartjs/chart.umd.min.js') }}" data-turbo-eval="false"></script>
<script src="{{ asset('template/plugins/turbo/turbo.min.js') }}" data-turbo-eval="false" data-turbo-suppress-warning></script>

<script>
    (function () {
        'use strict';

        var SIDEBAR_KEY = 'wedd_sidebar_state';
        var SIDEBAR_SCROLL_KEY = 'wedd_sidebar_scroll';
        var suppressScrollSaveUntil = 0;

        /* ---- state sidebar: buka/tutup bertahan antar halaman ---- */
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

        /* ---- posisi scroll sidebar bertahan antar halaman (termasuk navigasi Turbo) ----
           OverlayScrollbars memindah scroll ke .os-viewport; tanpa itu .sidebar yang scroll. */
        function sidebarScrollTarget() {
            var sidebar = document.querySelector('.main-sidebar .sidebar');

            if (!sidebar) {
                return null;
            }

            return sidebar.querySelector('.os-viewport') || sidebar;
        }

        function rememberSidebarScroll() {
            var target = sidebarScrollTarget();

            if (!target) {
                return;
            }

            try {
                localStorage.setItem(SIDEBAR_SCROLL_KEY, String(target.scrollTop));
            } catch (e) { /* storage tidak tersedia */ }
        }

        function restoreSidebarScroll() {
            var target = sidebarScrollTarget();

            if (!target) {
                return;
            }

            var saved;

            try {
                saved = parseInt(localStorage.getItem(SIDEBAR_SCROLL_KEY) || '0', 10);
            } catch (e) {
                saved = 0;
            }

            if (!isFinite(saved) || saved <= 0) {
                return;
            }

            target.scrollTop = saved;
        }

        /* AdminLTE mengganti kontainer scroll saat OverlayScrollbars aktif, jadi
           pemulihan dilakukan beberapa kali dan penulisan scroll saat init diabaikan. */
        function scheduleSidebarRestore() {
            suppressScrollSaveUntil = Date.now() + 700;
            restoreSidebarScroll();
            window.setTimeout(restoreSidebarScroll, 150);
            window.setTimeout(restoreSidebarScroll, 400);
        }

        /* ---- animasi masuk halaman: slide-up halus setiap perpindahan (termasuk Turbo) ---- */
        function animatePageEnter() {
            var main = document.querySelector('.app-main');

            if (!main) {
                return;
            }

            main.classList.remove('page-enter');
            void main.offsetWidth; // restart animasi
            main.classList.add('page-enter');
        }

        applySidebarState();
        scheduleSidebarRestore();
        animatePageEnter();

        /* ---- daftarkan listener sekali saja (script ini dievaluasi ulang tiap kunjungan Turbo) ---- */
        if (window.__wedflowSpaBound) {
            showFlashMessages();
            return;
        }
        window.__wedflowSpaBound = true;

        document.addEventListener('turbo:load', animatePageEnter);

        /* ---- simpan posisi scroll sidebar saat bergulir / sebelum pindah halaman ---- */
        var sidebarScrollTimer;
        document.addEventListener('scroll', function (event) {
            var target = sidebarScrollTarget();

            if (!target || event.target !== target || Date.now() < suppressScrollSaveUntil) {
                return;
            }

            window.clearTimeout(sidebarScrollTimer);
            sidebarScrollTimer = window.setTimeout(rememberSidebarScroll, 100);
        }, true);

        document.addEventListener('turbo:before-visit', rememberSidebarScroll);
        document.addEventListener('turbo:load', scheduleSidebarRestore);

        /* ---- form inline (pengganti popup/modal): tampil-sembunyi tanpa layer hitam ---- */
        function setInlinePanel(panel, open) {
            if (!panel) return;

            panel.classList.toggle('d-none', !open);

            var toggle = document.querySelector('[aria-controls="' + panel.id + '"]');
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        document.addEventListener('click', function (event) {
            var toggle = event.target.closest('[data-inline-toggle]');

            if (toggle) {
                var panel = document.getElementById(toggle.getAttribute('data-inline-toggle'));

                if (!panel) return;

                var open = panel.classList.contains('d-none');
                setInlinePanel(panel, open);

                if (open) {
                    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    var field = panel.querySelector('select, input, textarea');
                    if (field) field.focus({ preventScroll: true });
                }

                return;
            }

            var closer = event.target.closest('[data-inline-close]');

            if (closer) {
                var panel2 = closer.closest('[data-inline-panel]');

                if (panel2) setInlinePanel(panel2, false);
            }
        });

        /* ---- bersihkan sisa backdrop modal Bootstrap (penyebab layer hitam) ---- */
        function cleanupModalBackdrop() {
            if (document.querySelector('.modal.show')) {
                return;
            }

            document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        }

        document.addEventListener('turbo:load', cleanupModalBackdrop);
        document.addEventListener('turbo:before-render', cleanupModalBackdrop);
        cleanupModalBackdrop();

        /* ---- Menu "Lainnya" di bottom nav (mobile) ---- */
        function closeBottomMore() {
            var sheet = document.getElementById('bottom-more-sheet');
            var backdrop = document.querySelector('[data-bottom-more-backdrop]');
            var toggle = document.querySelector('[data-bottom-more-toggle]');

            if (sheet) sheet.classList.remove('is-open');
            if (backdrop) backdrop.classList.remove('is-open');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        }

        document.addEventListener('click', function (event) {
            var toggle = event.target.closest('[data-bottom-more-toggle]');
            var sheet = document.getElementById('bottom-more-sheet');
            var backdrop = document.querySelector('[data-bottom-more-backdrop]');

            if (!sheet || !backdrop) return;

            if (toggle) {
                event.preventDefault();
                var open = !sheet.classList.contains('is-open');
                sheet.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

                return;
            }

            if (event.target.closest('[data-bottom-more-backdrop]') || event.target.closest('#bottom-more-sheet a')) {
                closeBottomMore();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeBottomMore();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                closeBottomMore();
            }
        });

        /* ---- App bar fixed: bayangan muncul saat halaman digulir ---- */
        function syncAppbarShadow() {
            var header = document.querySelector('.main-header.md-appbar');

            if (header) {
                header.classList.toggle('is-scrolled', window.scrollY > 8);
            }
        }

        window.addEventListener('scroll', syncAppbarShadow, { passive: true });
        document.addEventListener('turbo:load', syncAppbarShadow);
        syncAppbarShadow();

        /* ---- Mobile: swipe kanan membuka menu (drawer), swipe kiri menutup ----
           Mengikuti pola PushMenu AdminLTE (sidebar-open/sidebar-collapse/sidebar-closed)
           supaya overlay, transisi, dan auto-collapse saat resize tetap bekerja.
           Listener touchstart/touchend di document agar tetap jalan setelah navigasi Turbo. */
        var mobileDrawerQuery = window.matchMedia('(max-width: 991.98px)');
        var swipeStart = null;
        var suppressSwipeClickUntil = 0;

        function setMobileDrawer(open) {
            var pushmenu = document.querySelector('[data-widget="pushmenu"]');

            if (open) {
                document.body.classList.remove('sidebar-collapse', 'sidebar-closed');
                document.body.classList.add('sidebar-open');
            } else {
                document.body.classList.remove('sidebar-open');
                document.body.classList.add('sidebar-collapse', 'sidebar-closed');
            }

            if (pushmenu) {
                pushmenu.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        function mobileDrawerOpen() {
            return document.body.classList.contains('sidebar-open');
        }

        document.addEventListener('touchstart', function (event) {
            swipeStart = null;

            if (!mobileDrawerQuery.matches || event.touches.length !== 1) {
                return;
            }

            var sheet = document.getElementById('bottom-more-sheet');

            if (sheet && sheet.classList.contains('is-open')) {
                return;
            }

            var touch = event.touches[0];
            var target = event.target;

            if (!target.closest) {
                return;
            }

            swipeStart = {
                x: touch.clientX,
                y: touch.clientY,
                time: Date.now(),
                edge: touch.clientX <= 32,
                inHeader: !!target.closest('.main-header.md-appbar'),
                inSidebar: !!target.closest('.main-sidebar'),
                onOverlay: !!target.closest('#sidebar-overlay'),
                /* Area yang memakai geser horizontal sendiri (tabel, tab, carousel) tidak direbut drawer */
                horizontalArea: !!target.closest('.md-scroll-x, .table-responsive, .nav-tabs, .carousel, [data-no-swipe]'),
                field: !!target.closest('input, textarea, select, [contenteditable="true"]'),
                interactive: !!target.closest('a, button')
            };
        }, { passive: true });

        document.addEventListener('touchend', function (event) {
            if (!swipeStart || !mobileDrawerQuery.matches) {
                swipeStart = null;
                return;
            }

            var touch = event.changedTouches[0];
            var start = swipeStart;
            swipeStart = null;

            if (!touch || Date.now() - start.time > 800) {
                return;
            }

            var dx = touch.clientX - start.x;
            var dy = touch.clientY - start.y;

            /* Harus dominan horizontal dan cukup jauh agar tidak bentrok dengan scroll vertikal */
            if (Math.abs(dx) < 50 || Math.abs(dx) < Math.abs(dy) * 1.4) {
                return;
            }

            if (!mobileDrawerOpen()) {
                if (dx <= 0 || start.field) {
                    return;
                }

                var canSwipeOpen = start.edge || start.inHeader || (!start.horizontalArea && !start.interactive);

                if (!canSwipeOpen) {
                    return;
                }

                setMobileDrawer(true);
            } else {
                if (dx >= 0 || !(start.inSidebar || start.onOverlay)) {
                    return;
                }

                setMobileDrawer(false);
            }

            /* Sentuhan yang sama biasanya diikuti click pada elemen di bawah jari;
               tekan click itu agar tidak ikut memicu tombol/link tujuan geseran. */
            suppressSwipeClickUntil = Date.now() + 500;
        }, { passive: true });

        /* Terdaftar sebelum handler pushmenu di bawah agar stopImmediatePropagation
           juga mencegah penyimpanan state sidebar desktop ikut terpanggil. */
        document.addEventListener('click', function (event) {
            if (Date.now() >= suppressSwipeClickUntil) {
                return;
            }

            if (event.target.closest && event.target.closest('.main-header.md-appbar, .main-sidebar, #sidebar-overlay, .bottom-nav')) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        }, true);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && mobileDrawerQuery.matches && mobileDrawerOpen()) {
                setMobileDrawer(false);
            }
        });

        window.addEventListener('resize', function () {
            var pushmenu = document.querySelector('[data-widget="pushmenu"]');

            if (pushmenu && !mobileDrawerQuery.matches) {
                pushmenu.setAttribute(
                    'aria-expanded',
                    document.body.classList.contains('sidebar-collapse') ? 'false' : 'true'
                );
            }
        });

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-widget="pushmenu"]');
            if (trigger) {
                window.setTimeout(rememberSidebarState, 50);
            }
        }, true);

        /* ---- Tombol cetak global ---- */
        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-print]');
            if (trigger) {
                event.preventDefault();
                window.print();
            }
        });

        /* ---- Ripple Material pada elemen interaktif ---- */
        document.addEventListener('pointerdown', function (event) {
            if (event.pointerType === 'mouse' && event.button !== 0) return;

            var target = event.target.closest('.btn, .nav-sidebar .nav-link, .md-icon-btn, .md-quick, .bottom-nav__item, .md-stat, .bottom-more__item, .nav-tabs .nav-link');
            if (!target || target.classList.contains('disabled') || target.hasAttribute('disabled')) return;

            var rect = target.getBoundingClientRect();
            var size = Math.max(rect.width, rect.height) * 2;
            var ripple = document.createElement('span');

            ripple.className = 'md-ripple';
            ripple.style.width = size + 'px';
            ripple.style.height = size + 'px';
            ripple.style.left = (event.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (event.clientY - rect.top - size / 2) + 'px';

            target.appendChild(ripple);
            ripple.addEventListener('animationend', function () { ripple.remove(); });
        }, { passive: true });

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
                confirmButtonColor: '#dc2626',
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
            if (!flash || !window.Swal || flash.getAttribute('data-shown') === '1') return;
            flash.setAttribute('data-shown', '1');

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

    /* ---- PWA: service worker & tombol instal ---- */
    (function () {
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function () {});
            });
        }

        var deferredPrompt = null;
        var installBtn = document.getElementById('pwa-install');

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferredPrompt = event;
            if (installBtn) {
                installBtn.classList.remove('d-none');
            }
        });

        if (installBtn) {
            installBtn.addEventListener('click', function () {
                if (!deferredPrompt) {
                    return;
                }
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(function () {
                    deferredPrompt = null;
                    installBtn.classList.add('d-none');
                });
            });
        }
    })();
</script>
@stack('scripts')
</body>
</html>
