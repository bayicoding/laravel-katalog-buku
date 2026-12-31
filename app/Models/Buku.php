<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('buku')]
#[Fillable(['kategori_id', 'judul', 'tahun_terbit', 'harga', 'stok', 'sampul', 'deskripsi'])]
class Buku extends Model
{
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penulis(): BelongsToMany
    {
        return $this->belongsToMany(Penulis::class, 'buku_penulis');
    }

    public function simpanPenulis(array $daftarNama): void
    {
        $daftarId = [];

        foreach ($daftarNama as $nama) {
            $daftarId[] = Penulis::firstOrCreate(['nama' => $nama])->id;
        }

        $this->penulis()->sync(array_unique($daftarId));
    }
}
