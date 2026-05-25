<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin - PP. Taman Baru</title>
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pendaftaran/pendaftaran_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pendaftaran/pendaftaran_edit.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pendaftaran/pendaftaran_show.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/galeri/galeri_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/kontak/kontak_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/users/users_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/users/users_edit.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/btn_global.css') }}">
</head>

<body>

    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">
                <img src="{{ asset('assets/img/mylogo.png') }}" alt="Taman Baru">
            </div>

            <ul>
                <!-- DASHBOARD -->
                <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-th-large"></i> Dashboard
                    </a>
                </li>

                <!-- 🔥 MENU PESAN MASUK BARU (Gunakan route bawaan Anda) -->
                <li class="{{ request()->routeIs('admin.kontak') ? 'active' : '' }}">
                    <a href="{{ route('admin.kontak') }}">
                        <i class="fas fa-envelope"></i> Pesan Masuk
                    </a>
                </li>

                <!-- PENDAFTARAN -->
                <li class="{{ Route::is('admin.pendaftar*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pendaftar') }}">
                        <i class="fas fa-user-graduate"></i> Pendaftaran
                    </a>
                </li>

                <!-- GALERI -->
                <li class="{{ Route::is('admin.galeri*') ? 'active' : '' }}">
                    <a href="{{ route('admin.galeri') }}">
                        <i class="fas fa-images"></i> Kelola Galeri
                    </a>
                </li>

                <!-- USER -->
                <li class="{{ Route::is('admin.users*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users') }}">
                        <i class="fas fa-user-cog"></i> Manajemen User
                    </a>
                </li>

                <!-- LOGOUT -->
                <li class="logout-item">
                    <a href="/">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </li>
            </ul>
        </aside>

        <!-- CONTENT -->
        <main class="content">

            <!-- TOPBAR -->
            <header class="topbar">
                <!-- SEARCH -->
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari data...">
                </div>

                <!-- PROFILE -->
                <div class="admin-profile">
                    <div class="admin-info text-end">
                        @auth
                            <span class="admin-name">{{ auth()->user()->name }}</span>
                            <span class="admin-role">{{ auth()->user()->role }}</span>
                        @endauth
                    </div>
                    @auth
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=008080&color=fff"
                            alt="Profile">
                    @else
                        <img src="https://ui-avatars.com/api/?name=Admin&background=008080&color=fff" alt="Profile">
                    @endauth
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <div class="page-content">
                @yield('content')
            </div>

        </main>

    </div>

    <!-- SCRIPTS -->
    @yield('scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/admin_alert.js') }}"></script>
    <script src="{{ asset('assets/js/admin_galeri.js') }}"></script>

    <!-- ALERT SUCCESS -->
    @if (session('success'))
        <script>
            showSuccess(@json(session('success')));
        </script>
    @endif

    <!-- SEARCH TABLE -->
    <script>
        const searchInput = document.getElementById('searchInput');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll('#dataTable tr');

                rows.forEach(function(row) {
                    let text = row.innerText.toLowerCase();
                    if (text.includes(filter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    </script>

</body>

</html>
