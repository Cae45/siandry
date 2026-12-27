<?php
namespace Database\Seeders;

use App\Models\{Layanan, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo; ganti sebelum di-hosting.
        User::create(['name' => 'Admin', 'email' => 'admin@siandry.test', 'password' => bcrypt('password')]);
        foreach ([['Cuci Kiloan', 'kg', 7000], ['Cuci Satuan', 'pcs', 15000], ['Setrika', 'kg', 5000], ['Cuci Karpet', 'm²', 20000]] as [$n, $s, $h]) {
            Layanan::create(['nama_layanan' => $n, 'deskripsi' => "Layanan $n", 'satuan' => $s, 'harga_satuan' => $h]);
        }
    }
}
