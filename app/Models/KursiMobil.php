<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KursiMobil extends Model
{
    use HasFactory;

    protected $table = 'tbl_kursi_mobil';
    protected $primaryKey = 'id_kursi';
    public $timestamps = false;

    protected $fillable = [
        'nomor_kursi',
    ];

    /** Relasi ke Penumpang */
    public function penumpang()
    {
        return $this->hasOne(Penumpang::class, 'kursi_id', 'id_kursi');
    }
}
