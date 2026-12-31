<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $daftarKategori = Kategori::withCount('buku')->orderBy('nama')->get();

        return view('dashboard', [
            'angka' => [
                'Buku' => Buku::count(),
                'Kategori' => $daftarKategori->count(),
                'Penulis' => Penulis::count(),
                'Pengguna' => User::count(),
            ],
            'label' => $daftarKategori->pluck('nama'),
            'jumlah' => $daftarKategori->pluck('buku_count'),
            'bukuTerbaru' => Buku::with('kategori')->latest('id')->take(5)->get(),
        ]);
    }
}
