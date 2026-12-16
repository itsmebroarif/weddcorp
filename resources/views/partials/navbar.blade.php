@php
    $unreadCount = $unreadCount ?? 0;
    $pageTitle = trim($__env->yieldContent('title', 'Dashboard'));
    $user = auth()->user();
    $initial = $user ? mb_strtoupper(mb_substr($user->name, 0, 1)) : '?';
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light fixed-top md-appbar" aria-label="Bar navigasi atas">
    <div class="md-appbar__left">
        <button type="button" class="md-icon-btn" data-widget="pushmenu" aria-label="Buka atau tutup menu" aria-expanded="false" aria-controls="app-sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <a href="{{ route('dashboard.index') }}" class="md-appbar__brand">
            <span class="md-logo">W</span>
            <span class="md-appbar__brand-text">WedFlow <span>CRM</span></span>
        </a>

        <span class="md-appbar__crumb">
            <i class="fas fa-chevron-right" style="font-size:.55rem; opacity:.55;"></i>
            <span class="md-appbar__crumb-text">{{ $pageTitle }}</span>
        </span>
    </div>

    <div class="md-appbar__right">
        <span class="md-appbar__date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('d M Y') }}
        </span>

        <button type="button" class="md-icon-btn d-none" id="pwa-install" aria-label="Instal aplikasi" title="Instal aplikasi">
            <i class="fas fa-download"></i>
        </button>

        <a href="{{ route('guide.index') }}" class="md-icon-btn md-appbar__guide" aria-label="Panduan penggunaan" title="Panduan penggunaan">
            <i class="far fa-question-circle"></i>
        </a>

        {{-- Lonceng notifikasi (prd.md M1-05) --}}
        <div class="dropdown">
            <button type="button" class="md-icon-btn" data-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
                <i class="far fa-bell"></i>
                @if ($unreadCount > 0)
                    <span class="md-dot">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-right" style="min-width: 290px;">
                <span class="dropdown-header d-block px-3 pt-2 pb-1">{{ $unreadCount }} notifikasi baru</span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('notifications.index') }}" class="dropdown-item">
                    <i class="fas fa-inbox mr-2 text-muted"></i> Lihat semua notifikasi
                </a>
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item" @disabled($unreadCount === 0)>
                        <i class="fas fa-check-double mr-2 text-muted"></i> Tandai semua dibaca
                    </button>
                </form>
            </div>
        </div>

        <div class="dropdown">
            <a class="md-user-chip" data-toggle="dropdown" href="#" aria-expanded="false">
                <span class="md-avatar">{{ $initial }}</span>
                <span class="d-none d-md-flex flex-column">
                    <span class="md-user-chip__name">{{ $user?->name }}</span>
                    <span class="md-user-chip__role">{{ $user?->roleLabel() }}</span>
                </span>
                <i class="fas fa-chevron-down d-none d-md-inline" style="font-size:.6rem; opacity:.5;"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right" style="min-width: 220px;">
                <span class="dropdown-header d-block px-3 pt-2 pb-1">{{ $user?->roleLabel() }}</span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('guide.index') }}" class="dropdown-item">
                    <i class="fas fa-life-ring mr-2 text-muted"></i> Panduan penggunaan
                </a>
                @can('settings.manage')
                    <a href="{{ route('settings.index') }}" class="dropdown-item">
                        <i class="fas fa-cog mr-2 text-muted"></i> Pengaturan
                    </a>
                @endcan
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
