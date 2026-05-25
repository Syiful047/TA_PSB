@extends('layout.admin')
@section('content')
    <div class="smoot-content">
        <div class="pendaftaran-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="user-header">
                    <h2><i class="fas fa-id-card-alt"></i> Data Pendaftar</h2>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-wrapper">
                <table class="admin-table" id="dataTable">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>AKUN</th>
                            <th>NIK</th>
                            <th>STATUS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td style="font-weight: 600;">{{ $d->nama }}</td>
                                <td>
                                    {{ $d->user->name ?? '-' }}
                                    <br>
                                    <small>
                                        {{ $d->user->email ?? '-' }}
                                    </small>
                                </td>
                                <td>{{ $d->nik }}</td>
                                <td>
                                    <span
                                        class="badge-status {{ $d->status == 'Diterima' ? 'status-diterima' : ($d->status == 'Ditolak' ? 'status-ditolak' : 'status-proses') }}">
                                        {{ $d->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-action-group justify-content-center">

                                        <a href="{{ route('admin.pendaftar.show', $d->id) }}" class="btn-icon btn-detail"
                                            title="Detail">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.pendaftar.edit', $d->id) }}" class="btn-icon btn-edit"
                                            title="Edit Status">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <button type="button" class="btn-icon btn-delete"
                                            onclick="hapusPendaftar({{ $d->id }})" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>

                                    </div>

                                    <form id="form-hapus-{{ $d->id }}"
                                        action="{{ route('admin.pendaftar.delete', $d->id) }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
