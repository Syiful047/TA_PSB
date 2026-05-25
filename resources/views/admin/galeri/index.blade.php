@extends('layout.admin')

@section('content')
    <div class="smoot-content">
        <div class="admin-galeri">
            <div class="container-fluid">

                <!-- =========================================================
                            HEADER
                            ========================================================= -->
                <div class="header-with-icon mb-4">
                    <h2>
                        <i class="fas fa-images text-primary"></i>
                        Manajemen Galeri Kegiatan
                    </h2>
                    <p class="text-muted">
                        Tambah dan kelola dokumentasi aktivitas santri secara sistematis.
                    </p>
                </div>

                <!-- =========================================================
                            FORM TAMBAH DATA
                            ========================================================= -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">
                            <i class="fas fa-plus-circle"></i>
                            Tambah Foto Baru
                        </h5>

                        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <!-- JUDUL -->
                                <div class="col-md-6">
                                    <label for="judul" class="form-label fw-bold mt-3">Judul Foto</label>
                                    <input type="text" id="judul" name="judul" class="form-control"
                                        placeholder="Contoh: Kegiatan Pengajian Mingguan" required>
                                </div>

                                <!-- FOTO -->
                                <div class="col-md-6">
                                    <label for="foto" class="form-label fw-bold mt-3">Unggah Gambar Kegiatan</label>
                                    <input type="file" id="foto" name="foto" class="form-control"
                                        accept="image/*" required>
                                    <small class="text-muted d-block mt-1">Format: JPG/PNG, Max 2MB</small>
                                </div>

                                <!-- DESKRIPSI -->
                                <div class="col-12">
                                    <label for="deskripsi" class="form-label fw-bold mt-3">Deskripsi Foto</label>
                                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                                        placeholder="Tuliskan cerita singkat tentang foto ini..." required></textarea>
                                </div>
                            </div>

                            <!-- BUTTON -->
                            <div class="mt-4 text-end">
                                <button type="submit" class="btn-upload btn-primary px-4">
                                    <i class="fas fa-cloud-upload-alt me-1"></i> Simpan ke Galeri
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- =========================================================
                            TABLE DATA
                            ========================================================= -->
                <div class="table-container shadow-sm">
                    <div class="table-responsive">
                        <table class="admin-table table align-middle" id="dataTable">
                            <thead>
                                <tr>
                                    <th width="120">FOTO</th>
                                    <th>DETAIL KONTEN</th>
                                    <th width="150" class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="galeriTable">
                                @forelse($galeri as $g)
                                    <tr>
                                        <!-- FOTO -->
                                        <td>
                                            <div class="img-wrapper">
                                                <img src="{{ asset('storage/' . $g->foto) }}"
                                                    class="img-preview rounded shadow-sm" alt="{{ $g->judul }}"
                                                    style="width:100px; height:70px; object-fit:cover;">
                                            </div>
                                        </td>

                                        <!-- DETAIL -->
                                        <td>
                                            <div class="d-flex flex-column">
                                                <strong class="table-text-main text-dark">{{ $g->judul }}</strong>
                                                <small class="table-text-sub text-muted">
                                                    {{ \Illuminate\Support\Str::limit($g->deskripsi, 100) }}
                                                </small>
                                            </div>
                                        </td>

                                        <!-- AKSI -->
                                        <td class="text-center">

                                            <div class="btn-action-group justify-content-center">

                                                <!-- EDIT -->
                                                <button type="button" class="btn-icon btn-edit"
                                                    onclick="editGaleri('{{ $g->id }}')" title="Edit Data"
                                                    aria-label="Edit Galeri">

                                                    <i class="fa fa-edit"></i>
                                                </button>

                                                <!-- DELETE -->
                                                <form id="form-hapus-{{ $g->id }}"
                                                    action="{{ route('admin.galeri.delete', $g->id) }}" method="POST"
                                                    style="display:inline;">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="btn-icon btn-delete"
                                                        onclick="hapusGaleri({{ $g->id }})" title="Hapus"
                                                        aria-label="Hapus Galeri">

                                                        <i class="fas fa-trash"></i>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Belum ada data galeri.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- =========================================================
                                LOAD MORE
                                ========================================================= -->
                    @if ($galeri->hasMorePages())
                        <div class="load-more-wrapper">
                            <button id="loadMoreBtn" class="btn-load-more" data-page="2">Muat Lebih Banyak</button>
                        </div>
                    @endif
                </div>

            </div>

            <!-- =========================================================
                        MODAL EDIT
                        ========================================================= -->
            <div id="modalEdit" class="modal-custom">
                <div class="modal-box">
                    <!-- HEADER -->
                    <div class="modal-header">
                        <h4><i class="fas fa-edit"></i> Edit Galeri</h4>
                        <button type="button" onclick="closeModal()" class="btn-close"
                            aria-label="Tutup Modal">&times;</button>
                    </div>

                    <!-- FORM -->
                    <form id="formEditGaleri" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- JUDUL -->
                        <div class="form-group">
                            <label for="edit_judul">Judul Foto</label>
                            <input type="text" name="judul" id="edit_judul" required>
                        </div>

                        <!-- DESKRIPSI -->
                        <div class="form-group">
                            <label for="edit_deskripsi">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" rows="4" required></textarea>
                        </div>

                        <!-- FOTO -->
                        <div class="form-group">
                            <label for="edit_foto">Unggah Foto Baru</label>
                            <input type="file" id="edit_foto" name="foto">
                            <small class="text-muted d-block mt-1">*Kosongkan jika tidak ingin mengganti foto lama</small>
                        </div>

                        <!-- FOOTER -->
                        <div class="modal-footer">
                            <button type="button" onclick="closeModal()" class="btn-cancel">Batal</button>
                            <button type="submit" class="btn-save">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
