<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Jadwal;
use App\Models\Mobil;
use App\Models\Rute;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// ================================
//  COMMAND: Generate Jadwal Harian
// ================================
Artisan::command('generate:jadwal-harian', function () {

    $mobils = Mobil::all();
    $rutes  = Rute::all();
    $tanggalHariIni = now()->format('Y-m-d 16:00:00'); // jam 16:00 otomatis

    foreach ($mobils as $mobil) {
        foreach ($rutes as $rute) {

            Jadwal::firstOrCreate([
                'mobil_id'        => $mobil->id_mobil,   // PERBAIKAN
                'rute_id'         => $rute->id_rute,     // PERBAIKAN
                'supir_id'        => $mobil->supir_id ?? 1, // jika mobil punya supir
                'waktu_berangkat' => $tanggalHariIni,
            ],[
                'kursi_tersedia'  => 7,
                'harga_per_kursi' => 200000,
                'status'          => 'aktif'
            ]);
        }
    }

    $this->info("Jadwal untuk tanggal {$tanggalHariIni} berhasil dibuat.");

})->purpose('Generate jadwal harian untuk semua mobil dan rute');



// ================================
// SCHEDULE (jalan otomatis di server)
// ================================
Schedule::command('generate:jadwal-harian')->dailyAt('00:10');
