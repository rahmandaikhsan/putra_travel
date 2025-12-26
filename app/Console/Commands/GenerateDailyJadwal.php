<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Jadwal;

class GenerateDailyJadwal extends Command
{
    protected $signature = 'generate:jadwal-harian';
    protected $description = 'Generate jadwal untuk hari berikutnya';

    public function handle()
    {
        $jadwalHariIni = Jadwal::where('status', 'aktif')->get();

        foreach ($jadwalHariIni as $jadwal) {

            // Tidak ada yg NULL (untuk jaga-jaga)
            if (!$jadwal->mobil_id || !$jadwal->supir_id || !$jadwal->rute_id) {
                $this->error("Jadwal ID {$jadwal->id_jadwal} dilewati karena data tidak lengkap.");
                continue;
            }

            // Cek apakah jadwal besok sudah ada
            $exists = Jadwal::where('mobil_id', $jadwal->mobil_id)
                ->where('rute_id', $jadwal->rute_id)
                ->where('supir_id', $jadwal->supir_id)
                ->whereDate('waktu_berangkat', Carbon::tomorrow())
                ->first();

            if ($exists) {
                continue;
            }

            // Generate jadwal besok
            Jadwal::create([
                'mobil_id'         => $jadwal->mobil_id,
                'supir_id'         => $jadwal->supir_id,
                'rute_id'          => $jadwal->rute_id,
                'waktu_berangkat'  => Carbon::parse($jadwal->waktu_berangkat)->addDay(),
                'kursi_tersedia'   => $jadwal->kursi_tersedia,
                'harga_per_kursi'  => $jadwal->harga_per_kursi,
                'status'           => 'aktif',
                'catatan'          => $jadwal->catatan
            ]);
        }

        $this->info('Jadwal besok berhasil digenerate.');
    }
}
