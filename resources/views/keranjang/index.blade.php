@extends('layouts.app')

@section('judul', 'Keranjang')

@section('isi')
    <h1 class="h3 mb-3">Keranjang</h1>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    @if ($isi->isEmpty())
        <div class="card card-body shadow-sm text-center py-5">
            <p class="text-secondary">Keranjangmu masih kosong.</p>
            <div><a href="{{ route('buku.index') }}" class="btn btn-primary">Cari buku</a></div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($isi as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('buku.show', $item->buku) }}">{{ $item->buku->judul }}</a>
                                    @if ($item->jumlah > $item->buku->stok)
                                        <br><small class="text-danger">{{ $item->buku->stok > 0 ? 'Stok tinggal '.$item->buku->stok.'. Kurangi jumlahnya.' : 'Stok habis. Keluarkan dari keranjang.' }}</small>
                                    @endif
                                </td>
                                <td>Rp{{ number_format($item->buku->harga, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.update', $item->buku) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $item->buku->stok }}" aria-label="Jumlah {{ $item->buku->judul }}" class="form-control form-control-sm" style="width: 80px">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Ubah</button>
                                    </form>
                                </td>
                                <td class="text-end">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('keranjang.destroy', $item->buku) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Keluarkan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">Rp{{ number_format($total, 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="text-end mt-3">
            <a href="{{ route('checkout.create') }}" class="btn btn-success">Lanjut ke checkout</a>
        </div>
    @endif
@endsection
