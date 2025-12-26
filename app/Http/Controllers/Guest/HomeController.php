<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Rute;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function Index(Request $request)
    {
        $tanggalKeberangkatan = $request->get('tanggal_keberangkatan', now()->format('Y-m-d'));
        $rute = $request->get('rute_id'); // tujuan
        $kotaTujuan = $request->get('kota_tujuan'); // filter kota tujuan

        $query = Jadwal::with(['mobil', 'supir', 'rute'])
            ->where('status', 'tersedia');

        // Jika memilih tujuan (rute)
        if ($rute) {
            $query->whereHas('rute', function ($q) use ($rute) {
                $q->where('tujuan', $rute);
            });
        }

        // Filter berdasarkan kota tujuan
        if ($kotaTujuan) {
            $query->whereHas('rute', function ($q) use ($kotaTujuan) {
                $q->where('kota_tujuan', $kotaTujuan);
            });
        }

        $jadwals = $query->orderBy('jam_berangkat')->get();

        // Hitung total kursi
        $totalKursi = DB::table('tbl_kursi_mobil')->count();

        foreach ($jadwals as $jadwal) {
            $kursiTerpakai = DB::table('tbl_kursi_terpakai')
                ->where('jadwal_id', $jadwal->id_jadwal)
                ->where('tanggal_keberangkatan', $tanggalKeberangkatan)
                ->whereIn('status', ['booked', 'terpakai'])
                ->count();

            $jadwal->kursi_tersedia = $totalKursi - $kursiTerpakai;
        }

        // Ambil daftar kota tujuan untuk dropdown
        $kotaTujuanList = Rute::distinct('kota_tujuan')
            ->whereNotNull('kota_tujuan')
            ->orderBy('kota_tujuan')
            ->pluck('kota_tujuan');

        return view('guest.beranda', compact('jadwals', 'tanggalKeberangkatan', 'kotaTujuanList', 'kotaTujuan'));
    }

}