<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supir extends Model
{
    use HasFactory;

    protected $table = 'tbl_supir';
    protected $primaryKey = 'id_supir';
    public $timestamps = false;

    protected $fillable = [
        'nama_supir',
        'no_hp',
        'no_sim',
        'alamat',
        'photo',
    ];

    public function mobil()
    {
        return $this->hasOne(Mobil::class, 'supir_id', 'id_supir');
    }

}


