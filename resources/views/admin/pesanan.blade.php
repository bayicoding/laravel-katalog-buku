@extends('layouts.app')

@section('judul', 'Kelola Pesanan')

@section('isi')
    <h1 class="h3 mb-3">Kelola Pesanan</h1>

    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link @if (! $statusDipilih) active @endif" href="{{ route('admin.pesanan.index') }}">Semua</a></li>
        @foreach (App\Enums\StatusPesanan::cases() as $status)
            <li class="nav-item"><a class="nav-link @if ($statusDipilih === $status) active @endif" href="{{ route('admin.pesanan.index', ['status' => $status->value]) }}">{{ $status->label() }}</a></li>
        @endforeach
    </ul>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPesanan as $pesanan)
                        <tr>
                            <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->nomor }}</a></td>
                            <td>{{ $pesanan->created_at->translatedFormat('j M Y, H:i') }}</td>
                            <td>{{ $pesanan->user->name }}</td>
                            <td>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $pesanan->status->warna() }}">{{ $pesanan->status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">Tidak ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $daftarPesanan->links() }}</div>
@endsection
