<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <title>Visi-Misi - PP. Taman Baru</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vimis.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>

    @include('components.navbar')

    <div class="smoot-content">
        <main class="container">
            <section class="visi-misi-section">

                <h2>Visi & Misi</h2>

                <!-- VISI -->
                <div class="card visi">
                    <h3>Visi</h3>
                    <p>Membentuk lembaga yang mengajarkan agama Islam serta mengimplementasikannya dalam kehidupan
                        sehari-hari.</p>
                    <p>Memadukan antara sistem lama yang baik (Al-Qadim Al-Shalih) dengan sistem modern yang baik
                        (Al-Jadid
                        Al-Shalih).</p>
                </div>

                <!-- MISI -->
                <div class="card misi">
                    <h3>Misi</h3>
                    <ul>
                        <li>Mempersiapkan insan-insan yang berkarakter, sebagai Mutafaqqih Fi Al-Din dan memiliki
                            jiwa-jiwa
                            pemimpin yang baik dan istiqamah.</li>
                        <li>Mempersiapkan hamba-hamba Allah yang taqwa, berakhlak baik, tawadhu’, sederhana, berjiwa
                            besar,
                            dan berjiwa santri dalam status apapun.</li>
                    </ul>
                </div>

            </section>
        </main>
    </div>

    @include('components.footer')

    <script src="{{ asset('assets/js/navbar.js') }}"></script>

</body>

</html>
