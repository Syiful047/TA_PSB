<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <title>Kontak - PP. Taman Baru</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/kontak.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>

    @include('components.navbar')

    <div class="smoot-content">
        <main class="container">
            <section class="kontak-section">
                <h2>Hubungi Kami</h2>

                <div class="kontak-grid">
                    <!-- INFO KONTAK -->
                    <div class="kontak-info">
                        <h3>Informasi Kontak</h3>
                        <p>
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Alamat:</strong><br>
                            Jl. Taman Baru, Kedungdung, Sampang, Jawa Timur
                        </p>

                        <p>
                            <i class="fas fa-phone"></i>
                            <strong>Telepon:</strong><br>
                            0812-3456-7890
                        </p>

                        <p>
                            <i class="fas fa-envelope"></i>
                            <strong>Email:</strong><br>
                            info@tamanbaru.sch.id
                        </p>

                        <p>
                            <i class="fas fa-clock"></i>
                            <strong>Jam Operasional:</strong><br>
                            Senin - Sabtu (08.00 - 16.00)
                        </p>
                    </div>

                    <!-- FORM -->
                    <div class="kontak-form">
                        <h3>Kirim Pesan</h3>

                        @if (session('success'))
                            <p style="color: green; margin-bottom:10px;">
                                {{ session('success') }}
                            </p>
                        @endif

                        <form action="{{ route('kontak.kirim') }}" method="POST">
                            @csrf

                            <!-- NAMA -->
                            <label for="nama" class="sr-only">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" placeholder="Nama Lengkap"
                                autocomplete="name" required>

                            <!-- EMAIL -->
                            <label for="email" class="sr-only">Email</label>
                            <input type="email" id="email" name="email" placeholder="Email" autocomplete="email"
                                required>

                            <!-- SUBJEK -->
                            <label for="subjek" class="sr-only">Subjek</label>
                            <input type="text" id="subjek" name="subjek" placeholder="Subjek" required>

                            <!-- PESAN -->
                            <label for="pesan" class="sr-only">Pesan</label>
                            <textarea id="pesan" name="pesan" placeholder="Tulis pesan Anda..." required></textarea>

                            <button type="submit">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @include('components.footer')

    <script src="{{ asset('assets/js/navbar.js') }}"></script>

</body>

</html>
