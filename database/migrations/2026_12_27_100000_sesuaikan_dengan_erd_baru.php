<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

// Menyesuaikan tabel dengan ERD baru tanpa menghapus pesanan yang sudah ada.
return new class extends Migration {
    public function up(): void
    {
        $admin = DB::table('users')->min('id');
        if (!$admin && DB::table('pesanan')->exists()) {
            throw new RuntimeException('Buat minimal satu akun admin dulu; pesanan lama harus punya id_user.');
        }

        // LAYANAN: harga mengikuti satuan (kg, pcs, m²)
        Schema::table('layanan', function (Blueprint $t) {
            $t->renameColumn('harga_per_kg', 'harga_satuan');
        });
        Schema::table('layanan', function (Blueprint $t) {
            $t->string('satuan', 10)->default('kg');
        });
        // Layanan yang sudah pernah dipesan tetap kg, karena jumlah lamanya dicatat dalam kg.
        foreach (['Cuci Satuan' => 'pcs', 'Cuci Karpet' => 'm²'] as $nama => $satuan) {
            DB::table('layanan')->where('nama_layanan', $nama)
                ->whereNotIn('id_layanan', DB::table('pesanan')->select('id_layanan'))
                ->update(['satuan' => $satuan]);
        }

        // DETAIL_PESANAN: satu pesanan bisa memuat beberapa layanan
        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->id('id_detail');
            $t->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $t->foreignId('id_layanan')->constrained('layanan', 'id_layanan');
            $t->decimal('jumlah', 8, 2);
            $t->decimal('harga_saat_pesan', 10, 2);
        });
        DB::table('detail_pesanan')->insertUsing(
            ['id_pesanan', 'id_layanan', 'jumlah', 'harga_saat_pesan'],
            DB::table('pesanan')->select('id_pesanan', 'id_layanan', 'berat_cucian', 'harga_saat_pesan')
        );

        // PESANAN: dicatat oleh admin; kolom layanan pindah ke detail_pesanan
        Schema::table('pesanan', function (Blueprint $t) {
            $t->unsignedBigInteger('id_user')->nullable();
        });
        DB::table('pesanan')->update(['id_user' => $admin]);
        Schema::table('pesanan', function (Blueprint $t) {
            $t->unsignedBigInteger('id_user')->nullable(false)->change();
        });
        Schema::table('pesanan', function (Blueprint $t) {
            $t->foreign('id_user')->references('id')->on('users');
            $t->dropForeign(['id_layanan']);
        });
        Schema::table('pesanan', function (Blueprint $t) {
            $t->dropColumn(['id_layanan', 'berat_cucian', 'harga_saat_pesan']);
        });
    }

    // Struktur lama hanya memuat satu layanan per pesanan, jadi hanya detail pertama yang dikembalikan.
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $t) {
            $t->dropForeign(['id_user']);
        });
        Schema::table('pesanan', function (Blueprint $t) {
            $t->dropColumn('id_user');
            $t->foreignId('id_layanan')->nullable()->constrained('layanan', 'id_layanan');
            $t->decimal('berat_cucian', 6, 2)->default(0);
            $t->decimal('harga_saat_pesan', 10, 2)->default(0);
        });
        foreach (DB::table('detail_pesanan')->orderByDesc('id_detail')->get() as $d) {
            DB::table('pesanan')->where('id_pesanan', $d->id_pesanan)->update([
                'id_layanan' => $d->id_layanan, 'berat_cucian' => $d->jumlah, 'harga_saat_pesan' => $d->harga_saat_pesan,
            ]);
        }
        Schema::dropIfExists('detail_pesanan');
        Schema::table('layanan', function (Blueprint $t) {
            $t->dropColumn('satuan');
            $t->renameColumn('harga_satuan', 'harga_per_kg');
        });
    }
};
