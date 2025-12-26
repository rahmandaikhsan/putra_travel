<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penumpang extends Model
{
    protected $table = 'tbl_penumpang';
    protected $primaryKey = 'id_penumpang';
    public $timestamps = false; // Atau true jika ada created_at/updated_at
    
    protected $fillable = [
        'id_pemesanan',
        'kursi_id',
        'nama_penumpang',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function kursi()
    {
        return $this->belongsTo(KursiMobil::class, 'kursi_id', 'id_kursi');
    }
}