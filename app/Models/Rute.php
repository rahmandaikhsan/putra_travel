<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    use HasFactory;

    protected $table = 'tbl_rute';
    protected $primaryKey = 'id_rute';
    public $timestamps = false; // kolom dibuat manual oleh DB

    protected $fillable = [
        'kode_rute',
        'kota_asal',
        'kota_tujuan',
        'harga'
    ];

    /** Relasi ke Jadwal (satu rute punya banyak jadwal) */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'rute_id', 'id_rute');
    }

    /** Accessor: Format harga */
    public function getHargaFormatAttribute()
    {
        return number_format($this->harga, 0, ',', '.');
    }
}
