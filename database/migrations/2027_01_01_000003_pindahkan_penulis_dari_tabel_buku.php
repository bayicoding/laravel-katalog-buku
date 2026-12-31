<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('buku')->get() as $buku) {
            DB::table('penulis')->insertOrIgnore([
                'nama' => $buku->penulis,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('buku_penulis')->insert([
                'buku_id' => $buku->id,
                'penulis_id' => DB::table('penulis')->where('nama', $buku->penulis)->value('id'),
            ]);
        }

        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('penulis');
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('penulis', 100)->default('')->after('judul');
        });

        foreach (DB::table('buku')->pluck('id') as $id) {
            $nama = DB::table('penulis')
                ->join('buku_penulis', 'penulis.id', '=', 'buku_penulis.penulis_id')
                ->where('buku_id', $id)
                ->orderBy('penulis.id')
                ->value('nama');

            DB::table('buku')->where('id', $id)->update(['penulis' => $nama ?? '']);
        }

        DB::table('buku_penulis')->delete();
        DB::table('penulis')->delete();
    }
};
