@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <h1 class="h3 mb-3">Dashboard</h1>

    <div class="row g-3 mb-3">
        @foreach ($angka as $nama => $nilai)
            <div class="col-6 col-lg-3">
                <div class="card card-body shadow-sm">
                    <span class="text-secondary">{{ $nama }}</span>
                    <strong class="fs-2">{{ $nilai }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-body shadow-sm h-100">
                <h2 class="h5">Jumlah buku per kategori</h2>
                <div style="height: 280px">
                    <canvas id="grafik-kategori" role="img" aria-label="Grafik batang jumlah buku per kategori"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-body shadow-sm h-100">
                <h2 class="h5">Buku terbaru</h2>
                <ul class="list-group list-group-flush">
                    @forelse ($bukuTerbaru as $buku)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <a href="{{ route('buku.show', $buku) }}">{{ $buku->judul }}</a>
                            <span class="badge text-bg-info">{{ $buku->kategori->nama }}</span>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">Belum ada buku.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('skrip')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.4/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafik-kategori'), {
            type: 'bar',
            data: {
                labels: @json($label),
                datasets: [{ label: 'Jumlah buku', data: @json($jumlah), backgroundColor: '#0d6efd', borderRadius: 4, maxBarThickness: 64 }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    </script>
@endpush
