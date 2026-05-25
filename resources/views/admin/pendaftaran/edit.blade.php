@extends('layout.admin')

@section('content')
    <div class="admin-edit-container">

        <!-- =========================================================
        HEADER
        ========================================================= -->
        <div class="admin-edit-header">
            <h2>Edit Status Pendaftar</h2>
            <a href="{{ route('admin.pendaftar') }}" class="admin-edit-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <!-- =========================================================
        CARD
        ========================================================= -->
        <div class="admin-edit-card">
            <form method="POST" action="{{ route('admin.pendaftar.update', $p->id) }}">
                @csrf
                @method('PUT')

                <!-- =====================================================
                NAMA
                ===================================================== -->
                <div class="admin-edit-form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ $p->nama }}"
                        class="admin-edit-input">
                </div>

                <!-- =====================================================
                STATUS
                ===================================================== -->
                <div class="admin-edit-form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="admin-edit-input">
                        <option value="Diproses" {{ $p->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Diterima" {{ $p->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="Ditolak" {{ $p->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- =====================================================
                ACTION BUTTON
                ===================================================== -->
                <div class="admin-edit-action">
                    <button type="submit" class="admin-edit-btn">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
