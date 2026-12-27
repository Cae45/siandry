<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $t) {
            $t->id('id_pelanggan'); $t->string('nama_pelanggan'); $t->string('no_telepon')->unique(); $t->string('alamat'); $t->timestamps();
        });
        Schema::create('layanan', function (Blueprint $t) {
            $t->id('id_layanan'); $t->string('nama_layanan'); $t->string('deskripsi'); $t->decimal('harga_per_kg', 10, 2); $t->timestamps();
        });
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id('id_pesanan'); $t->string('no_resi')->unique();
            $t->foreignId('id_pelanggan')->constrained('pelanggan', 'id_pelanggan');
            $t->foreignId('id_layanan')->constrained('layanan', 'id_layanan');
            $t->decimal('berat_cucian', 6, 2); $t->decimal('harga_saat_pesan', 10, 2); $t->decimal('total_biaya', 12, 2);
            $t->date('tanggal_masuk'); $t->date('estimasi_selesai');
            $t->string('status_pesanan')->default('Diterima'); $t->string('status_bayar')->default('Belum');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['pesanan', 'layanan', 'pelanggan'] as $t) Schema::dropIfExists($t);
    }
};
