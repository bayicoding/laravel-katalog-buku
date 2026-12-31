<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class StokSeeder extends Seeder
{
    public function run(): void
    {
        Buku::where('stok', 0)->update(['stok' => 10]);

        Buku::where('judul', 'Hujan di Stasiun Tua')->update(['stok' => 1]);
        Buku::where('judul', 'Bekal Sekolah Seminggu')->update(['stok' => 0]);
    }
}
