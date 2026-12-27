<?php
namespace App\Models;

class Pelanggan extends \Illuminate\Foundation\Auth\User
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $guarded = [];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];
    protected $rememberTokenName = ''; // tidak memakai fitur "ingat saya"

    public function pesanan() { return $this->hasMany(Pesanan::class, 'id_pelanggan'); }

    /** Menyeragamkan nomor telepon: "+62 812-3456" menjadi "08123456". */
    public static function nomor(mixed $teks): string
    {
        $angka = is_string($teks) ? preg_replace('/\D/', '', $teks) : '';
        return str_starts_with($angka, '62') ? '0'.substr($angka, 2) : $angka;
    }
}
