<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PP. Taman Baru</title>

    <!-- ICON -->
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>

<body>

    <div class="auth-card">

        <!-- HEADER -->
        <div class="auth-header">
            <h2>Welcome</h2>
            <p>Daftar dan mulai sekarang.</p>
        </div>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('register') }}" method="POST" autocomplete="off">
            @csrf

            <!-- FAKE INPUT -->
            <input type="text" id="fakeuser" name="fakeuser" style="display:none" autocomplete="username">
            <input type="password" id="fakepass" name="fakepass" style="display:none" autocomplete="new-password">

            <!-- NAMA -->
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="name" name="name" class="form-input"
                        placeholder="Nama sesuai ijazah" value="{{ old('name') }}" autocomplete="off" required>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" class="form-input"
                        placeholder="contoh@email.com" value="{{ old('email') }}" autocomplete="off" required>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" class="form-input"
                        placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <i class="fas fa-eye-slash toggle-password" onclick="togglePassword('password', this)"></i>
                </div>
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                        placeholder="Ulangi password" autocomplete="new-password" required>
                    <i class="fas fa-eye-slash toggle-password"
                        onclick="togglePassword('password_confirmation', this)"></i>
                </div>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn-auth">DAFTAR SEKARANG</button>
        </form>

        <!-- FOOTER -->
        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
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

</body>

</html>
