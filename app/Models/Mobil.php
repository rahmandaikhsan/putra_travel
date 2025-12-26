<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $table = 'tbl_mobil';
    protected $primaryKey = 'id_mobil';
    public $timestamps = false;

    protected $fillable = [
        'supir_id',
        'nama_mobil',
        'no_plat',
        'jenis_mobil',
        'kursi_total',
        'status',
    ];

    protected $casts = [
        'kursi_total' => 'integer',
    ];

    public function supir()
    {
        return $this->belongsTo(Supir::class, 'supir_id', 'id_supir');
    }

    public function jadwalHarian()
    {
        return $this->hasMany(JadwalHarian::class, 'mobil_id', 'id_mobil');
    }


    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'mobil_id', 'id_mobil');
    }

}
