<?php

namespace Database\Seeders;

use App\Enums\StatusPesanan;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;

class PesananContohSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBuku = Buku::orderBy('id')->get();
        $nama = ['Bima Aditya', 'Citra Lestari', 'Galih Nugroho'];

        foreach ($nama as $urutan => $namaPembeli) {
            $pembeli = User::firstOrCreate(
                ['email' => 'pembeli'.($urutan + 1).'@example.com'],
                ['name' => $namaPembeli, 'password' => 'rahasia123'],
            );

            if ($pembeli->pesanan()->exists()) {
                continue;
            }

            for ($i = 0; $i < 12; $i++) {
                $pilihan = $daftarBuku->nth(4, ($i + $urutan) % 4)->take(1 + $i % 3);
                $jumlah = 1 + ($i + $urutan) % 2;

                $pesanan = $pembeli->pesanan()->make([
                    'nama_penerima' => $namaPembeli,
                    'telepon' => '0812 0000 000'.$urutan,
                    'alamat' => 'Jalan Contoh Nomor '.($urutan + 1).', Kota Contoh',
                    'total' => $pilihan->sum('harga') * $jumlah,
                ]);

                $pesanan->status = $i === 5 ? StatusPesanan::Batal : StatusPesanan::Selesai;
                $pesanan->created_at = now()->subDays(3 + $i * 13 + $urutan * 4);
                $pesanan->save();

                foreach ($pilihan as $buku) {
                    $pesanan->items()->create([
                        'buku_id' => $buku->id,
                        'judul' => $buku->judul,
                        'harga' => $buku->harga,
                        'jumlah' => $jumlah,
                    ]);
                }
            }
        }
    }
}
