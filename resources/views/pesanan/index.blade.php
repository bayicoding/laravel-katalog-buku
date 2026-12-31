@extends('layouts.app')

@section('judul', 'Pesanan Saya')

@section('isi')
    <h1 class="h3 mb-3">Pesanan Saya</h1>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Tanggal</th>
                        <th>Isi</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPesanan as $pesanan)
                        <tr>
                            <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->nomor }}</a></td>
                            <td>{{ $pesanan->created_at->translatedFormat('j F Y, H:i') }}</td>
                            <td>{{ $pesanan->items_sum_jumlah }} buku</td>
                            <td>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $pesanan->status->warna() }}">{{ $pesanan->status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $daftarPesanan->links() }}</div>
@endsection
