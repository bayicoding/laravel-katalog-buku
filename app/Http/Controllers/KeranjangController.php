<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index(Request $request)
    {
        $isi = $request->user()->keranjang()->with('buku')->orderBy('id')->get();

        return view('keranjang.index', [
            'isi' => $isi,
            'total' => $isi->sum(fn ($item) => $item->subtotal()),
        ]);
    }

    public function store(Request $request, Buku $buku)
    {
        $jumlah = $this->jumlahDari($request);
        $item = $request->user()->keranjang()->firstOrNew(['buku_id' => $buku->id]);
        $jumlahBaru = $item->jumlah + $jumlah;

        if ($jumlahBaru > $buku->stok) {
            return back()->with('gagal', "Stok {$buku->judul} tidak cukup, sisa {$buku->stok}.");
        }

        $item->jumlah = $jumlahBaru;
        $item->save();

        return redirect()->route('keranjang.index')->with('sukses', "{$buku->judul} masuk ke keranjang.");
    }

    public function update(Request $request, Buku $buku)
    {
        $jumlah = $this->jumlahDari($request);

        if ($jumlah > $buku->stok) {
            return back()->with('gagal', "Stok {$buku->judul} tidak cukup, sisa {$buku->stok}.");
        }

        $request->user()->keranjang()->where('buku_id', $buku->id)->update(['jumlah' => $jumlah]);

        return back()->with('sukses', 'Jumlah berhasil diubah.');
    }

    public function destroy(Request $request, Buku $buku)
    {
        $request->user()->keranjang()->where('buku_id', $buku->id)->delete();

        return back()->with('sukses', "{$buku->judul} dikeluarkan dari keranjang.");
    }

    private function jumlahDari(Request $request): int
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'between:1,1000'],
        ], [
            'required' => 'Jumlah wajib diisi.',
            'integer' => 'Jumlah harus berupa angka bulat.',
            'between' => 'Jumlah harus antara :min dan :max.',
        ]);

        return (int) $data['jumlah'];
    }
}
