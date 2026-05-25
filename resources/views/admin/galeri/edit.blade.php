<!-- @extends('layout.admin')

@section('content')
    <div class="page-content">
        <div class="header-with-icon">
            <h2><i class="fas fa-edit"></i> Edit Galeri</h2>
            <p>Perbarui informasi foto atau deskripsi galeri.</p>
        </div>

        <div class="form-card">
            <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Judul Galeri</label>
                    <input type="text" name="judul" class="form-control" value="{{ $galeri->judul }}" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ $galeri->deskripsi }}</textarea>
                </div>

                <div class="form-group">
                    <label>Foto Saat Ini</label><br>
                    <img src="{{ asset('storage/' . $galeri->foto) }}" class="img-preview" style="width: 200px; height: auto; margin-bottom: 10px;">
                    <br>
                    <label>Ganti Foto (Kosongkan jika tidak ingin ganti)</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-upload">Simpan Perubahan</button>
                    <a href="{{ route('admin.galeri') }}" class="btn-detail" style="background: #ccc; color: #333; text-decoration: none; padding: 12px 20px; border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection -->
