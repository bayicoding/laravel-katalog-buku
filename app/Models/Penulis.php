<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('penulis')]
#[Fillable(['nama'])]
class Penulis extends Model
{
    public function buku(): BelongsToMany
    {
        return $this->belongsToMany(Buku::class, 'buku_penulis');
    }
}
