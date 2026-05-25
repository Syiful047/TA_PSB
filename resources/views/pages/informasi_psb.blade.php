<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png">

    <title>Informasi PSB - PP. Taman Baru</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/informasi_psb.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    @include('components.navbar')
    <div class="smoot-content">
        <!-- HEADER -->
        <section class="page-header">
            <h1>Informasi Pendaftaran Santri Baru</h1>
            <p>Silakan baca informasi berikut sebelum melakukan pendaftaran</p>
        </section>

        <!-- MAIN CONTENT -->
        <section class="container grid-container">

            <!-- =======================
             BROSUR PENDAFTARAN
        ======================== -->
            <div class="card text-center highlight">
                <h2>Brosur Pendaftaran</h2>

                <div class="brosur-container">
                    <img src="{{ asset('assets/img/brosur.jpeg') }}" alt="Brosur Pondok">
                </div>

                <p class="brosur-text">
                    Unduh brosur untuk informasi lengkap mengenai pondok pesantren.
                </p>

                <a href="{{ asset('assets/file/brosur.pdf') }}" class="btn btn-primary" target="_blank">
                    Download Brosur
                </a>
            </div>

            <!-- =======================
             INFORMASI PENDAFTARAN
        ======================== -->
            <div class="card full-card">
                <h2>Informasi Pendaftaran</h2>

                <!-- METODE -->
                <div class="section-block">
                    <h3><i class="fas fa-edit"></i> Metode Pendaftaran</h3>

                    <!-- ONLINE -->
                    <div class="metode">
                        <h4><i class="fas fa-globe"></i> Pendaftaran Online</h4>
                        <ol>
                            <li>
                                Mengisi formulir pendaftaran online yang telah disediakan.
                            </li>
                            <li>
                                Mengunggah dokumen persyaratan seperti
                                KK, Akta Kelahiran, dan ijazah/SKL.
                            </li>
                            <li>
                                Menunggu konfirmasi dari panitia penerimaan santri baru.
                            </li>
                            <li>
                                Pembayaran administrasi dilakukan secara langsung
                                di Pondok Pesantren Taman Baru.
                            </li>
                            <li>
                                Santri resmi terdaftar setelah proses pembayaran
                                dan daftar ulang selesai dilakukan.
                            </li>
                        </ol>
                    </div>

                    <!-- OFFLINE -->
                    <div class="metode">
                        <h4><i class="fas fa-school"></i> Pendaftaran Offline</h4>
                        <ol>
                            <li>
                                Datang langsung ke Pondok Pesantren Taman Baru.
                            </li>
                            <li>
                                Mengisi formulir pendaftaran yang telah disediakan panitia.
                            </li>
                            <li>
                                Menyerahkan berkas persyaratan pendaftaran.
                            </li>
                            <li>
                                Melakukan pembayaran administrasi secara langsung
                                di sekretariat pondok.
                            </li>
                            <li>
                                Menerima bukti pendaftaran dan informasi daftar ulang.
                            </li>
                        </ol>
                    </div>

                </div>

                <!-- SYARAT -->
                <div class="section-block">
                    <h3><i class="fas fa-clipboard-list"></i> Syarat Pendaftaran</h3>
                    <ul>
                        <li>Fotokopi Akta Kelahiran</li>
                        <li>Fotokopi Kartu Keluarga</li>
                        <li>Fotokopi Ijazah</li>
                        <li>Pas Foto 3x4</li>
                        <li>Surat Sehat</li>
                    </ul>
                </div>

                <!-- BIAYA -->
                <div class="section-block">
                    <h3><i class="fas fa-money-bill-wave"></i> Biaya</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Uang Pendaftaran</td>
                                <td>Rp100.000</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>SPP Bulanan / Iuran Pondok</td>
                                <td>Rp20.000</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Biaya Makan 1 Bulan</td>
                                <td>Rp230.000</td>
                            </tr>

                            <tr>
                                <td>4</td>
                                <td>Seragam Pondok</td>
                                <td>Rp250.000</td>
                            </tr>

                            <tr>
                                <td>5</td>
                                <td>Seragam Sekolah</td>
                                <td>Rp200.000</td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2"><strong>Total</strong></td>
                                <td><strong>Rp800.000</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- JADWAL -->
                <div class="section-block">
                    <h3><i class="fas fa-calendar-alt"></i> Jadwal Pendaftaran</h3>

                    <div class="jadwal-container">

                        <div class="jadwal-item">
                            <h4><i class="fas fa-globe"></i> Pendaftaran Online</h4>
                            <p><strong>Januari - Juli 2026</strong></p>
                            <span>Dibuka 24 jam melalui website</span>
                        </div>

                        <div class="jadwal-item">
                            <h4><i class="fas fa-school"></i> Pendaftaran Offline</h4>
                            <p><strong>Januari - Juli 2026</strong></p>
                            <span>Senin - Sabtu (08.00 - 15.00 WIB)</span>
                        </div>

                    </div>
                </div>

            </div>

        </section>
    </div>
    <!-- FOOTER -->
    @include('components.footer')

    <!-- JS -->
    <script src="{{ asset('assets/js/navbar.js') }}"></script>

</body>

</html>
