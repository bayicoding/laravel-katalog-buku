<?php

namespace Tests\Feature;

use App\Enums\StatusPesanan;
use App\Exports\PenjualanExport;
use App\Mail\PesananDibuat;
use App\Mail\PesananDikirim;
use App\Models\Buku;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\BukuSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Excel as Format;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class TokoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $alya;

    private Buku $satu;

    private Buku $dua;

    private array $penerima = ['nama_penerima' => 'Alya', 'telepon' => '0812 3456 789', 'alamat' => 'Jalan Melati 1'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([AdminSeeder::class, BukuSeeder::class]);
        $this->admin = User::where('email', 'admin@example.com')->first();
        $this->alya = User::factory()->create();
        [$this->satu, $this->dua] = Buku::orderBy('id')->take(2)->get();
        $this->satu->update(['stok' => 5]);
        $this->dua->update(['stok' => 1]);
        Mail::fake();
    }

    private function pesan(int $jumlah = 2): Pesanan
    {
        $this->actingAs($this->alya)->post("/keranjang/{$this->satu->id}", ['jumlah' => $jumlah])->assertSessionHas('sukses');
        $this->post('/checkout', $this->penerima)->assertSessionHasNoErrors();

        return Pesanan::latest('id')->first();
    }

    public function test_keranjang_mengikuti_stok(): void
    {
        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 1])->assertRedirect('/login');
        $this->actingAs($this->alya);

        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 3])->assertRedirect('/keranjang');
        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 3])->assertSessionHas('gagal');
        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 2])->assertSessionHas('sukses');
        $this->assertSame(5, $this->alya->keranjang()->sole()->jumlah);

        $this->put("/keranjang/{$this->satu->id}", ['jumlah' => 6])->assertSessionHas('gagal');

        foreach ([0, -1, 'x', ''] as $salah) {
            $this->put("/keranjang/{$this->satu->id}", ['jumlah' => $salah])->assertSessionHasErrors('jumlah');
        }

        $this->actingAs($this->admin)->delete("/keranjang/{$this->satu->id}");
        $this->assertSame(1, $this->alya->keranjang()->count());

        $this->actingAs($this->alya)->delete("/keranjang/{$this->satu->id}");
        $this->assertSame(0, $this->alya->keranjang()->count());
    }

    public function test_checkout_mencatat_harga_dan_mengurangi_stok(): void
    {
        $pesanan = $this->pesan();
        $harga = $this->satu->harga;

        $this->assertSame($harga * 2, $pesanan->total);
        $this->assertSame(3, $this->satu->fresh()->stok);
        $this->assertSame(0, $this->alya->keranjang()->count());
        Mail::assertQueued(PesananDibuat::class, fn ($mail) => $mail->hasTo($this->alya->email));

        $this->satu->update(['harga' => 1, 'judul' => 'Judul Baru']);
        $this->assertSame($harga, $pesanan->items()->sole()->harga);

        $this->satu->delete();
        $this->get("/pesanan/{$pesanan->id}")->assertOk()->assertDontSee('Judul Baru');
        $this->post('/checkout', $this->penerima)->assertRedirect('/keranjang')->assertSessionHasErrors('keranjang');
        $this->get('/checkout')->assertRedirect('/keranjang');
    }

    public function test_checkout_batal_seluruhnya_kalau_satu_buku_kurang(): void
    {
        $this->actingAs($this->alya);
        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 2]);
        $this->post("/keranjang/{$this->dua->id}", ['jumlah' => 1]);
        $this->dua->update(['stok' => 0]);

        $this->post('/checkout', $this->penerima)->assertRedirect('/keranjang')->assertSessionHasErrors('keranjang');

        $this->assertSame(0, Pesanan::count());
        $this->assertSame(0, ItemPesanan::count());
        $this->assertSame(5, $this->satu->fresh()->stok);
        $this->assertSame(2, $this->alya->keranjang()->count());
        Mail::assertNothingOutgoing();
    }

    public function test_pesanan_hanya_dilihat_pemilik_dan_admin(): void
    {
        $pesanan = $this->pesan();
        $lain = User::factory()->create();

        foreach (["/pesanan/{$pesanan->id}", "/pesanan/{$pesanan->id}/invoice"] as $alamat) {
            $this->actingAs($lain)->get($alamat)->assertForbidden();
            $this->actingAs($this->alya)->get($alamat)->assertOk();
            $this->actingAs($this->admin)->get($alamat)->assertOk();
        }

        $this->actingAs($lain)->put("/pesanan/{$pesanan->id}/batalkan")->assertForbidden();

        foreach (['/admin/pesanan', '/laporan', '/laporan/excel'] as $alamat) {
            $this->actingAs($this->alya)->get($alamat)->assertForbidden();
            $this->actingAs($this->admin)->get($alamat)->assertOk();
        }

        $this->actingAs($this->alya)->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'menunggu'])->assertForbidden();
        $this->assertSame(StatusPesanan::Menunggu, $pesanan->fresh()->status);
    }

    public function test_status_maju_satu_langkah(): void
    {
        $pesanan = $this->pesan();
        $this->actingAs($this->admin);

        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'menunggu'])->assertSessionHas('sukses');
        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'menunggu'])->assertSessionHas('gagal');
        $this->assertSame(StatusPesanan::Dibayar, $pesanan->fresh()->status);
        Mail::assertNotQueued(PesananDikirim::class);

        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'dibayar'])->assertSessionHas('sukses');
        Mail::assertQueued(PesananDikirim::class, 1);
        $this->put("/pesanan/{$pesanan->id}/batalkan")->assertForbidden();

        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'dikirim'])->assertSessionHas('sukses');
        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'selesai'])->assertSessionHas('gagal');
        $this->put("/admin/pesanan/{$pesanan->id}", ['dari' => 'ngawur'])->assertSessionHas('gagal');
    }

    public function test_membatalkan_mengembalikan_stok_sekali_saja(): void
    {
        $pesanan = $this->pesan();
        $this->assertSame(3, $this->satu->fresh()->stok);

        $this->put("/pesanan/{$pesanan->id}/batalkan")->assertSessionHas('sukses');
        $this->put("/pesanan/{$pesanan->id}/batalkan")->assertForbidden();
        $this->assertFalse($pesanan->fresh()->ubahStatus(StatusPesanan::Menunggu, StatusPesanan::Batal));
        $this->assertSame(5, $this->satu->fresh()->stok);
    }

    public function test_isi_email_dan_invoice(): void
    {
        $pesanan = $this->pesan();
        $email = new PesananDibuat($pesanan);

        $email->assertHasSubject("Pesanan {$pesanan->nomor} sudah kami terima");
        $email->assertSeeInHtml($this->satu->judul);
        $this->assertCount(1, $email->attachments());
        (new PesananDikirim($pesanan))->assertSeeInHtml('Jalan Melati 1');

        $isi = $this->get("/pesanan/{$pesanan->id}/invoice")->assertHeader('content-type', 'application/pdf')->getContent();
        $this->assertStringStartsWith('%PDF', $isi);
    }

    public function test_lupa_password(): void
    {
        Notification::fake();

        $this->post('/lupa-password', ['email' => 'tidak-ada@example.com'])->assertSessionHas('sukses');
        Notification::assertNothingSent();
        $this->post('/lupa-password', ['email' => $this->alya->email])->assertSessionHas('sukses');

        $token = null;
        Notification::assertSentTo($this->alya, ResetPassword::class, function ($kabar) use (&$token) {
            $token = $kabar->token;

            return $kabar->toMail($this->alya)->subject === 'Buat password baru';
        });

        $this->get("/reset-password/{$token}?email={$this->alya->email}")->assertOk()->assertSee($this->alya->email);
        $isian = ['email' => $this->alya->email, 'password' => 'baru12345', 'password_confirmation' => 'baru12345'];
        $this->post('/reset-password', ['token' => 'salah', ...$isian])->assertSessionHasErrors('email');
        $this->post('/reset-password', ['token' => $token, ...$isian])->assertRedirect('/login');
        $this->assertTrue(Hash::check('baru12345', $this->alya->fresh()->password));
        $this->post('/reset-password', ['token' => $token, ...$isian])->assertSessionHasErrors('email');
    }

    public function test_checkout_perlu_email_terverifikasi(): void
    {
        Notification::fake();
        $this->post('/register', [
            'name' => 'Baru', 'email' => 'baru@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ]);
        $baru = User::where('email', 'baru@example.com')->first();
        Notification::assertSentTo($baru, VerifyEmail::class);

        $this->post("/keranjang/{$this->satu->id}", ['jumlah' => 1]);
        $this->get('/checkout')->assertRedirect('/verifikasi-email');
        $this->get('/verifikasi-email')->assertOk();

        $link = fn ($email) => URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $baru->id, 'hash' => sha1($email)]);
        $this->get($link('lain@example.com'))->assertForbidden();
        $this->get($link($baru->email).'x')->assertForbidden();
        $this->get($link($baru->email))->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk();

        $this->put('/profil', ['name' => 'Baru', 'email' => 'ganti@example.com'])->assertSessionHasNoErrors();
        $this->assertFalse($baru->fresh()->hasVerifiedEmail());
        Notification::assertSentToTimes($baru, VerifyEmail::class, 2);
    }

    public function test_laporan_dan_excel(): void
    {
        $this->alya->update(['name' => '=1+1']);
        $lunas = $this->pesan();
        $lunas->ubahStatus(StatusPesanan::Menunggu, StatusPesanan::Dibayar);
        $this->pesan(1);

        $this->actingAs($this->admin)->get('/laporan')->assertOk()
            ->assertSee('Rp'.number_format($lunas->total, 0, ',', '.'))
            ->assertViewHas('angka', fn ($angka) => $angka['Pesanan'] === 1 && $angka['Buku terjual'] == 2);
        $this->get('/laporan?dari=2020-01-01&sampai=2020-01-31')->assertOk()->assertSee('Belum ada penjualan');

        foreach (['dari=2026-02-01&sampai=2026-01-01', 'dari=besok', 'dari=0001-01-01', 'dari[]=x'] as $salah) {
            $this->get("/laporan?{$salah}")->assertRedirect('/laporan');
        }

        $file = tempnam(sys_get_temp_dir(), 'toko');
        file_put_contents($file, Excel::raw(new PenjualanExport(now()->subDay(), now()), Format::XLSX));
        $lembar = IOFactory::load($file)->getActiveSheet();
        unlink($file);

        $this->assertSame(2, $lembar->getHighestRow());
        $this->assertSame('Nomor', $lembar->getCell('A1')->getValue());
        $this->assertSame($lunas->nomor, $lembar->getCell('A2')->getValue());
        $this->assertSame('s', $lembar->getCell('C2')->getDataType());
        $this->assertEquals($lunas->total, $lembar->getCell('F2')->getValue());
    }

    public function test_seeder_lengkap_bisa_diulang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $jumlah = Pesanan::count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(36, $jumlah);
        $this->assertSame($jumlah, Pesanan::count());
        $this->actingAs($this->admin)->get('/laporan')->assertOk();
        $this->get('/admin/pesanan?status=batal')->assertOk();
        $this->get('/admin/pesanan?status=ngawur')->assertOk();
    }
}
