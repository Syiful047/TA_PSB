<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png">

    <!-- Title -->
    <title>Sejarah - PP. Taman Baru</title>

    <!-- CSS -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sejarah.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    @include('components.navbar')

    <div class="smoot-content">

        <!-- MAIN CONTENT -->
        <main class="container">
            <section class="sejarah-section">

                <h2>Sejarah Pondok Pesantren</h2>

                <p>
                    Pondok Pesantren Taman Baru Palenggiyan merupakan lembaga pendidikan Islam
                    yang didirikan oleh KH. Ahmad Musthafa bin Jama’ie pada tahun 1971 M
                    di Dusun Batu Lebar, Desa Palenggiyan, Sampang, Madura.
                    Pondok ini lahir dari semangat dakwah dan perjuangan beliau dalam
                    mengajarkan ilmu agama kepada masyarakat sekitar dengan penuh
                    kesederhanaan dan keikhlasan.
                </p>

                <!-- IMAGE -->
                <div class="sejarah-image">
                    <img src="{{ asset('assets/img/halaman2.png') }}" alt="Pondok Pesantren Taman Baru">
                    <p class="image-caption">Pondok Pesantren Taman Baru Palenggiyan</p>
                </div>

                <p>
                    Awal mula berdirinya pondok dimulai ketika KH. Ahmad Musthafa bersama
                    Nyai Bastiyah menempati sebuah lahan sederhana di daerah Palenggiyan.
                    Dengan kondisi yang sangat terbatas, beliau mulai mengajar Al-Qur’an
                    dan ilmu agama kepada masyarakat sekitar.
                    Dari tempat sederhana yang dipenuhi pepohonan dan tanaman hijau inilah
                    lahir nama <strong>“Taman Baru”</strong>.
                </p>

                <p>
                    Pada tahun 1971 M, beberapa santri pertama datang untuk belajar kepada
                    KH. Ahmad Musthafa. Kehadiran para santri tersebut menjadi awal berdirinya
                    Madrasah Taman Baru. Seiring berjalannya waktu, jumlah murid dan santri
                    terus bertambah sehingga masyarakat bersama-sama membantu membangun
                    langgar dan madrasah sebagai pusat kegiatan belajar mengajar.
                </p>

                <p>
                    Pondok Pesantren Taman Baru terus berkembang dari masa ke masa.
                    Tidak hanya mengajarkan pendidikan agama, pondok ini juga membuka
                    berbagai lembaga pendidikan formal dan nonformal seperti
                    LPKA, SMP Taman Baru, serta MA Taman Baru.
                    Sistem pendidikan yang diterapkan memadukan nilai-nilai keislaman,
                    akhlak, dan pendidikan umum agar santri mampu menghadapi perkembangan zaman.
                </p>

                <p>
                    Setelah wafatnya KH. Ahmad Musthafa pada tahun 2019 M,
                    perjuangan dan pengembangan pondok dilanjutkan oleh
                    KH. Zarkasyi Musthafa dan KH. Umarul Faruq Musthafa.
                    Hingga saat ini Pondok Pesantren Taman Baru tetap menjadi pusat
                    pendidikan Islam yang aktif dalam membina generasi berilmu,
                    berakhlak mulia, dan berjiwa santri.
                </p>

                <!-- TOKOH PONDOK -->
                <div class="tokoh-section">

                    <h3>Pendiri & Pengasuh Pondok</h3>

                    <div class="tokoh-wrapper">

                        <!-- Pendiri -->
                        <div class="tokoh-card">
                            <img src="{{ asset('assets/img/kh.jpeg') }}" alt="KH Ahmad Musthafa">
                            <h4>KH. Ahmad Musthafa bin Jama’ie</h4>
                            <p>Pendiri Pondok Pesantren Taman Baru</p>
                        </div>

                        <!-- Pengasuh -->
                        <div class="tokoh-card">
                            <img src="{{ asset('assets/img/kh1.jpeg') }}" alt="KH Zarkasyi Musthafa">
                            <h4>KH. Zarkasyi Musthafa</h4>
                            <p>Pengasuh Pondok Putra</p>
                        </div>

                        <!-- Pengasuh -->
                        <div class="tokoh-card">
                            <img src="{{ asset('assets/img/kh2.jpeg') }}" alt="KH Umarul Faruq Musthafa">
                            <h4>KH. Umarul Faruq Musthafa</h4>
                            <p>Pengasuh Pondok Putri</p>
                        </div>

                    </div>

                </div>

            </section>
        </main>
    </div>

    <!-- FOOTER -->
    @include('components.footer')

    <!-- JS -->
    <script src="{{ asset('assets/js/navbar.js') }}"></script>

</body>

</html>
