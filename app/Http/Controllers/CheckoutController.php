<?php

namespace App\Http\Controllers;

use App\Actions\BuatPesanan;
use App\Http\Requests\CheckoutRequest;
use App\Mail\PesananDibuat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        Mail::to($request->user())->send(new PesananDibuat($pesanan));

        return redirect()->route('pesanan.show', $pesanan)->with('sukses', 'Pesanan berhasil dibuat.');
    }
}
