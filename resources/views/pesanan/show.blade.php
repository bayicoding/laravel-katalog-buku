@extends('layouts.app')

@section('judul', 'Pesanan '.$pesanan->nomor)

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Pesanan {{ $pesanan->nomor }}</h1>
        <span class="badge fs-6 text-bg-{{ $pesanan->status->warna() }}">{{ $pesanan->status->label() }}</span>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan->items as $item)
                            <tr>
                                <td>{{ $item->judul }}</td>
                                <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td class="text-end">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">Rp{{ number_format($pesanan->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-body shadow-sm">
                <h2 class="h5">Pengiriman</h2>
                <p class="mb-1"><strong>{{ $pesanan->nama_penerima }}</strong></p>
                <p class="mb-1">{{ $pesanan->telepon }}</p>
                <p class="mb-1">{!! nl2br(e($pesanan->alamat)) !!}</p>
                <p class="text-secondary mb-0">Dipesan {{ $pesanan->created_at->translatedFormat('j F Y, H:i') }}</p>
            </div>

            @if ($pesanan->status === App\Enums\StatusPesanan::Menunggu)
                <div class="card card-body shadow-sm mt-3">
                    <h2 class="h5">Pembayaran</h2>
                    <p class="mb-0">Transfer <strong>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</strong> ke Bank Contoh 000-111-222, lalu tulis <strong>{{ $pesanan->nomor }}</strong> di catatan transfer.</p>
                </div>
            @endif

            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('pesanan.invoice', $pesanan) }}" target="_blank" class="btn btn-outline-primary">Invoice PDF</a>

                @if (auth()->user()->adalahAdmin() && $pesanan->status->berikutnya())
                    <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST" class="d-grid">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="dari" value="{{ $pesanan->status->value }}">
                        <button type="submit" class="btn btn-primary">Tandai: {{ $pesanan->status->berikutnya()->label() }}</button>
                    </form>
                @endif

                @can('batalkan', $pesanan)
                    <form action="{{ route('pesanan.batalkan', $pesanan) }}" method="POST" class="d-grid" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-danger">Batalkan pesanan</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
@endsection
