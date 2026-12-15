@php
    $unreadCount = $unreadCount ?? 0;
    $isDashboard = request()->routeIs('dashboard.index');
    $isClients = request()->routeIs('clients.*');
    $isPresentation = request()->routeIs('dashboard.presentation', 'dashboard.report');
    $isNotifications = request()->routeIs('notifications.*');
    $isMoreActive = request()->routeIs(
        'packages.*', 'service-items.*', 'vendors.*', 'vendor-categories.*',
        'payments.*', 'expenses.*', 'documents.*', 'document-templates.*',
        'spreadsheets.*', 'guide.*', 'settings.*', 'leads.tester.*',
    );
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

    <a href="{{ route('notifications.index') }}" class="bottom-nav__item {{ $isNotifications ? 'active' : '' }}">
        <i class="far fa-bell"></i>
        @if ($unreadCount > 0)
            <span class="bottom-nav__dot">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
        <span>Notifikasi</span>
    </a>

    <button type="button" class="bottom-nav__item {{ $isMoreActive ? 'active' : '' }}" id="bottom-more-toggle"
            data-bottom-more-toggle aria-expanded="false" aria-controls="bottom-more-sheet">
        <i class="fas fa-ellipsis-h"></i>
        <span>Lainnya</span>
    </button>
</nav>

{{-- Panel "Lainnya": menu lengkap tanpa harus membuka sidebar --}}
<div class="bottom-more-backdrop" data-bottom-more-backdrop aria-hidden="true"></div>

<div class="bottom-more-sheet" id="bottom-more-sheet" role="dialog" aria-label="Menu lainnya">
    <div class="bottom-more-sheet__handle" aria-hidden="true"></div>

    <div class="bottom-more__group">
        <span class="bottom-more__label">CRM &amp; Layanan</span>
        <div class="bottom-more__grid">
            @can('packages.view')
                <a href="{{ route('packages.index') }}" class="bottom-more__item {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-box-open"></i></span>
                    <span>Paket</span>
                </a>
            @endcan
            @can('packages.view')
                <a href="{{ route('service-items.index') }}" class="bottom-more__item {{ request()->routeIs('service-items.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-layer-group"></i></span>
                    <span>Service Item</span>
                </a>
            @endcan
        </div>
    </div>

    <div class="bottom-more__group">
        <span class="bottom-more__label">Operasional</span>
        <div class="bottom-more__grid">
            @can('vendors.view')
                <a href="{{ route('vendors.index') }}" class="bottom-more__item {{ request()->routeIs('vendors.*', 'vendor-categories.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-handshake"></i></span>
                    <span>Vendor</span>
                </a>
            @endcan
            @can('payments.view')
                <a href="{{ route('payments.index') }}" class="bottom-more__item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-wallet"></i></span>
                    <span>Pembayaran</span>
                </a>
                <a href="{{ route('expenses.index') }}" class="bottom-more__item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-receipt"></i></span>
                    <span>Pengeluaran</span>
                </a>
            @endcan
        </div>
    </div>

    <div class="bottom-more__group">
        <span class="bottom-more__label">Dokumen</span>
        <div class="bottom-more__grid">
            <a href="{{ route('documents.index') }}" class="bottom-more__item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                <span class="bottom-more__icon"><i class="fas fa-file-signature"></i></span>
                <span>Surat Menyurat</span>
            </a>
            @can('documents.manage')
                <a href="{{ route('document-templates.index') }}" class="bottom-more__item {{ request()->routeIs('document-templates.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-file-code"></i></span>
                    <span>Template Surat</span>
                </a>
            @endcan
            @can('spreadsheets.view')
                <a href="{{ route('spreadsheets.index') }}" class="bottom-more__item {{ request()->routeIs('spreadsheets.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-table"></i></span>
                    <span>Spreadsheet / RAB</span>
                </a>
            @endcan
        </div>
    </div>

    <div class="bottom-more__group">
        <span class="bottom-more__label">Sistem</span>
        <div class="bottom-more__grid">
            <a href="{{ route('guide.index') }}" class="bottom-more__item {{ request()->routeIs('guide.*') ? 'active' : '' }}">
                <span class="bottom-more__icon"><i class="fas fa-book-open"></i></span>
                <span>Panduan</span>
            </a>
            @can('settings.manage')
                <a href="{{ route('settings.index') }}" class="bottom-more__item {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-cog"></i></span>
                    <span>Pengaturan</span>
                </a>
            @endcan
            @can('accounts.manage')
                <a href="{{ route('settings.accounts.index') }}" class="bottom-more__item {{ request()->routeIs('settings.accounts.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-users-cog"></i></span>
                    <span>Pengelolaan Akun</span>
                </a>
            @endcan
            @can('webhook_tester')
                <a href="{{ route('leads.tester.show') }}" class="bottom-more__item {{ request()->routeIs('leads.tester.*') ? 'active' : '' }}">
                    <span class="bottom-more__icon"><i class="fas fa-flask"></i></span>
                    <span>Webhook Tester</span>
                </a>
            @endcan
            @if (auth()->user()?->isSuperAdmin())
                <a href="{{ route('settings.index') }}#group-reset" class="bottom-more__item bottom-more__item--danger">
                    <span class="bottom-more__icon"><i class="fas fa-trash-alt"></i></span>
                    <span>Reset Data</span>
                </a>
            @endif
        </div>
    </div>
</div>
