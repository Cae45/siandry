<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    const STATUS = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $guarded = [];
    protected $casts = ['tanggal_masuk' => 'date', 'estimasi_selesai' => 'date'];

    public function pelanggan() { return $this->belongsTo(Pelanggan::class, 'id_pelanggan'); }
    public function user() { return $this->belongsTo(User::class, 'id_user'); }
    public function detail() { return $this->hasMany(DetailPesanan::class, 'id_pesanan'); }

    /** Contoh: "Cuci Kiloan 3,5 kg, Cuci Karpet 2 m²" */
    public function ringkasan(): string
    {
        return $this->detail->map(fn ($d) => $d->layanan->nama_layanan.' '.$d->jumlahTeks())->implode(', ');
    }
}
