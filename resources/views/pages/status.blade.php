<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <title>Status - PP. Taman Baru</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/status.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    @include('components.navbar')

    <div class="smoot-content">
        <div class="status-container">
            <div class="status-card">

                <!-- HEADER -->
                <h2>Cek Status Pendaftaran</h2>
                <p>Masukkan NIK Anda</p>

                <!-- FORM -->
                @auth
                    <form action="{{ route('status') }}" method="GET">
                        <div class="form-check">
                            <label for="nik" class="sr-only">NIK</label>
                            <input type="text" id="nik" name="nik" placeholder="Masukkan NIK Anda"
                                value="{{ request('nik') }}" autocomplete="off" required>
                            <button type="submit">Cek Status</button>
                        </div>
                    </form>
                @else
                    <div class="form-check">
                        <label for="nik_guest" class="sr-only">NIK</label>
                        <input type="text" id="nik_guest" name="nik_guest" placeholder="Masukkan NIK Anda"
                            autocomplete="off" disabled>
                        <button type="button" id="btnCekStatus">Cek Status</button>
                    </div>
                @endauth

                <!-- HASIL STATUS -->
                @auth
                    @if (request()->has('nik'))
                        @if ($pendaftar)
                            <!-- STATUS DIPROSES -->
                            @if ($pendaftar->status == 'Diproses')
                                <div class="status-result status-proses">
                                    <h3>Status: Sedang Diproses</h3>
                                    <p>Halo <strong>{{ $pendaftar->nama }}</strong>, data Anda sedang diverifikasi.</p>
                                </div>

                                <!-- STATUS DITERIMA -->
                            @elseif($pendaftar->status == 'Diterima')
                                <div class="status-result status-diterima">
                                    <h3>Status: Diterima 🎉</h3>
                                    <p>Selamat <strong>{{ $pendaftar->nama }}</strong>! Anda diterima.</p>
                                </div>

                                <!-- STATUS DITOLAK -->
                            @elseif($pendaftar->status == 'Ditolak')
                                <div class="status-result status-ditolak">
                                    <h3>Status: Ditolak</h3>
                                    <p>Mohon maaf <strong>{{ $pendaftar->nama }}</strong>, belum diterima.</p>
                                </div>
                            @endif

                            <!-- DETAIL DATA -->
                            <div class="status-detail">
                                <h4>
                                    <i class="fa-solid fa-user"></i> Data Pendaftar
                                </h4>

                                <div class="detail-grid">
                                    <p class="item-nama"><strong>Nama:</strong> {{ $pendaftar->nama }}</p>
                                    <p class="item-nik"><strong>NIK:</strong> {{ $pendaftar->nik }}</p>
                                    <p class="item-ttl"><strong>TTL:</strong> {{ $pendaftar->tempat_lahir }},
                                        {{ $pendaftar->tanggal_lahir }}</p>
                                    <p class="item-jk"><strong>Jenis Kelamin:</strong>
                                        {{ $pendaftar->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                    <p class="item-ortu"><strong>Orang Tua:</strong> {{ $pendaftar->ortu }}</p>
                                    <p class="item-hp"><strong>No HP:</strong> {{ $pendaftar->hp }}</p>
                                    <p class="item-pendidikan"><strong>Pendidikan:</strong> {{ $pendaftar->pendidikan }}
                                    </p>
                                    <p class="item-alamat" style="grid-column: span 2;"><strong>Alamat:</strong>
                                        {{ $pendaftar->alamat }}</p>
                                </div>
                            </div>

                            <!-- BERKAS -->
                            <div class="status-berkas">
                                <h4>
                                    <i class="fa-solid fa-folder-open"></i> Berkas Pendaftaran
                                </h4>

                                <div class="berkas-grid">
                                    <!-- KIRI -->
                                    <div class="berkas-kiri">
                                        <!-- KK -->
                                        <div class="berkas-item">
                                            <p><i class="fa-solid fa-id-card"></i> KK</p>
                                            @if ($pendaftar->kk)
                                                <a href="{{ asset('storage/' . $pendaftar->kk) }}"
                                                    target="_blank">Lihat</a>
                                            @else
                                                <span>Tidak ada</span>
                                            @endif
                                        </div>

                                        <!-- AKTA -->
                                        <div class="berkas-item">
                                            <p><i class="fa-solid fa-file-lines"></i> Akta</p>
                                            @if ($pendaftar->akta)
                                                <a href="{{ asset('storage/' . $pendaftar->akta) }}"
                                                    target="_blank">Lihat</a>
                                            @else
                                                <span>Tidak ada</span>
                                            @endif
                                        </div>

                                        <!-- IJAZAH -->
                                        <div class="berkas-item">
                                            <p><i class="fa-solid fa-graduation-cap"></i> Ijazah</p>
                                            @if ($pendaftar->ijazah)
                                                <a href="{{ asset('storage/' . $pendaftar->ijazah) }}"
                                                    target="_blank">Lihat</a>
                                            @else
                                                <span>Tidak ada</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- KANAN -->
                                    <div class="berkas-kanan">
                                        <div class="berkas-item">
                                            <p><i class="fa-solid fa-image"></i> Foto</p>
                                            @if ($pendaftar->foto)
                                                <img src="{{ asset('storage/' . $pendaftar->foto) }}">
                                            @else
                                                <span>Tidak ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- DATA TIDAK DITEMUKAN -->
                            <div class="status-result status-ditolak">
                                <h3>Data Tidak Ditemukan</h3>
                                <p>NIK tidak terdaftar.</p>
                            </div>
                        @endif
                    @endif
                @endauth

            </div>
        </div>
    </div>

    @include('components.footer')

    <!-- NAVBAR -->
    <script src="{{ asset('assets/js/navbar.js') }}"></script>

    <!-- ALERT LOGIN -->
    <script>
        const btnStatus = document.getElementById('btnCekStatus');

        if (btnStatus) {
            btnStatus.addEventListener('click', function() {
                Swal.fire({
                    title: 'Login Dulu!',
                    text: 'Silakan login terlebih dahulu sebelum cek status.',
                    icon: 'warning',
                    confirmButtonText: 'Login Sekarang',
                    cancelButtonText: 'Batal',
                    showCancelButton: true,
                    confirmButtonColor: '#2e7d32',
                    cancelButtonColor: '#d33'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('login') }}";
                    }
                });
            });
        }
    </script>

</body>

</html>
