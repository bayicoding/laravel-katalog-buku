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
        </div>
    </div>
@endsection
