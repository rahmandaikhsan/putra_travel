<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use PDF;
use Carbon\Carbon;

class PemesananAdminController extends Controller
{
    public function pemesanan(Request $request)
    {
        // Ambil filter bulan dan tahun dari request
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Query dengan filter
        $query = Pemesanan::orderBy('id_pemesanan', 'DESC');

        if ($bulan && $tahun) {
            $query->whereYear('tanggal_pemesanan', $tahun)
                ->whereMonth('tanggal_pemesanan', $bulan);
        }

        $pemesanan = $query->paginate(10);

        // Hitung statistik berdasarkan filter yang sama
        $queryStats = Pemesanan::query();
        if ($bulan && $tahun) {
            $queryStats->whereYear('tanggal_pemesanan', $tahun)
                ->whereMonth('tanggal_pemesanan', $bulan);
        }

        $totalPemesanan = $queryStats->count();
        $totalPending = $queryStats->where('status_pemesanan', 'pending')->count();
        $totalCompleted = $queryStats->where('status_pemesanan', 'completed')->count();
        $totalCanceled = $queryStats->where('status_pemesanan', 'canceled')->count();

        // Data untuk dropdown bulan
        $bulanList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        // Data untuk dropdown tahun (5 tahun terakhir)
        $tahunSekarang = date('Y');
        $tahunList = [];
        for ($i = 0; $i < 5; $i++) {
            $tahunList[$tahunSekarang - $i] = $tahunSekarang - $i;
        }

        return view('admin.mod_pemesanan.pemesanan', compact(
            'pemesanan',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList',
            'totalPemesanan',
            'totalPending',
            'totalCompleted',
            'totalCanceled'
        ));
    }

    public function cetakLaporan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Query data berdasarkan filter
        $query = Pemesanan::with(['jadwal.rute', 'user'])
            ->orderBy('tanggal_pemesanan', 'ASC');

        if ($bulan && $tahun) {
            $query->whereYear('tanggal_pemesanan', $tahun)
                ->whereMonth('tanggal_pemesanan', $bulan);
        }

        $pemesanan = $query->get();

        // Hitung total pendapatan
        $totalPendapatan = $pemesanan->where('status_pemesanan', 'completed')->sum('total_harga');

        // Data untuk header laporan
        $bulanList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $namaBulan = $bulanList[$bulan] ?? 'Semua Bulan';

        // Generate PDF
        $pdf = PDF::loadView('admin.mod_pemesanan.cetak_laporan', [
            'pemesanan' => $pemesanan,
            'bulan' => $namaBulan,
            'tahun' => $tahun,
            'totalPendapatan' => $totalPendapatan,
            'totalPemesanan' => $pemesanan->count(),
            'totalPending' => $pemesanan->where('status_pemesanan', 'pending')->count(),
            'totalCompleted' => $pemesanan->where('status_pemesanan', 'completed')->count(),
            'totalCanceled' => $pemesanan->where('status_pemesanan', 'canceled')->count(),
        ]);

        $pdf->setPaper('A4', 'landscape');

        $namaFile = 'laporan-pemesanan-' . strtolower($namaBulan) . '-' . $tahun . '.pdf';

        return $pdf->download($namaFile);
    }

    public function cetakDetail($id_pemesanan)
    {
        // Ambil data dengan relasi
        $pemesanan = Pemesanan::with([
            'jadwal.rute',
            'user',
        ])->findOrFail($id_pemesanan);

        $pdf = PDF::loadView('admin.mod_pemesanan.cetak_detail', [
            'pemesanan' => $pemesanan
        ]);

        $pdf->setPaper('A4', 'portrait');

        $namaFile = 'detail-pemesanan-' . $pemesanan->kode_pemesanan . '.pdf';

        return $pdf->download($namaFile);
    }
}