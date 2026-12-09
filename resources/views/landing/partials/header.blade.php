<!-- header -->
<header id="home" class="header-area">
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-3">
                        <div class="logo">
                            <a href="{{ route('Home') }}">
                                <img src="{{ asset('landing/img/logo/logo.png') }}" alt="E-Voting OSIS">
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-7 col-lg-9">
                        <div class="responsive"><i class="icon dripicons-align-right"></i></div>

                        <div class="main-menu text-right text-xl-center">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class="{{ request()->routeIs('Home') ? 'active' : '' }}">
                                        <a href="{{ route('Home') }}">Beranda</a>
                                    </li>

                                    <li>
                                        <a href="{{ route('Home') }}#tata-cara">Tata Cara</a>
                                    </li>

                                    <li class="{{ request()->routeIs('paket.*') || request()->routeIs('payment.*') ? 'active' : '' }}">
                                        <a href="{{ route('Home') }}#paket-langganan">Paket</a>
                                    </li>

                                    <li class="{{ request()->routeIs('kandidat') ? 'active' : '' }}">
                                        <a href="{{ route('kandidat') }}">Paslon</a>
                                    </li>

                                    <li class="{{ request()->routeIs('hasil') ? 'active' : '' }}">
                                        <a href="{{ route('hasil') }}">Hasil</a>
                                    </li>

                                    @auth
                                        <li class="{{ request()->routeIs('AdminDashboard') ? 'active' : '' }}">
                                            <a href="{{ route('AdminDashboard') }}">Panel Admin</a>
                                        </li>
                                    @else
                                        <li class="{{ request()->routeIs('panitia.login') ? 'active' : '' }}">
                                            <a href="{{ route('panitia.login') }}">Login Panitia</a>
                                        </li>
                                    @endauth

                                    <li class="d-xl-none {{ request()->routeIs('voter.gate') || request()->routeIs('bilik-suara') ? 'active' : '' }}">
                                        <a href="{{ session()->has('voting_role') ? route('bilik-suara') : route('voter.gate') }}">
                                            {{ session()->has('voting_role') ? 'Bilik Suara' : 'Masuk Token' }}
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="col-xl-3 text-right d-none d-xl-block">
                        <div class="header-btn second-header-btn">
                            @auth
                                <form action="{{ route('panitia.logout') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn" style="padding: 14px 24px;">
                                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                        Keluar ({{ \Illuminate\Support\Str::limit(auth()->user()->name, 10) }})
                                    </button>
                                </form>
                            @elseif (session()->has('voting_role'))
                                <a href="{{ route('bilik-suara') }}" class="btn" style="padding: 14px 24px;">
                                    <i class="far fa-check-square" aria-hidden="true"></i>
                                    Bilik Suara
                                </a>
                            @else
                                <a href="{{ route('voter.gate') }}" class="btn" style="padding: 14px 24px;">
                                    <i class="fas fa-key" aria-hidden="true"></i>
                                    Masuk Bilik Suara
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header-end -->
