<?php

namespace Tests\Feature;

use App\Enums\Peran;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penulis;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pengunjung;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@example.com')->first();
        $this->pengunjung = User::factory()->create();
    }

    private function isianBuku(array $ubah = []): array
    {
        return [
            'judul' => 'Buku Uji',
            'kategori_id' => Kategori::first()->id,
            'penulis' => 'Sari Wulandari, Penulis Baru',
            'tahun_terbit' => 2025,
            'harga' => 50000,
            'stok' => 5,
            'deskripsi' => 'Uji.',
            ...$ubah,
        ];
    }

    public function test_register_membuat_pengunjung_dan_langsung_login(): void
    {
        $this->post('/register', [
            'name' => 'Alya', 'email' => 'alya@example.com', 'peran' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/buku');

        $this->assertAuthenticated();
        $alya = User::where('email', 'alya@example.com')->first();
        $this->assertSame(Peran::Pengunjung, $alya->peran);
        $this->assertTrue(Hash::check('rahasia123', $alya->password));
    }

    public function test_login_logout_dan_kembali_ke_halaman_tujuan(): void
    {
        $this->get('/buku/create')->assertRedirect('/login');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'rahasia123'])->assertRedirect('/buku/create');
        $this->assertAuthenticatedAs($this->admin);
        $this->get('/login')->assertRedirect('/buku');
        $this->post('/logout')->assertRedirect('/buku');
        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'admin@example.com', 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'rahasia123'])->assertStatus(429);
    }

    public function test_hak_akses_setiap_peran(): void
    {
        $buku = Buku::first();
        $kategori = Kategori::first();
        $khususAdmin = [
            ['get', '/buku/create'], ['post', '/buku'], ['get', "/buku/{$buku->id}/edit"],
            ['put', "/buku/{$buku->id}"], ['delete', "/buku/{$buku->id}"],
            ['get', '/dashboard'], ['get', '/kategori'], ['get', '/kategori/create'], ['post', '/kategori'],
            ['get', "/kategori/{$kategori->id}/edit"], ['put', "/kategori/{$kategori->id}"], ['delete', "/kategori/{$kategori->id}"],
        ];

        $this->get('/buku')->assertOk()->assertDontSee('Tambah Buku');
        $this->get("/buku/{$buku->id}")->assertOk();
        $this->get('/profil')->assertRedirect('/login');

        foreach ($khususAdmin as [$cara, $alamat]) {
            $this->$cara($alamat)->assertRedirect('/login');
        }

        $this->actingAs($this->pengunjung);
        $this->get('/buku')->assertOk()->assertDontSee('Tambah Buku')->assertDontSee('Ya, hapus');
        $this->get('/profil')->assertOk();

        foreach ($khususAdmin as [$cara, $alamat]) {
            $this->$cara($alamat)->assertForbidden();
        }

        $this->actingAs($this->admin);
        $this->get('/buku')->assertOk()->assertSee('Tambah Buku')->assertSee('Ya, hapus');

        foreach ($khususAdmin as [$cara, $alamat]) {
            if ($cara === 'get') {
                $this->get($alamat)->assertOk();
            }
        }
    }

    public function test_pencarian_filter_dan_urutan(): void
    {
        $this->get('/buku?kata=kiko')->assertSee('Petualangan Kiko')->assertDontSee('Resep Rumahan');
        $this->get('/buku?kata=ratna')->assertSee('Surat untuk Hujan')->assertDontSee('Resep Rumahan');

        $masakan = Kategori::where('nama', 'Masakan')->first()->id;
        $this->get("/buku?kata=yoga&kategori={$masakan}")->assertSee('Bekal Sekolah')->assertDontSee('Warung Digital');

        $this->get('/buku?urut=termurah')->assertSeeInOrder(['Bekal Sekolah', 'Petualangan Kiko', 'Kiko dan Balon']);
        $this->get('/buku?urut=password')->assertOk();
        $this->get('/buku?urut=judul&kategori='.Kategori::where('nama', 'Novel')->first()->id)->assertOk();
        $this->get('/buku?urut=judul')->assertSee('urut=judul&amp;page=2', false);
    }

    public function test_buku_dengan_banyak_penulis(): void
    {
        $this->actingAs($this->admin);
        $jumlahAwal = Penulis::count();

        $this->post('/buku', $this->isianBuku())->assertRedirect('/buku');
        $buku = Buku::where('judul', 'Buku Uji')->first();
        $this->assertEqualsCanonicalizing(['Sari Wulandari', 'Penulis Baru'], $buku->penulis->pluck('nama')->all());
        $this->assertSame($jumlahAwal + 1, Penulis::count());

        $this->put("/buku/{$buku->id}", $this->isianBuku(['penulis' => 'Yoga Permana, Yoga Permana,']))->assertRedirect('/buku');
        $this->assertSame(['Yoga Permana'], $buku->fresh()->penulis->pluck('nama')->all());

        foreach ([' , ,', '', str_repeat('a', 101), ['x']] as $salah) {
            $this->post('/buku', $this->isianBuku(['penulis' => $salah]))->assertSessionHasErrors('penulis');
        }

        $this->delete("/buku/{$buku->id}")->assertRedirect('/buku');
        $this->assertDatabaseMissing('buku_penulis', ['buku_id' => $buku->id]);
    }

    public function test_crud_kategori(): void
    {
        $this->actingAs($this->admin);

        $this->post('/kategori', ['nama' => 'Novel'])->assertSessionHasErrors('nama');
        $this->post('/kategori', ['nama' => 'Komik'])->assertRedirect('/kategori');
        $komik = Kategori::where('nama', 'Komik')->first();
        $this->put("/kategori/{$komik->id}", ['nama' => 'Komik'])->assertSessionHasNoErrors();
        $this->delete("/kategori/{$komik->id}")->assertSessionHas('sukses');
        $this->assertModelMissing($komik);

        $novel = Kategori::where('nama', 'Novel')->first();
        $this->delete("/kategori/{$novel->id}")->assertSessionHas('gagal');
        $this->assertModelExists($novel);
    }

    public function test_profil_dan_password(): void
    {
        $this->actingAs($this->pengunjung);

        $this->put('/profil', ['name' => 'Nama Baru', 'email' => $this->pengunjung->email, 'peran' => 'admin'])->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $this->pengunjung->fresh()->name);
        $this->assertFalse($this->pengunjung->fresh()->adalahAdmin());
        $this->put('/profil', ['name' => 'X', 'email' => 'admin@example.com'])->assertSessionHasErrors('email');

        $baru = ['password' => 'baru12345', 'password_confirmation' => 'baru12345'];
        $this->put('/profil/password', ['password_lama' => 'salah', ...$baru])->assertSessionHasErrors('password_lama');
        $this->put('/profil/password', ['password_lama' => 'password', ...$baru])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baru12345', $this->pengunjung->fresh()->password));
    }
}
