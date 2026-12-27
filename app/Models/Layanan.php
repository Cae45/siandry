<?php
namespace App\Models;

class Layanan extends \Illuminate\Database\Eloquent\Model
{
    const SATUAN = ['kg', 'pcs', 'm²'];
    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';
    protected $guarded = [];
}
