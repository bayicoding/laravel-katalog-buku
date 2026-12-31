<?php

namespace App\Http\Controllers;

use App\Actions\BuatPesanan;
use App\Http\Requests\CheckoutRequest;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $isi = $request->user()->keranjang()->with('buku')->orderBy('id')->get();

        if ($isi->isEmpty()) {
            return redirect()->route('keranjang.index')->with('gagal', 'Keranjangmu masih kosong.');
        }

        return view('checkout', [
            'isi' => $isi,
            'total' => $isi->sum(fn ($item) => $item->subtotal()),
        ]);
    }

    public function store(CheckoutRequest $request, BuatPesanan $buatPesanan)
    {
        $pesanan = $buatPesanan->jalankan($request->user(), $request->validated());

        return redirect()->route('pesanan.show', $pesanan)->with('sukses', 'Pesanan berhasil dibuat.');
    }
}
