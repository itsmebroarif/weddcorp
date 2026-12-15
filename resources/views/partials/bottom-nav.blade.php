@php
    $isDashboard = request()->routeIs('dashboard.index');
    $isClients = request()->routeIs('clients.*');
    $isPresentation = request()->routeIs('dashboard.presentation', 'dashboard.report');
    $isGuide = request()->routeIs('guide.*');
    $isSettings = request()->routeIs('settings.*');
@endphp

{{-- Navigasi bawah ala aplikasi Android (tampil di layar kecil) --}}
<nav class="bottom-nav no-print" aria-label="Navigasi cepat">
    <a href="{{ route('dashboard.index') }}" class="bottom-nav__item {{ $isDashboard ? 'active' : '' }}">
        <i class="fas fa-th-large"></i>
        <span>Dashboard</span>
    </a>

    @can('clients.view')
        <a href="{{ route('clients.index') }}" class="bottom-nav__item {{ $isClients ? 'active' : '' }}">
            <i class="fas fa-user-friends"></i>
            <span>Klien</span>
        </a>
    @endcan

    <a href="{{ route('dashboard.presentation') }}" class="bottom-nav__item {{ $isPresentation ? 'active' : '' }}">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>Presentasi</span>
    </a>

    @can('settings.manage')
        <a href="{{ route('settings.index') }}" class="bottom-nav__item {{ $isSettings ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
    @endcan

    <a href="{{ route('guide.index') }}" class="bottom-nav__item {{ $isGuide ? 'active' : '' }}">
        <i class="fas fa-life-ring"></i>
        <span>Panduan</span>
    </a>
</nav>
