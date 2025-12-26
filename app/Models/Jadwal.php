<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'tbl_jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false; // karena ada created_at & updated_at

    protected $fillable = [
        'rute_id',
        'jam_berangkat',
        'kursi_total',
        'harga',
        'status'
    ];


    // 🔗 relasi

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id', 'id_mobil');
    }

    public function supir()
    {
        return $this->belongsTo(Supir::class, 'supir_id', 'id_supir');
    }

    public function rute()
    {
        return $this->belongsTo(Rute::class, 'rute_id', 'id_rute');
    }

    public function penumpang()
    {
        return $this->hasManyThrough(Penumpang::class, Pemesanan::class, 'jadwal_id', 'id_pemesanan', 'id_jadwal', 'id_pemesanan');
    }

    // ✅ Relasi kursi terpakai untuk jadwal ini
    public function kursiTerpakai()
    {
        return $this->hasMany(KursiTerpakai::class, 'jadwal_id', 'id_jadwal');
    }

    // Opsional: helper untuk menghitung jumlah kursi terpakai
    public function getJumlahKursiTerpakaiAttribute()
    {
        return $this->kursiTerpakai()->count();
    }

    // Opsional: helper untuk menghitung kursi tersisa
    public function getJumlahKursiTersediaAttribute()
    {
        return $this->kursi_total - $this->kursiTerpakai()->count();
    }

    public function jadwalHarian()
    {
        return $this->hasMany(JadwalHarian::class, 'jadwal_id', 'id_jadwal');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'jadwal_id', 'id_jadwal');
    }
}
