@php($unreadCount = $unreadCount ?? 0)
<nav class="navbar navbar-expand navbar-white navbar-light border-bottom">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('dashboard.index') }}" class="nav-link">Beranda</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        {{-- Lonceng notifikasi (prd.md M1-05) --}}
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                <i class="far fa-bell"></i>
                @if ($unreadCount > 0)
                    <span class="badge badge-danger navbar-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="min-width: 320px;">
                <span class="dropdown-item dropdown-header">{{ $unreadCount }} notifikasi baru</span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('notifications.index') }}" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> Lihat semua notifikasi
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('notifications.read-all') }}" class="dropdown-item text-center"
                   onclick="event.preventDefault(); document.getElementById('read-all-form').submit();">
                    Tandai semua dibaca
                </a>
                <form id="read-all-form" action="{{ route('notifications.read-all') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user-circle"></i>
                <span class="d-none d-sm-inline-block ml-1">{{ auth()->user()?->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <span class="dropdown-item dropdown-header">{{ auth()->user()?->roleLabel() }}</span>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>
