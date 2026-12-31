<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        $daftar = [
            ['Resep Rumahan Nusantara', 'Masakan', 'Sari Wulandari', 2024, 75000],
            ['Petualangan Kiko si Kucing', 'Anak', 'Bagas Pratama', 2023, 55000],
            ['Belajar PHP dari Nol', 'Komputer', 'Dimas Saputra', 2025, 120000],
            ['Hujan di Stasiun Tua', 'Novel', 'Ratna Kusuma', 2022, 78000],
            ['Sepeda Merah Milik Kakek', 'Novel', 'Ratna Kusuma', 2021, 69000],
            ['Sambal dari Lima Pulau', 'Masakan', 'Sari Wulandari', 2022, 68000],
            ['Kiko dan Balon Terakhir', 'Anak', 'Bagas Pratama', 2025, 58000],
            ['Belajar MySQL Sambil Ngopi', 'Komputer', 'Dimas Saputra', 2026, 99000],
            ['Surat untuk Hujan', 'Novel', 'Ratna Kusuma', 2024, 82000],
            ['Warung Digital Pertamaku', 'Komputer', 'Yoga Permana', 2024, 110000],
            ['Layang-layang di Atas Sawah', 'Novel', 'Intan Maheswari', 2020, 64000],
            ['Bekal Sekolah Seminggu', 'Masakan', 'Yoga Permana', 2023, 52000],
        ];

        foreach ($daftar as [$judul, $kategori, $penulis, $tahun, $harga]) {
            $buku = Buku::firstOrCreate(['judul' => $judul], [
                'kategori_id' => Kategori::where('nama', $kategori)->value('id'),
                'tahun_terbit' => $tahun,
                'harga' => $harga,
                'deskripsi' => "Buku contoh berjudul $judul.",
            ]);

            if ($buku->wasRecentlyCreated) {
                $buku->simpanPenulis([$penulis]);
            }
        }
    }
}
