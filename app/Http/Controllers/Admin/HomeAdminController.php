<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supir;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Mobil;
use App\Models\Penumpang;
use App\Models\Jadwal;
use Carbon\Carbon;

class HomeAdminController extends Controller
{
    public function index()
    {
        // Hitung total keseluruhan
        $totalPenumpang = Penumpang::count();
        $totalPemesanan = Pemesanan::count();
        $totalTransaksi = Pembayaran::where('status_pembayaran', 'dikonfirmasi')->count();
        $totalMobil = Mobil::count();

        // Hitung total pendapatan yang sudah dikonfirmasi
        $totalPendapatan = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->sum('tot_bayar');

        // Pendapatan bulan ini
        $pendapatanBulanIni = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->whereMonth('tanggal_pembayaran', Carbon::now()->month)
            ->whereYear('tanggal_pembayaran', Carbon::now()->year)
            ->sum('tot_bayar');

        // Pendapatan tahun ini
        $pendapatanTahunIni = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->whereYear('tanggal_pembayaran', Carbon::now()->year)
            ->sum('tot_bayar');

        // Hitung persentase perubahan bulan ini vs bulan lalu
        $pendapatanBulanLalu = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->whereMonth('tanggal_pembayaran', Carbon::now()->subMonth()->month)
            ->whereYear('tanggal_pembayaran', Carbon::now()->subMonth()->year)
            ->sum('tot_bayar');

        $persentaseBulan = 0;
        if ($pendapatanBulanLalu > 0) {
            $persentaseBulan = (($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100;
        }

        // Hitung persentase perubahan tahun ini vs tahun lalu
        $pendapatanTahunLalu = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->whereYear('tanggal_pembayaran', Carbon::now()->subYear()->year)
            ->sum('tot_bayar');

        $persentaseTahun = 0;
        if ($pendapatanTahunLalu > 0) {
            $persentaseTahun = (($pendapatanTahunIni - $pendapatanTahunLalu) / $pendapatanTahunLalu) * 100;
        }

        // Status pemesanan
        $pemesananMenunggu = Pemesanan::where('status_pemesanan', 'pending')->count();
        $pemesananSelesai = Pemesanan::where('status_pemesanan', 'completed')->count();

        // Pembayaran yang pending
        $pembayaranMenunggu = Pembayaran::where('status_pembayaran', 'menunggu')->count();

        // Data untuk chart - Pendapatan 6 bulan terakhir
        $chartData = [];
        $chartLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $pendapatan = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
                ->whereMonth('tanggal_pembayaran', $date->month)
                ->whereYear('tanggal_pembayaran', $date->year)
                ->sum('tot_bayar');

            $chartData[] = $pendapatan;
            $chartLabels[] = $date->format('M Y');
        }

        // Metode pembayaran distribution
        $transferBank = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->where('metode_pembayaran', 'transfer_bank')
            ->count();

        $eWallet = Pembayaran::where('status_pembayaran', 'dikonfirmasi')
            ->where('metode_pembayaran', 'e-wallet')
            ->count();

        $totalMetode = $transferBank + $eWallet;

        $persenTransferBank = $totalMetode > 0 ? round(($transferBank / $totalMetode) * 100, 1) : 0;
        $persenEWallet = $totalMetode > 0 ? round(($eWallet / $totalMetode) * 100, 1) : 0;
        $persenCash = 100 - $persenTransferBank - $persenEWallet; // Sisanya

        // Data untuk Recent Bookings (Pemesanan Terbaru)
        $recentBookings = Pemesanan::with(['user'])
            ->orderBy('tanggal_pemesanan', 'DESC')
            ->limit(5)
            ->get();



        return view('admin.beranda', compact(
            'totalPenumpang',
            'totalPemesanan',
            'totalTransaksi',
            'totalMobil',
            'totalPendapatan',
            'pendapatanBulanIni',
            'pendapatanTahunIni',
            'persentaseBulan',
            'persentaseTahun',
            'pemesananMenunggu',
            'pemesananSelesai',
            'pembayaranMenunggu',
            'chartData',
            'chartLabels',
            'persenTransferBank',
            'persenEWallet',
            'persenCash',
            'recentBookings'
        ));
    }
}