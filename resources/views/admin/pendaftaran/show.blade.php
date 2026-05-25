@extends('layout.admin')

@section('content')
    <div class="admin-show-container">

        <!-- =========================================================
        HEADER
        ========================================================= -->
        <div class="admin-show-header">
            <h2>Detail Pendaftar</h2>
            <a href="{{ route('admin.pendaftar') }}" class="admin-show-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <!-- =========================================================
        CARD
        ========================================================= -->
        <div class="admin-show-card">

            <!-- =====================================================
            PROFILE HEADER
            ===================================================== -->
            <div class="admin-show-profile">
                <!-- INFO -->
                <div>
                    <h3>{{ $pendaftar->nama }}</h3>
                    <span
                        class="badge-status {{ $pendaftar->status == 'Diterima' ? 'badge-success' : ($pendaftar->status == 'Ditolak' ? 'badge-danger' : 'badge-warning') }}">
                        {{ $pendaftar->status }}
                    </span>
                </div>

                <!-- FOTO -->
                <div class="admin-show-photo">
                    @if ($pendaftar->foto)
                        <img src="{{ asset('storage/' . $pendaftar->foto) }}" alt="Foto {{ $pendaftar->nama }}">
                    @else
                        <div class="admin-show-no-photo">No Photo</div>
                    @endif
                </div>
            </div>

            <!-- =====================================================
            DATA PENDAFTAR
            ===================================================== -->
            <div class="admin-show-grid">
                <!-- NIK -->
                <div class="admin-show-item">
                    <span class="admin-show-label">NIK</span>
                    <p>{{ $pendaftar->nik }}</p>
                </div>

                <!-- TTL -->
                <div class="admin-show-item">
                    <span class="admin-show-label">Tempat, Tanggal Lahir</span>
                    <p>{{ $pendaftar->tempat_lahir }}, {{ $pendaftar->tanggal_lahir }}</p>
                </div>

                <!-- JK -->
                <div class="admin-show-item">
                    <span class="admin-show-label">Jenis Kelamin</span>
                    <p>{{ $pendaftar->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>

                <!-- HP -->
                <div class="admin-show-item">
                    <span class="admin-show-label">No HP</span>
                    <p>{{ $pendaftar->hp }}</p>
                </div>

                <!-- ALAMAT -->
                <div class="admin-show-item full">
                    <span class="admin-show-label">Alamat</span>
                    <p>{{ $pendaftar->alamat }}</p>
                </div>

                <!-- ORTU -->
                <div class="admin-show-item full">
                    <span class="admin-show-label">Orang Tua</span>
                    <p>{{ $pendaftar->ortu }}</p>
                </div>
            </div>

            <!-- =====================================================
            DOKUMEN
            ===================================================== -->
            <div class="admin-show-doc">
                <h4>Dokumen</h4>
                <div class="admin-show-doc-grid">
                    <!-- KK -->
                    <div class="admin-show-doc-card">
                        <span class="doc-title">KK</span>
                        @if ($pendaftar->kk)
                            <img src="{{ asset('storage/' . $pendaftar->kk) }}" alt="Dokumen KK">
                        @else
                            <span class="doc-empty">Tidak ada</span>
                        @endif
                    </div>

                    <!-- AKTA -->
                    <div class="admin-show-doc-card">
                        <span class="doc-title">Akta</span>
                        @if ($pendaftar->akta)
                            <img src="{{ asset('storage/' . $pendaftar->akta) }}" alt="Dokumen Akta">
                        @else
                            <span class="doc-empty">Tidak ada</span>
                        @endif
                    </div>

                    <!-- IJAZAH -->
                    <div class="admin-show-doc-card">
                        <span class="doc-title">Ijazah</span>
                        @if ($pendaftar->ijazah)
                            <img src="{{ asset('storage/' . $pendaftar->ijazah) }}" alt="Dokumen Ijazah">
                        @else
                            <span class="doc-empty">Tidak ada</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
