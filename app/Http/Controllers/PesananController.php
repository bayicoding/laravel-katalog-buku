<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        return view('pesanan.index', [
            'daftarPesanan' => $request->user()->pesanan()->withSum('items', 'jumlah')->latest('id')->paginate(10),
        ]);
    }

    #[Authorize('view', 'pesanan')]
    public function show(Pesanan $pesanan)
    {
        return view('pesanan.show', ['pesanan' => $pesanan->load('items')]);
    }

    #[Authorize('view', 'pesanan')]
    public function invoice(Pesanan $pesanan)
    {
        return $pesanan->invoice()->stream("invoice-{$pesanan->nomor}.pdf");
    }

    #[Authorize('batalkan', 'pesanan')]
    public function batalkan(Pesanan $pesanan)
    {
        if (! $pesanan->ubahStatus(StatusPesanan::Menunggu, StatusPesanan::Batal)) {
            return back()->with('gagal', 'Status pesanan ini sudah berubah.');
        }

        return back()->with('sukses', 'Pesanan dibatalkan. Stok buku sudah dikembalikan.');
    }
}
