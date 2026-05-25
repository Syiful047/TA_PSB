@extends('layout.admin')
@section('content')
    <div class="smoot-content">
        <div class="msg-page">
            <div class="msg-container">

                <!-- PAGE TITLE -->
                <h1 class="msg-page-title">
                    <i class="fas fa-envelope-open-text"></i>
                    Pesan Masuk
                </h1>

                <!-- CARD -->
                <div class="msg-card">
                    @if (session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                showSuccess("{{ session('success') }}");
                            });
                        </script>
                    @endif

                    <!-- TABLE -->
                    <div class="msg-table-responsive">
                        <table class="msg-table">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA</th>
                                    <th>EMAIL</th>
                                    <th>SUBJEK</th>
                                    <th>TANGGAL</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kontaks as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong class="msg-text-bold">{{ $item->nama }}</strong>
                                        </td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->subjek }}</td>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-action-group">

                                                <!-- DETAIL -->
                                                <button type="button" class="btn-icon btn-detail msg-trigger-modal"
                                                    data-target="msg-modal-{{ $item->id }}" aria-label="Lihat Detail">

                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <!-- DELETE -->
                                                <button type="button" class="btn-icon btn-delete"
                                                    onclick="hapusPendaftar({{ $item->id }})" aria-label="Hapus Pesan">

                                                    <i class="fas fa-trash"></i>
                                                </button>

                                                <!-- FORM DELETE -->
                                                <form id="form-hapus-{{ $item->id }}"
                                                    action="{{ route('admin.pesan.hapus', $item->id) }}" method="POST"
                                                    style="display:none;">

                                                    @csrf
                                                    @method('DELETE')

                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="msg-table-empty">
                                            Belum ada data masuk
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========================================================
                    MODAL DETAIL PESAN
                    ========================================================= -->
        @foreach ($kontaks as $item)
            <div class="msg-modal" id="msg-modal-{{ $item->id }}">
                <div class="msg-modal-dialog">
                    <div class="msg-modal-content">

                        <!-- HEADER -->
                        <div class="msg-modal-header">
                            <h5 class="msg-modal-title">Detail Pesan</h5>
                            <button type="button" class="msg-close-btn msg-btn-close-modal" aria-label="Tutup Modal">
                                &times;
                            </button>
                        </div>

                        <!-- BODY -->
                        <div class="msg-modal-body">
                            <!-- NAMA -->
                            <div class="msg-detail-item">
                                <span class="msg-detail-label">Nama</span>
                                <p>{{ $item->nama }}</p>
                            </div>

                            <!-- EMAIL -->
                            <div class="msg-detail-item">
                                <span class="msg-detail-label">Email</span>
                                <p>{{ $item->email }}</p>
                            </div>

                            <!-- SUBJEK -->
                            <div class="msg-detail-item">
                                <span class="msg-detail-label">Subjek</span>
                                <p>{{ $item->subjek }}</p>
                            </div>

                            <!-- PESAN -->
                            <div class="msg-detail-item">
                                <span class="msg-detail-label">Pesan</span>
                                <div class="msg-detail-box">
                                    {{ $item->pesan }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- =========================================================
                    SCRIPT MODAL
        ========================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* OPEN MODAL */
            const openButtons = document.querySelectorAll('.msg-trigger-modal');
            openButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const modal = document.getElementById(targetId);

                    if (modal) {
                        modal.style.display = 'flex';
                        setTimeout(() => {
                            modal.classList.add('msg-show');
                        }, 10);
                        document.body.style.overflow = 'hidden';
                    }
                });
            });

            /* CLOSE MODAL BUTTON */
            const closeButtons = document.querySelectorAll('.msg-btn-close-modal');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const activeModal = this.closest('.msg-modal');
                    closeModal(activeModal);
                });
            });

            /* CLOSE CLICK OUTSIDE */
            window.addEventListener('click', function(event) {
                if (event.target.classList.contains('msg-modal')) {
                    closeModal(event.target);
                }
            });

            /* FUNCTION CLOSE MODAL */
            function closeModal(modal) {
                if (!modal) return;
                modal.classList.remove('msg-show');
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
                document.body.style.overflow = '';
            }
        });
    </script>
@endsection
