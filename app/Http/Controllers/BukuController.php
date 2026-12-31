<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuRequest;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $kata = $request->query('kata');
        $kategori = $request->query('kategori');

        [$kolom, $arah] = match ($request->query('urut')) {
            'judul' => ['judul', 'asc'],
            'termurah' => ['harga', 'asc'],
            'termahal' => ['harga', 'desc'],
            default => ['id', 'desc'],
        };

        $daftarBuku = Buku::with(['kategori', 'penulis'])
            ->when($kata, function ($query) use ($kata) {
                $query->where(function ($query) use ($kata) {
                    $query->where('judul', 'like', "%{$kata}%")
                        ->orWhereHas('penulis', fn ($query) => $query->where('nama', 'like', "%{$kata}%"));
                });
            })
            ->when($kategori, fn ($query) => $query->where('kategori_id', $kategori))
            ->orderBy($kolom, $arah)
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('buku.index', [
            'daftarBuku' => $daftarBuku,
            'daftarKategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    #[Authorize('create', Buku::class)]
    public function create()
    {
        return view('buku.create', [
            'buku' => new Buku,
            'daftarKategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    #[Authorize('create', Buku::class)]
    public function store(BukuRequest $request)
    {
        $data = $request->safe()->except('penulis');

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        DB::transaction(function () use ($data, $request) {
            $buku = Buku::create($data);
            $buku->simpanPenulis($request->daftarPenulis());
        });

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        return view('buku.show', ['buku' => $buku]);
    }

    #[Authorize('update', 'buku')]
    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
            'daftarKategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    #[Authorize('update', 'buku')]
    public function update(BukuRequest $request, Buku $buku)
    {
        $data = $request->safe()->except('penulis');
        $sampulLama = $buku->sampul;

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        DB::transaction(function () use ($buku, $data, $request) {
            $buku->update($data);
            $buku->simpanPenulis($request->daftarPenulis());
        });

        if ($request->hasFile('sampul') && $sampulLama) {
            Storage::disk('public')->delete($sampulLama);
        }

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil diperbarui.');
    }

    #[Authorize('delete', 'buku')]
    public function destroy(Buku $buku)
    {
        $buku->delete();

        if ($buku->sampul) {
            Storage::disk('public')->delete($buku->sampul);
        }

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil dihapus.');
    }
}
