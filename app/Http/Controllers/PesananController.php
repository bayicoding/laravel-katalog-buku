<?php

namespace App\Http\Controllers;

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
}
