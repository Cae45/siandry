<?php
namespace Database\Seeders;

use App\Models\{Layanan, Pelanggan, Pesanan, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Data dummy untuk demo: php artisan db:seed --class=PesananContohSeeder
// Aman dijalankan berulang; resi yang sudah ada dilewati.
class PesananContohSeeder extends Seeder
{
    const PASSWORD_DEMO = 'pelanggan123'; // ganti sebelum di-hosting

    public function run(): void
    {
        $admin = User::orderBy('id')->firstOrFail();
        $layanan = Layanan::all()->keyBy('nama_layanan');
        $orang = [
            'Budi Santoso' => ['081200000001', 'Jl. Melati No. 3'], 'Siti Rahma' => ['081200000002', 'Jl. Kenanga No. 12'],
            'Andi Pratama' => ['081200000003', 'Jl. Mawar No. 7'], 'Dewi Lestari' => ['081200000004', 'Jl. Anggrek No. 21'],
            'Rizky Hidayat' => ['081200000005', 'Jl. Dahlia No. 9'],
        ];
        // nama, hari lalu, lama kerja (hari), status, bayar, layanan => jumlah
        $daftar = [
            ['Budi Santoso', 9, 2, 'Diambil', 'Lunas', ['Cuci Kiloan' => 4.5]],
            ['Siti Rahma', 8, 3, 'Diambil', 'Lunas', ['Cuci Satuan' => 2, 'Setrika' => 3]],
            ['Andi Pratama', 6, 3, 'Diambil', 'Lunas', ['Cuci Karpet' => 6]],
            ['Dewi Lestari', 5, 2, 'Diambil', 'Lunas', ['Cuci Kiloan' => 3]],
            ['Rizky Hidayat', 3, 2, 'Selesai', 'Lunas', ['Setrika' => 5]],
            ['Budi Santoso', 2, 2, 'Selesai', 'Belum', ['Cuci Kiloan' => 5, 'Cuci Satuan' => 1]],
            ['Siti Rahma', 1, 2, 'Disetrika', 'Lunas', ['Cuci Kiloan' => 3.5]],
            ['Andi Pratama', 1, 3, 'Dicuci', 'Belum', ['Cuci Satuan' => 3]],
            ['Dewi Lestari', 0, 3, 'Dicuci', 'Lunas', ['Cuci Karpet' => 4, 'Cuci Kiloan' => 2.5]],
            ['Budi Santoso', 0, 2, 'Diterima', 'Belum', ['Setrika' => 4]],
        ];

        DB::transaction(function () use ($admin, $layanan, $orang, $daftar) {
            foreach ($daftar as $i => [$nama, $lalu, $lama, $status, $bayar, $isi]) {
                $resi = sprintf('SND-CONTOH%02d', $i + 1);
                if (Pesanan::where('no_resi', $resi)->exists()) continue;
                $pelanggan = Pelanggan::firstOrCreate(['no_telepon' => $orang[$nama][0]],
                    ['nama_pelanggan' => $nama, 'alamat' => $orang[$nama][1]]);
                $detail = [];
                foreach ($isi as $jenis => $jumlah) {
                    $l = $layanan[$jenis] ?? throw new \RuntimeException("Layanan \"$jenis\" tidak ada. Tambahkan dulu di halaman Layanan & Harga.");
                    $detail[] = ['id_layanan' => $l->id_layanan, 'jumlah' => $jumlah, 'harga_saat_pesan' => $l->harga_satuan];
                }
                $masuk = today()->subDays($lalu);
                $pesanan = Pesanan::create([
                    'no_resi' => $resi, 'id_pelanggan' => $pelanggan->id_pelanggan, 'id_user' => $admin->id,
                    'total_biaya' => array_sum(array_map(fn ($d) => round($d['harga_saat_pesan'] * $d['jumlah']), $detail)),
                    'tanggal_masuk' => $masuk, 'estimasi_selesai' => $masuk->copy()->addDays($lama),
                    'status_pesanan' => $status, 'status_bayar' => $bayar,
                ]);
                $pesanan->detail()->createMany($detail);
            }
            // Budi dibuatkan akun; pelanggan lain dibiarkan belum aktif untuk mencoba halaman Daftar.
            Pelanggan::where('no_telepon', $orang['Budi Santoso'][0])->whereNull('password')->first()?->update(['password' => self::PASSWORD_DEMO]);
        });
        $this->command?->info('Login pelanggan demo: '.$orang['Budi Santoso'][0].' / '.self::PASSWORD_DEMO);
        $this->command?->info('Coba halaman Daftar: '.$orang['Siti Rahma'][0].' dengan resi SND-CONTOH07');
    }
}
