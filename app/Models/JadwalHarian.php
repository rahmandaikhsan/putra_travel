<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalHarian extends Model
{
    use HasFactory;

    protected $table = 'tbl_jadwal_harian';
    protected $primaryKey = 'id_jadwal_harian';
    public $timestamps = false;

    protected $fillable = [
        'jadwal_id',
        'mobil_id',
        'tanggal',
        'status',
        'keterangan',
    ];

    /**
     * Relasi ke tabel tbl_jadwal
     */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'id_jadwal');
    }

    /**
     * Relasi ke tabel tbl_mobil
     */
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id', 'id_mobil');
    }
}
