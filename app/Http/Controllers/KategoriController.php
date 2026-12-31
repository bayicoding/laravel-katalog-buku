<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriRequest;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $daftarKategori = Kategori::withCount('buku')->orderBy('nama')->get();

        return view('kategori.index', ['daftarKategori' => $daftarKategori]);
    }

    public function create()
    {
        return view('kategori.form', ['kategori' => new Kategori]);
    }

    public function store(KategoriRequest $request)
    {
        Kategori::create($request->validated());

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', ['kategori' => $kategori]);
    }

    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $jumlah = $kategori->buku()->count();

        if ($jumlah > 0) {
            return back()->with('gagal', "Kategori {$kategori->nama} masih punya {$jumlah} buku. Pindahkan bukunya dulu.");
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }
}
