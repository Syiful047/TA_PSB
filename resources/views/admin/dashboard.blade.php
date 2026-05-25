@extends('layout.admin')
{{-- php artisan serve --host=0.0.0.0 --port=8000 --}}
@section('content')
    <div class="admin-dashboard">

        <h2 class="judul-dashboard"><i class="fas fa-home"></i> Dashboard Admin</h2>

        <div class="dashboard-cards">
            <div class="dashboard-card card-total">
                <h4>Total Pendaftar</h4>
                <p>{{ $total }}</p>
            </div>

            <div class="dashboard-card card-diterima">
                <h4>Diterima</h4>
                <p>{{ $diterima }}</p>
            </div>

            <div class="dashboard-card card-ditolak">
                <h4>Ditolak</h4>
                <p>{{ $ditolak }}</p>
            </div>

            <div class="dashboard-card card-proses">
                <h4>Diproses</h4>
                <p>{{ $proses }}</p>
            </div>
        </div>

        <div class="chart-container">
            <canvas id="chartPendaftar" data-chart='@json([$diterima, $ditolak, $proses])'>
            </canvas>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const canvas = document.getElementById('chartPendaftar');
        const dataPendaftar = JSON.parse(canvas.dataset.chart);

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Diterima', 'Ditolak', 'Diproses'],
                datasets: [{
                    data: dataPendaftar,
                    backgroundColor: [
                        '#1b5e20',
                        '#dc2626',
                        '#f59e0b'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                weight: '600'
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
