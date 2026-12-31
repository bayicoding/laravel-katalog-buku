@extends('layouts.app')

@section('judul', 'Laporan Penjualan')

@section('isi')
    <h1 class="h3 mb-3">Laporan Penjualan</h1>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-sm-auto">
            <label for="dari" class="form-label">Dari</label>
            <input type="date" id="dari" name="dari" value="{{ $dari->format('Y-m-d') }}" class="form-control">
        </div>
        <div class="col-sm-auto">
            <label for="sampai" class="form-label">Sampai</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="form-control">
        </div>
        <div class="col-sm-auto">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.excel', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]) }}" class="btn btn-outline-success">Unduh Excel</a>
        </div>
    </form>

    <div class="row g-3 mb-3">
        @foreach ($angka as $nama => $nilai)
            <div class="col-md-4">
                <div class="card card-body shadow-sm">
                    <span class="text-secondary">{{ $nama }}</span>
                    <strong class="fs-3">{{ $nilai }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-body shadow-sm h-100">
                <h2 class="h5">Omzet per bulan</h2>
                <div style="height: 280px">
                    <canvas id="grafik-omzet" role="img" aria-label="Grafik batang omzet per bulan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-body shadow-sm h-100">
                <h2 class="h5">Buku terlaris</h2>
                <ol class="list-group list-group-flush list-group-numbered">
                    @forelse ($terlaris as $item)
                        <li class="list-group-item px-0 d-flex">
                            <span class="ms-2 me-auto">{{ $item->judul }}</span>
                            <span class="text-secondary">{{ $item->terjual }} terjual</span>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">Belum ada penjualan.</li>
                    @endforelse
                </ol>
            </div>
        </div>
    </div>
@endsection

@push('skrip')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.4/dist/chart.umd.min.js"></script>
    <script>
        const rupiah = (nilai) => 'Rp' + nilai.toLocaleString('id-ID');

        new Chart(document.getElementById('grafik-omzet'), {
            type: 'bar',
            data: {
                labels: @json($label),
                datasets: [{ label: 'Omzet', data: @json($omzet), backgroundColor: '#198754', borderRadius: 4, maxBarThickness: 64 }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (titik) => rupiah(titik.parsed.y) } } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { callback: rupiah } } },
            },
        });
    </script>
@endpush
