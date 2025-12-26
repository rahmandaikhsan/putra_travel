<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Rute;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function jadwal(Request $request)
    {
        $dari = $request->input('dari');
        $ke = $request->input('ke');
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        $harga = $request->input('harga', []);
        $mobil = $request->input('mobil', []);
        $kota_tujuan = $request->input('kota_tujuan');
        $sort = $request->input('sort', 'cepat');

        $query = Jadwal::with(['mobil', 'rute', 'supir'])
            ->where('status', 'tersedia');

        // Filter berdasarkan rute
        if ($dari || $ke || $kota_tujuan) {
            $query->whereHas('rute', function ($q) use ($dari, $ke, $kota_tujuan) {
                if ($dari)
                    $q->where('asal', $dari);
                if ($ke)
                    $q->where('tujuan', $ke);
                if ($kota_tujuan)
                    $q->where('kota_tujuan', $kota_tujuan);
            });
        }

        if ($tanggal) {
            $query->whereDate('jam_berangkat', $tanggal);
        }

        if (!empty($harga)) {
            $query->where(function ($q) use ($harga) {
                foreach ($harga as $h) {
                    if ($h == '0-50000')
                        $q->orWhereBetween('harga', [0, 50000]);
                    if ($h == '50000-100000')
                        $q->orWhereBetween('harga', [50000, 100000]);
                    if ($h == '100000+')
                        $q->orWhere('harga', '>', 100000);
                }
            });
        }



        // Sorting
        switch ($sort) {
            case 'termurah':
                $query->orderBy('harga', 'asc');
                break;
            case 'termahal':
                $query->orderBy('harga', 'desc');
                break;
            case 'cepat':
                $query->orderBy('jam_berangkat', 'asc');
                break;
            case 'durasi':
                $query->orderBy(DB::raw('TIME_TO_SEC(jam_tiba) - TIME_TO_SEC(jam_berangkat)'), 'asc');
                break;
            default:
                $query->orderBy('jam_berangkat', 'asc');
        }

        // Paginate results (12 per page)
        $jadwals = $query->paginate(12)->appends(request()->query());

        // Hitung kursi tersedia per jadwal
        $totalKursi = DB::table('tbl_kursi_mobil')->count();
        foreach ($jadwals as $jadwal) {
            $kursiTerpakai = DB::table('tbl_kursi_terpakai')
                ->where('jadwal_id', $jadwal->id_jadwal)
                ->whereDate('tanggal_keberangkatan', $tanggal)
                ->whereIn('status', ['booked', 'terpakai'])
                ->count();

            $jadwal->kursi_tersedia = $totalKursi - $kursiTerpakai;
        }

        $rutes = Rute::all();

        // Ambil daftar kota tujuan unik untuk dropdown
        $kotaTujuanList = Rute::distinct('kota_tujuan')
            ->whereNotNull('kota_tujuan')
            ->orderBy('kota_tujuan')
            ->pluck('kota_tujuan');

        return view('guest.jadwalTiket.jadwalShow', compact(
            'jadwals',
            'rutes',
            'kotaTujuanList',
            'tanggal',
            'kota_tujuan',
            'sort'
        ));
    }
}