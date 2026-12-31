<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DokumenPdf;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

#[Table('pesanan')]
#[Fillable(['nama_penerima', 'telepon', 'alamat', 'total'])]
class Pesanan extends Model
{
    protected $attributes = [
        'status' => 'menunggu',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPesanan::class,
        ];
    }

    protected function nomor(): Attribute
    {
        return Attribute::get(fn () => 'TB-'.str_pad($this->id, 5, '0', STR_PAD_LEFT));
    }

    #[Scope]
    protected function terjual(Builder $query, Carbon $dari, Carbon $sampai): void
    {
        $query->whereIn('status', [StatusPesanan::Dibayar, StatusPesanan::Dikirim, StatusPesanan::Selesai])
            ->whereBetween('created_at', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemPesanan::class);
    }

    public function invoice(): DokumenPdf
    {
        return Pdf::loadView('pdf.invoice', ['pesanan' => $this])->setPaper('a4');
    }

    public function ubahStatus(StatusPesanan $dari, StatusPesanan $ke): bool
    {
        return DB::transaction(function () use ($dari, $ke) {
            $pesanan = self::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if ($pesanan->status !== $dari) {
                return false;
            }

            if ($ke === StatusPesanan::Batal) {
                foreach ($pesanan->items()->orderBy('buku_id')->get() as $item) {
                    Buku::whereKey($item->buku_id)->increment('stok', $item->jumlah);
                }
            }

            $this->status = $ke;

            return $this->save();
        }, attempts: 3);
    }
}
