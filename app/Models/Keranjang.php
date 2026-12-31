<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('keranjang')]
#[Fillable(['buku_id', 'jumlah'])]
class Keranjang extends Model
{
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function subtotal(): int
    {
        return $this->buku->harga * $this->jumlah;
    }
}
