<?php
use App\Models\Pelanggan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        // Kosong = pelanggan belum mengaktifkan akunnya.
        Schema::table('pelanggan', function (Blueprint $t) {
            $t->string('password')->nullable();
        });

        // Samakan penulisan nomor lama (0812-3456 / +62812...) supaya bisa dipakai untuk masuk.
        foreach (DB::table('pelanggan')->get(['id_pelanggan', 'no_telepon']) as $p) {
            $nomor = Pelanggan::nomor($p->no_telepon);
            if ($nomor !== '' && $nomor !== $p->no_telepon && !DB::table('pelanggan')->where('no_telepon', $nomor)->exists()) {
                DB::table('pelanggan')->where('id_pelanggan', $p->id_pelanggan)->update(['no_telepon' => $nomor]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('pelanggan', function (Blueprint $t) {
            $t->dropColumn('password');
        });
    }
};
