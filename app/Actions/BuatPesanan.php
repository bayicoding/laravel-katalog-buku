<?php

namespace App\Actions;

use App\Models\Buku;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BuatPesanan
{
    public function jalankan(User $user, array $penerima): Pesanan
    {
        return DB::transaction(function () use ($user, $penerima) {
            $isi = $user->keranjang()->orderBy('buku_id')->lockForUpdate()->get();

            if ($isi->isEmpty()) {
                $this->tolak('Keranjangmu kosong.');
            }

            $daftarBuku = Buku::whereKey($isi->pluck('buku_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $pesanan = $user->pesanan()->create([
                ...$penerima,
                'total' => $isi->sum(fn ($item) => $daftarBuku[$item->buku_id]->harga * $item->jumlah),
            ]);

            foreach ($isi as $item) {
                $buku = $daftarBuku[$item->buku_id];

                if ($buku->stok < $item->jumlah) {
                    $this->tolak("Stok {$buku->judul} tidak cukup, sisa {$buku->stok}.");
                }

                $buku->decrement('stok', $item->jumlah);

                $pesanan->items()->create([
                    'buku_id' => $buku->id,
                    'judul' => $buku->judul,
                    'harga' => $buku->harga,
                    'jumlah' => $item->jumlah,
                ]);
            }

            $user->keranjang()->whereKey($isi->modelKeys())->delete();

            return $pesanan;
        }, attempts: 3);
    }

    private function tolak(string $pesan): never
    {
        throw ValidationException::withMessages(['keranjang' => $pesan])
            ->redirectTo(route('keranjang.index'));
    }
}
