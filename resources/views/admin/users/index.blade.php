@extends('layout.admin')

@section('content')
    <div class="smoot-content">
        <div class="user-container">

            {{-- Header Halaman --}}
            <div class="user-header">
                <h2><i class="fas fa-users"></i> Manajemen User</h2>
            </div>

            {{-- Notifikasi Alert Flash Message --}}
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Wrapper Utama Responsif --}}
            <div class="user-table-wrapper">
                <table class="user-table" id="dataTable">
                    <thead>
                        <tr>
                            <th>NAMA</th>
                            <th>EMAIL</th>
                            <th class="text-center">ROLE</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                {{-- Kolom Nama --}}
                                <td>
                                    <i class="fas fa-user text-muted me-1"></i> {{ $user->name }}
                                </td>

                                {{-- Kolom Email --}}
                                <td>
                                    <i class="fas fa-envelope text-muted me-1"></i> {{ $user->email }}
                                </td>

                                {{-- Kolom Badge Role --}}
                                <td class="text-center">
                                    <span class="badge {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                        <i class="fas {{ $user->role == 'admin' ? 'fa-user-shield' : 'fa-user' }}"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                {{-- Kolom Tombol Aksi (Dibuat sejajar sempurna) --}}
                                <td class="text-center">
                                    <div class="btn-action-group">

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-icon btn-edit"
                                            title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        {{-- Tombol Pemicu SweetAlert (Di luar form asli) --}}
                                        <button type="button" class="btn-icon btn-delete"
                                            onclick="confirmDelete({{ $user->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        {{-- Hidden Form khusus untuk pemrosesan submit DELETE secara aman --}}
                                        <form id="delete-form-{{ $user->id }}"
                                            action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Script SweetAlert Konfirmasi Hapus --}}
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data user akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d32f2f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true // Membuat posisi tombol Batal di kiri dan Hapus di kanan lebih intuitif
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
