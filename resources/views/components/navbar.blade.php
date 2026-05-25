<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader">
        <span></span>
    </div>
</div>
<header>
    <div class="navbar-container">
        <div class="logo">
            <a href="/">
                <img src="{{ asset('assets/img/mylogo.png') }}" alt="Logo Pondok">
            </a>
        </div>

        <button class="menu-toggle" onclick="toggleMenu()">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav id="mainNav">
            <ul class="nav-links" id="nav-menu">
                <li>
                    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                        Beranda
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="{{ request()->is('sejarah') || request()->is('vimis') ? 'active' : '' }}">
                        Profil <i class="fas fa-caret-down dropdown-indicator"></i>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a href="{{ route('sejarah') }}" class="{{ request()->is('sejarah') ? 'active' : '' }}">
                                Sejarah
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('vimis') }}" class="{{ request()->is('vimis') ? 'active' : '' }}">
                                Visi Misi
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('informasi_psb') }}"
                        class="{{ request()->routeIs('informasi_psb') ? 'active' : '' }}">
                        Informasi PSB
                    </a>
                </li>
                <li>
                    <a href="{{ route('pendaftaran') }}" class="{{ request()->is('pendaftaran') ? 'active' : '' }}">
                        Pendaftaran
                    </a>
                </li>

                <li>
                    <a href="{{ route('status') }}" class="{{ request()->is('status') ? 'active' : '' }}">
                        Cek Status
                    </a>
                </li>

                <li>
                    <a href="{{ route('kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">
                        Kontak
                    </a>
                </li>

                @auth
                    <li class="dropdown">
                        <a href="#" class="{{ request()->is('profile') ? 'active' : '' }}">
                            <i class="fas fa-user-circle"></i>
                            {{ auth()->user()->name }}
                            <i class="fas fa-caret-down dropdown-indicator"></i>
                        </a>
                        <ul class="submenu">
                            @if (auth()->user()->role == 'admin')
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-user-shield"></i>
                                        My Admin
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('profile') }}" class="{{ request()->is('profile') ? 'active' : '' }}">
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                @endauth

            </ul>
        </nav>
    </div>
</header>
