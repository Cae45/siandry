<?php
namespace Tests\Feature;

use App\Models\{Pelanggan, Pesanan, User};
use Database\Seeders\{DatabaseSeeder, PesananContohSeeder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seed(PesananContohSeeder::class);
    }

    public function test_seeder_contoh_aman_dijalankan_ulang(): void
    {
        $this->seed(PesananContohSeeder::class);
        $this->assertSame(10, Pesanan::count());
        $this->assertSame(5, Pelanggan::count());
    }

    public function test_masuk_dan_hanya_melihat_pesanan_sendiri(): void
    {
        $this->get('/akun')->assertRedirect('/masuk');
        $this->post('/masuk', ['no_telepon' => '081200000001', 'password' => 'salah'])->assertSessionHasErrors('no_telepon');
        $this->assertGuest('pelanggan');

        $this->post('/masuk', ['no_telepon' => '+62 812-0000-0001', 'password' => PesananContohSeeder::PASSWORD_DEMO])->assertRedirect('/akun');
        $this->get('/akun')->assertOk()->assertSee('Budi Santoso')
            ->assertSee('SND-CONTOH01')->assertSee('SND-CONTOH06')->assertSee('SND-CONTOH10')->assertDontSee('SND-CONTOH02');
        $this->get('/')->assertSee('Akun Saya');

        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest('pelanggan');
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->post('/masuk', ['no_telepon' => '081200000001', 'password' => PesananContohSeeder::PASSWORD_DEMO]);
        foreach (['/dashboard', '/pesanan/baru', '/layanan', '/laporan'] as $url) $this->get($url)->assertRedirect('/login');
        $this->post('/pesanan', [])->assertRedirect('/login');
        $this->patch('/pesanan/'.Pesanan::first()->id_pesanan, ['status_pesanan' => 'Diambil', 'status_bayar' => 'Lunas'])->assertRedirect('/login');
    }

    public function test_melacak_resi_tidak_menghabiskan_jatah_login(): void
    {
        for ($i = 0; $i < 6; $i++) $this->get('/lacak?resi=SND-CONTOH01')->assertOk();
        $this->post('/masuk', ['no_telepon' => '081200000001', 'password' => PesananContohSeeder::PASSWORD_DEMO])->assertRedirect('/akun');
        for ($i = 0; $i < 5; $i++) $this->post('/login', ['email' => 'a@a.a', 'password' => 'x']);
        $this->post('/login', ['email' => 'a@a.a', 'password' => 'x'])->assertTooManyRequests();
    }

    public function test_admin_bukan_pelanggan(): void
    {
        $this->post('/login', ['email' => 'admin@siandry.test', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->get('/akun')->assertRedirect('/masuk');
    }

    public function test_daftar_harus_dengan_resi_miliknya(): void
    {
        $pw = ['password' => 'rahasia123', 'password_confirmation' => 'rahasia123'];
        // akun belum aktif tidak bisa dipakai masuk
        $this->post('/masuk', ['no_telepon' => '081200000002', 'password' => 'rahasia123'])->assertSessionHasErrors();
        // resi milik orang lain ditolak
        $this->post('/daftar', ['no_telepon' => '081200000002', 'no_resi' => 'SND-CONTOH01'] + $pw)->assertSessionHasErrors('no_telepon');
        // akun yang sudah aktif tidak bisa diambil alih
        $this->post('/daftar', ['no_telepon' => '081200000001', 'no_resi' => 'SND-CONTOH01'] + $pw)->assertSessionHasErrors('no_telepon');
        $this->assertGuest('pelanggan');

        $this->post('/daftar', ['no_telepon' => '081200000002', 'no_resi' => ' snd-contoh07 '] + $pw)->assertRedirect('/akun');
        $this->assertAuthenticatedAs(Pelanggan::firstWhere('no_telepon', '081200000002'), 'pelanggan');
        $this->assertNotSame('rahasia123', Pelanggan::firstWhere('no_telepon', '081200000002')->password);
    }

    public function test_password_tetap_saat_admin_mencatat_pesanan_baru(): void
    {
        $lama = Pelanggan::firstWhere('no_telepon', '081200000001')->password;
        $this->actingAs(User::first())->post('/pesanan', [
            'nama_pelanggan' => 'Budi Santoso', 'no_telepon' => '0812 0000 0001', 'alamat' => 'Baru',
            'estimasi_selesai' => today()->toDateString(), 'detail' => [['id_layanan' => 1, 'jumlah' => 2]],
        ])->assertRedirect('/dashboard')->assertSessionHasNoErrors();
        $this->assertSame($lama, Pelanggan::firstWhere('no_telepon', '081200000001')->password);
        $this->assertSame(5, Pelanggan::count());
    }
}
