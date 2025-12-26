<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'tbl_pemesanan';
    protected $primaryKey = 'id_pemesanan';
    public $timestamps = false;

    protected $fillable = [
        'kode_pemesanan',
        'kode_booking',
        'users_id',
        'jadwal_id',
        'tanggal_pemesanan',
        'tanggal_keberangkatan',  // Tambah
        'nama_pemesan',
        'email_pemesan',
        'no_telp',
        'total_penumpang',
        'total_harga',
        'status_pemesanan',  // Tambah
        'metode_pembayaran',  // Tambah
    ];

    protected $casts = [
        'tanggal_pemesanan' => 'datetime',
        'tanggal_keberangkatan' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'id');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id', 'id_jadwal');
    }

    public function penumpang()
    {
        return $this->hasMany(Penumpang::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function pembayaran()
    {
        // Perbaiki relasi ini - sesuaikan foreign key dan local key
        return $this->hasOne(Pembayaran::class, 'pemesanan_id', 'id_pemesanan');
    }
}