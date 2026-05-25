<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <title>Pendaftaran - PP. Taman Baru</title>
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pendaftaran.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    @include('components.navbar')
    <div class="smoot-content">
        <div class="container-form">
            <div class="form-card">
                <!-- HEADER -->
                <h2>Pendaftaran Santri Baru</h2>
                <p>Silakan isi data dengan lengkap</p>

                <!-- ERROR NIK -->
                @if (session('error_nik'))
                    <div
                        style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                        <strong>Pendaftaran Gagal!</strong>
                        {{ session('error_nik') }}
                        <br>
                        <small>
                            Silakan cek status pendaftaran Anda di menu
                            <a href="{{ route('status') }}">Cek Status</a>.
                        </small>
                    </div>
                @endif

                <!-- SUCCESS -->
                @if (session('success'))
                    <div
                        style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- VALIDASI -->
                @if ($errors->any())
                    <div
                        style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM -->
                <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- JIKA BELUM LOGIN -->
                    @guest
                        <fieldset disabled class="form-disabled">
                        @endguest

                        <!-- DATA DIRI -->
                        <h3>Data Diri</h3>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
                                    value="{{ old('nama') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nik">NIK / NISN</label>
                                <input type="number" id="nik" name="nik" placeholder="Masukkan NIK / NISN"
                                    value="{{ old('nik') }}" required>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir"
                                    value="{{ old('tempat_lahir') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir') }}" required>
                            </div>
                        </div>

                        <!-- JK -->
                        <div class="form-group">
                            <label for="jk">Jenis Kelamin</label>
                            <select id="jk" name="jk" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <!-- ALAMAT -->
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        </div>

                        <!-- ORTU -->
                        <h3>Data Orang Tua</h3>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="ortu">Nama Orang Tua</label>
                                <input type="text" id="ortu" name="ortu" value="{{ old('ortu') }}"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="hp">No HP</label>
                                <input type="number" id="hp" name="hp" value="{{ old('hp') }}"
                                    required>
                            </div>
                        </div>

                        <!-- PENDIDIKAN -->
                        <h3>Pendidikan</h3>
                        <div class="form-group">
                            <label for="pendidikan">Pendidikan Terakhir</label>
                            <select id="pendidikan" name="pendidikan" required>
                                <option value="">-- Pilih --</option>
                                <option value="SD" {{ old('pendidikan') == 'SD' ? 'selected' : '' }}>SD/MI</option>
                                <option value="SMP" {{ old('pendidikan') == 'SMP' ? 'selected' : '' }}>SMP/MTs
                                </option>
                                <option value="SMA" {{ old('pendidikan') == 'SMA' ? 'selected' : '' }}>SMA/MA
                                </option>
                            </select>
                        </div>

                        <!-- BERKAS -->
                        <h3>Upload Berkas</h3>
                        <div class="upload-box">
                            <label for="kk">Upload KK</label>
                            <input type="file" id="kk" name="kk" accept="image/*,.pdf" required>
                        </div>

                        <div class="upload-box">
                            <label for="akte">Upload Akta</label>
                            <input type="file" id="akte" name="akta" accept="image/*,.pdf" required>
                        </div>

                        <div class="upload-box">
                            <label for="ijazah">Upload Ijazah</label>
                            <input type="file" id="ijazah" name="ijazah" accept="image/*,.pdf" required>
                        </div>

                        <div class="upload-box">
                            <label for="foto">Upload Foto</label>
                            <input type="file" id="foto" name="foto" accept="image/*" required>
                        </div>

                        <!-- PENUTUP FIELDSET -->
                        @guest
                        </fieldset>
                    @endguest

                    <!-- BUTTON -->
                    @auth
                        <button type="submit" class="btn-submit">Daftar Sekarang</button>
                    @else
                        <a href="{{ route('login') }}" class="btn-submit btn-login-link no-loader" id="btnDaftar">Daftar
                            Sekarang</a>
                    @endauth
                </form>
            </div>
        </div>
    </div>

    @include('components.footer')

    <!-- JS -->
    <script src="{{ asset('assets/js/navbar.js') }}"></script>

    <!-- ALERT LOGIN -->
    <script>
        const btn = document.getElementById('btnDaftar');

        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Login Dulu!',
                    text: 'Silakan login terlebih dahulu sebelum mendaftar.',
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
