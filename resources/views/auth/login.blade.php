<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PP. Taman Baru</title>

    <!-- ICON -->
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="auth-card">

        <!-- HEADER -->
        <div class="auth-header">
            <h2>Welcome</h2>
            <p>Login untuk melanjutkan pendaftaran online.</p>
        </div>

        <!-- ALERT SUCCESS -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ALERT ERROR -->
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDASI -->
        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login') }}" method="POST" autocomplete="off">
            @csrf

            <!-- FAKE INPUT -->
            <input type="text" id="fakeuser" name="fakeuser" style="display:none" autocomplete="username">
            <input type="password" id="fakepass" name="fakepass" style="display:none" autocomplete="new-password">

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="Masukkan email Anda" value="{{ old('email') }}" autocomplete="off" required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••"
                        autocomplete="new-password" required>
                    <i class="fas fa-eye-slash toggle-password" onclick="togglePassword('password', this)"></i>
                </div>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn-auth">MASUK</button>
        </form>

        <!-- FOOTER -->
        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

    </div>

    <!-- TOGGLE PASSWORD -->
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>

    <!-- SWEET ALERT ERROR -->
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#dc2626'
            });
        </script>
    @endif

    <!-- SWEET ALERT SUCCESS -->
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonColor: '#16a34a'
            });
        </script>
    @endif

</body>

</html>
