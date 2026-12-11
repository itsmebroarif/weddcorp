@php($appearance = app(\App\Modules\Settings\Support\Appearance::class))
<aside class="main-sidebar {{ $appearance->sidebarSkin() }} elevation-4">
    <a href="{{ route('dashboard.index') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light"><b>Wed</b>Flow <b>CRM</b></span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <li class="nav-item">
                    <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @can('clients.view')
                    <li class="nav-item">
                        <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Klien</p>
                        </a>
                    </li>
                @endcan

                @can('packages.view')
                    <li class="nav-item">
                        <a href="{{ route('packages.index') }}" class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box-open"></i>
                            <p>Paket</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('service-items.index') }}" class="nav-link {{ request()->routeIs('service-items.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-list"></i>
                            <p>Service Item</p>
                        </a>
                    </li>
                @endcan

                @can('vendors.view')
                    <li class="nav-item">
                        <a href="{{ route('vendors.index') }}" class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-handshake"></i>
                            <p>Vendor</p>
                        </a>
                    </li>
                @endcan

                @can('payments.view')
                    <li class="nav-item">
                        <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Pembayaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Pengeluaran</p>
                        </a>
                    </li>
                @endcan

                <li class="nav-item">
                    <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-signature"></i>
                        <p>Surat Menyurat</p>
                    </a>
                </li>

                @can('spreadsheets.view')
                    <li class="nav-item">
                        <a href="{{ route('spreadsheets.index') }}" class="nav-link {{ request()->routeIs('spreadsheets.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-table"></i>
                            <p>Spreadsheet / RAB</p>
                        </a>
                    </li>
                @endcan

                <li class="nav-item">
                    <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Notifikasi</p>
                    </a>
                </li>

                @can('settings.manage')
                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                @endcan

                @if (auth()->user()?->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('leads.tester.show') }}" class="nav-link {{ request()->routeIs('leads.tester.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-flask"></i>
                            <p>Webhook Tester</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
