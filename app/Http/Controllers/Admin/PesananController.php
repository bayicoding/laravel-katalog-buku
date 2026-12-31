<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->enum('status', StatusPesanan::class);

        $daftarPesanan = Pesanan::with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan', [
            'daftarPesanan' => $daftarPesanan,
            'statusDipilih' => $status,
        ]);
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $dari = $request->enum('dari', StatusPesanan::class);
        $ke = $dari?->berikutnya();

        if (! $ke || ! $pesanan->ubahStatus($dari, $ke)) {
            return back()->with('gagal', 'Status pesanan ini sudah berubah. Periksa lagi.');
        }

        return back()->with('sukses', "{$pesanan->nomor} sekarang: {$ke->label()}.");
    }
}
