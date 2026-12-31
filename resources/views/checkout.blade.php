@extends('layouts.app')

@section('judul', 'Checkout')

@section('isi')
    <h1 class="h3 mb-3">Checkout</h1>

    <div class="row g-3">
        <div class="col-lg-7">
            <form action="{{ route('checkout.store') }}" method="POST" class="card card-body shadow-sm" novalidate>
                @csrf
                <h2 class="h5 mb-3">Dikirim ke mana?</h2>

                <div class="mb-3">
                    <label for="nama_penerima" class="form-label">Nama penerima</label>
                    <input type="text" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', auth()->user()->name) }}" autocomplete="name" class="form-control @error('nama_penerima') is-invalid @enderror">
                    @error('nama_penerima') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" autocomplete="tel" class="form-control @error('telepon') is-invalid @enderror">
                    @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" autocomplete="street-address" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div>
                    <button type="submit" class="btn btn-success">Buat pesanan</button>
                    <a href="{{ route('keranjang.index') }}" class="btn btn-link">Kembali ke keranjang</a>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card card-body shadow-sm">
                <h2 class="h5">Ringkasan</h2>
                <ul class="list-group list-group-flush">
                    @foreach ($isi as $item)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>{{ $item->buku->judul }} <small class="text-secondary">x{{ $item->jumlah }}</small></span>
                            <span>Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                    <li class="list-group-item px-0 d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
