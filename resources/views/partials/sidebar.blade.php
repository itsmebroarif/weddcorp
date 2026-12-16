@php
    $appearance = app(\App\Modules\Settings\Support\Appearance::class);
    $unreadCount = $unreadCount ?? 0;
    $user = auth()->user();
    $initial = $user ? mb_strtoupper(mb_substr($user->name, 0, 1)) : '?';
@endphp

{{-- sidebar-no-expand: AdminLTE tidak boleh membuka drawer saat di-hover --}}
<aside class="main-sidebar sidebar-no-expand {{ $appearance->sidebarSkin() }}" id="app-sidebar">
    <a href="{{ route('dashboard.index') }}" class="brand-link">
        <span class="md-brand-mark">W</span>
        <span class="md-brand-copy">
            <strong>WedFlow</strong>
            <small>Wedding Organizer OS</small>
        </span>
    </a>

    <div class="sidebar">
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <li class="md-nav-section">
                    <span class="md-nav-label">Utama</span>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-th-large"></i></span>
                        <p>Dashboard</p>
                    </a>
                </li>

                @canany(['clients.view', 'packages.view'])
                    <li class="md-nav-section">
                        <span class="md-nav-label">CRM &amp; Layanan</span>
                    </li>
                @endcanany

                @can('clients.view')
                    <li class="nav-item">
                        <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-user-friends"></i></span>
                            <p>Klien</p>
                        </a>
                    </li>
                @endcan

                @can('packages.view')
                    <li class="nav-item">
                        <a href="{{ route('packages.index') }}" class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-box-open"></i></span>
                            <p>Paket</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('service-items.index') }}" class="nav-link {{ request()->routeIs('service-items.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-layer-group"></i></span>
                            <p>Service Item</p>
                        </a>
                    </li>
                @endcan

                <li class="md-nav-section">
                    <span class="md-nav-label">Operasional</span>
                </li>

                @can('vendors.view')
                    <li class="nav-item">
                        <a href="{{ route('vendors.index') }}" class="nav-link {{ request()->routeIs('vendors.*', 'vendor-categories.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-handshake"></i></span>
                            <p>Vendor</p>
                        </a>
                    </li>
                @endcan

                @can('payments.view')
                    <li class="nav-item">
                        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-wallet"></i></span>
                            <p>Pembayaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-receipt"></i></span>
                            <p>Pengeluaran</p>
                        </a>
                    </li>
                @endcan

                <li class="md-nav-section">
                    <span class="md-nav-label">Dokumen</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-file-signature"></i></span>
                        <p>Surat Menyurat</p>
                    </a>
                </li>

                @can('spreadsheets.view')
                    <li class="nav-item">
                        <a href="{{ route('spreadsheets.index') }}" class="nav-link {{ request()->routeIs('spreadsheets.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-table"></i></span>
                            <p>Spreadsheet / RAB</p>
                        </a>
                    </li>
                @endcan

                <li class="md-nav-section">
                    <span class="md-nav-label">Sistem</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-bell"></i></span>
                        <p>Notifikasi</p>
                        @if ($unreadCount > 0)
                            <span class="md-nav-badge">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('guide.index') }}" class="nav-link {{ request()->routeIs('guide.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="fas fa-book-open"></i></span>
                        <p>Panduan</p>
                    </a>
                </li>

                @can('settings.manage')
                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-cog"></i></span>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                @endcan

                @can('webhook_tester')
                    <li class="nav-item">
                        <a href="{{ route('leads.tester.show') }}" class="nav-link {{ request()->routeIs('leads.tester.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fas fa-flask"></i></span>
                            <p>Webhook Tester</p>
                        </a>
                    </li>
                @endcan
            </ul>

            <div class="md-sidebar-help">
                <strong>Baru di WedFlow?</strong>
                <p>Ikuti panduan singkat per modul, lengkap dengan tips kerja harian tim.</p>
                <a href="{{ route('guide.index') }}">
                    Buka tutorial <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </nav>

        <div class="md-sidebar-foot">
            <span class="md-avatar">{{ $initial }}</span>
            <span class="d-flex flex-column" style="min-width:0;">
                <span class="md-user-chip__name">{{ $user?->name }}</span>
                <span class="md-user-chip__role">{{ $user?->roleLabel() }}</span>
            </span>
            <span class="md-version">v3.0</span>
        </div>
    </div>
</aside>
