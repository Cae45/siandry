<?php
namespace Tests\Feature;

use App\Models\{Layanan, Pesanan, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryTest extends TestCase
{
    use RefreshDatabase;

    public function test_akses_dan_lacak(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/lacak?resi=TIDAKADA')->assertOk()->assertSee('tidak ditemukan');
    }

    public function test_satu_pesanan_memuat_beberapa_layanan(): void
    {
        $this->seed();
        $admin = User::first();
        [$kiloan, $satuan] = Layanan::take(2)->get();
        $data = ['nama_pelanggan' => 'Budi', 'no_telepon' => '+62 812-3456-789', 'alamat' => 'Jakarta', 'estimasi_selesai' => today()->toDateString()];

        $this->actingAs($admin)->post('/pesanan', $data + ['detail' => [
            ['id_layanan' => $kiloan->id_layanan, 'jumlah' => 3.5],
            ['id_layanan' => $satuan->id_layanan, 'jumlah' => 2],
        ]])->assertRedirect('/dashboard')->assertSessionHasNoErrors();

        $p = Pesanan::sole();
        $this->assertEquals(3.5 * 7000 + 2 * 15000, $p->total_biaya);
        $this->assertSame($admin->id, $p->id_user);
        $this->assertCount(2, $p->detail);
        $this->assertSame('08123456789', $p->pelanggan->no_telepon);
        $this->get('/lacak?resi='.$p->no_resi)->assertOk()->assertSee('3,5 kg')->assertSee('2 pcs');
        foreach (['/dashboard', '/pesanan/baru', '/layanan', '/laporan'] as $url) $this->get($url)->assertOk();

        $this->post('/pesanan', $data + ['detail' => []])->assertSessionHasErrors('detail');
        $this->post('/pesanan', $data + ['detail' => [['id_layanan' => $satuan->id_layanan, 'jumlah' => 1.5]]])
            ->assertSessionHasErrors('detail.0.jumlah');
    }
}
