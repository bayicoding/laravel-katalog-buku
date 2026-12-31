<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pesanan_item', timestamps: false)]
#[Fillable(['buku_id', 'judul', 'harga', 'jumlah'])]
class ItemPesanan extends Model
{
    public function subtotal(): int
    {
        return $this->harga * $this->jumlah;
    }
}
