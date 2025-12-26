<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KursiTerpakai extends Model
{
    use HasFactory;

    protected $table = 'tbl_kursi_terpakai';
    protected $primaryKey = 'id';
    public $timestamps = false; // hanya ada created_at

    protected $fillable = [
        'jadwal_id',
        'kursi_id',
        'penumpang_id',
        'status',
    ];

    /** Relasi ke Jadwal */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'id_jadwal');
    }

    /** Relasi ke KursiMobil */
    public function kursi()
    {
        return $this->belongsTo(KursiMobil::class, 'kursi_id', 'id_kursi');
    }

    /** Relasi ke Penumpang */
    public function penumpang()
    {
        return $this->belongsTo(Penumpang::class, 'penumpang_id', 'id_penumpang');
    }
}
