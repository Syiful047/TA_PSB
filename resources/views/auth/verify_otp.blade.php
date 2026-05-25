<!DOCTYPE html>
<html lang="id">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - PP. Taman Baru</title>

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(180deg, #0b7a1f 0%, #04510f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .otp-card {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .otp-card h2 {
            margin-bottom: 10px;
            color: #2e7d32;
        }

        .otp-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .otp-input {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            text-align: center;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            transition: 0.2s;
        }

        .otp-input:focus {
            border-color: #2e7d32;
            outline: none;
        }

        .btn-verify {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-verify:hover {
            transform: translateY(-2px);
        }

        .alert {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
        }

        @media (max-width: 480px) {
            .otp-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="otp-card">

        <h2><i class="fas fa-shield-alt"></i> Verifikasi OTP</h2>

        {{-- 🔥 Pesan sukses dari register --}}
        @if (session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }} <br>
                Silakan cek email Anda lalu masukkan kode OTP di bawah.
            </div>
        @endif

        {{-- 🔥 Error --}}
        @if (session('error'))
            <div class="alert alert-error">
                ❌ {{ session('error') }}
            </div>
        @endif

        <p>Masukkan kode OTP yang telah dikirim ke email Anda</p>

        <form method="POST" action="{{ route('otp.verifikasi') }}">
            @csrf

            <input type="text" name="otp" class="otp-input" placeholder="Contoh: 123456" required>

            <button type="submit" class="btn-verify">
                Verifikasi Sekarang
            </button>
        </form>

    </div>

</body>

</html>
