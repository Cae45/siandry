<?php
namespace App\Models;

class DetailPesanan extends \Illuminate\Database\Eloquent\Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';
    protected $guarded = [];
    public $timestamps = false;

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
    public function layanan() { return $this->belongsTo(Layanan::class, 'id_layanan'); }

    /** Contoh: "3,5 kg" */
    public function jumlahTeks(): string
    {
        return str_replace('.', ',', (string) (float) $this->jumlah).' '.$this->layanan->satuan;
    }
}
