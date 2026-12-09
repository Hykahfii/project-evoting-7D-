<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- LOGO -->
        <div class="navbar-brand-box">
            <a href="{{ route('AdminDashboard') }}" class="logo">
                <span>
                    <img src="{{ asset('admin/assets/images/logo-dark.png') }}" alt="E-Voting Admin" height="22">
                </span>
                <i>
                    <img src="{{ asset('admin/assets/images/logo-small.png') }}" alt="E-Voting" height="26">
                </i>
            </a>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu Utama</li>

                <li class="{{ request()->routeIs('AdminDashboard') ? 'mm-active' : '' }}">
                    <a href="{{ route('AdminDashboard') }}" class="waves-effect">
                        <i class="feather-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Manajemen Pemilihan</li>

                <li class="{{ request()->routeIs('admin.paslon.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.paslon.index') }}" class="waves-effect">
                        <i class="feather-users"></i>
                        <span>Kelola Paslon</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.tokens.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.tokens.index') }}" class="waves-effect">
                        <i class="feather-key"></i>
                        <span>Token Peserta</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs('admin.pengaturan.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.pengaturan.index') }}" class="waves-effect">
                        <i class="feather-settings"></i>
                        <span>Pengaturan Jadwal</span>
                    </a>
                </li>

                <li class="menu-title">Langganan &amp; QRIS</li>

                <li class="{{ request()->routeIs('admin.transaksi.*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.transaksi.index') }}" class="waves-effect">
                        <i class="feather-credit-card"></i>
                        <span>{{ auth()->user()->isSuperAdmin() ? 'Verifikasi QRIS & Paket' : 'Transaksi & Paket' }}</span>
                    </a>
                </li>

                <li class="menu-title">Akses Cepat</li>

                <li>
                    <a href="{{ route('hasil') }}" class="waves-effect">
                        <i class="feather-bar-chart-2"></i>
                        <span>Hasil Live Publik</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('bilik-suara') }}" class="waves-effect">
                        <i class="feather-check-square"></i>
                        <span>Pratinjau Bilik Suara</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('Home') }}" class="waves-effect">
                        <i class="feather-external-link"></i>
                        <span>Ke Landing Page</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <header id="page-topbar">
        <div class="navbar-header">
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                    <i class="fa fa-fw fa-bars"></i>
                </button>

                <div class="header-breadcumb">
                    <h6 class="header-pretitle d-none d-md-block">
                        E-Voting OSIS <i class="dripicons-arrow-thin-right"></i>
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Panitia OSIS' }}
                    </h6>
                    <h2 class="header-title">@yield('page_title', 'Dashboard')</h2>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <a href="{{ route('hasil') }}" class="btn btn-primary btn-sm d-none d-md-inline-block mr-2">
                    <i class="mdi mdi-chart-bar mr-1"></i> Hasil Real-Time
                </a>

                <div class="dropdown d-inline-block ml-1">
                    <button type="button" class="btn header-item" id="page-header-user-dropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="rounded-circle header-profile-user"
                             src="{{ asset('admin/assets/images/users/avatar-1.jpg') }}"
                             alt="Avatar">
                        <span class="d-none d-sm-inline-block ml-1 font-weight-medium">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="badge badge-{{ auth()->user()->isSuperAdmin() ? 'danger' : 'info' }} ml-1 d-none d-md-inline-block">
                            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Panitia' }}
                        </span>
                        <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-header">
                            <h6 class="m-0">{{ auth()->user()->name }}</h6>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('admin.transaksi.index') }}">
                            <i class="mdi mdi-qrcode-scan mr-2 text-muted"></i> Paket &amp; Transaksi
                        </a>
                        <a class="dropdown-item" href="{{ route('Home') }}">
                            <i class="mdi mdi-web mr-2 text-muted"></i> Landing Page
                        </a>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('panitia.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="mdi mdi-logout mr-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>
