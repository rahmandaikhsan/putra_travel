<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'tbl_pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;
    
    protected $fillable = [
        'pemesanan_id',
        'kode_pembayaran',
        'tot_bayar',  // Bukan total_pembayaran
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_pembayaran',
        'batas_waktu',
        'status_pembayaran',  // Bukan status atau status_verifikasi
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'datetime',
        'batas_waktu' => 'datetime',
        'tot_bayar' => 'decimal:2',
    ];

    public function pemesanan()
    {
        // Perbaiki relasi ini - sesuaikan foreign key dan owner key
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }
}