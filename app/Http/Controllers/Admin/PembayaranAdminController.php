<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use PDF;
use Carbon\Carbon;

class PembayaranAdminController extends Controller
{
    public function pembayaran(Request $request)
    {
        // Ambil filter bulan dan tahun dari request
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        // Query dengan relasi pemesanan
        $query = Pembayaran::with(['pemesanan.user'])
            ->orderBy('tanggal_pembayaran', 'DESC')
            ->orderBy('id_pembayaran', 'DESC');

        // Hanya filter jika bulan dan tahun dipilih
        if ($bulan && $tahun) {
            $query->where(function ($q) use ($tahun, $bulan) {
                // Ambil yang sudah bayar di bulan tersebut
                $q->where(function ($q1) use ($tahun, $bulan) {
                    $q1->whereYear('tanggal_pembayaran', $tahun)
                        ->whereMonth('tanggal_pembayaran', $bulan);
                })
                    // ATAU ambil yang belum bayar tapi batas_waktu di bulan tersebut
                    ->orWhere(function ($q2) use ($tahun, $bulan) {
                        $q2->whereNull('tanggal_pembayaran')
                            ->whereYear('batas_waktu', $tahun)
                            ->whereMonth('batas_waktu', $bulan);
                    });
            });
        }

        $pembayaran = $query->paginate(10);

        // Hitung statistik TANPA filter atau dengan filter yang sama
        if ($bulan && $tahun) {
            // Dengan filter
            $queryStats = Pembayaran::query()->where(function ($q) use ($tahun, $bulan) {
                $q->where(function ($q1) use ($tahun, $bulan) {
                    $q1->whereYear('tanggal_pembayaran', $tahun)
                        ->whereMonth('tanggal_pembayaran', $bulan);
                })->orWhere(function ($q2) use ($tahun, $bulan) {
                    $q2->whereNull('tanggal_pembayaran')
                        ->whereYear('batas_waktu', $tahun)
                        ->whereMonth('batas_waktu', $bulan);
                });
            });

            $totalPembayaran = $queryStats->count();
            $totalMenunggu = (clone $queryStats)->where('status_pembayaran', 'menunggu')->count();
            $totalDikonfirmasi = (clone $queryStats)->where('status_pembayaran', 'dikonfirmasi')->count();
            $totalKadaluarsa = (clone $queryStats)->where('status_pembayaran', 'kadaluarsa')->count();
            $totalDibatalkan = (clone $queryStats)->where('status_pembayaran', 'dibatalkan')->count();
        } else {
            // Tanpa filter - hitung semua
            $totalPembayaran = Pembayaran::count();
            $totalMenunggu = Pembayaran::where('status_pembayaran', 'menunggu')->count();
            $totalDikonfirmasi = Pembayaran::where('status_pembayaran', 'dikonfirmasi')->count();
            $totalKadaluarsa = Pembayaran::where('status_pembayaran', 'kadaluarsa')->count();
            $totalDibatalkan = Pembayaran::where('status_pembayaran', 'dibatalkan')->count();
        }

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

        return view('admin.mod_pembayaran.pembayaran', compact(
            'pembayaran',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList',
            'totalPembayaran',
            'totalMenunggu',
            'totalDikonfirmasi',
            'totalKadaluarsa',
            'totalDibatalkan'
        ));
    }


    public function toggleStatus(Request $request, $id_pembayaran)
    {
        $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,kadaluarsa,dibatalkan'
        ]);

        $pembayaran = Pembayaran::findOrFail($id_pembayaran);

        // Update status
        $pembayaran->status_pembayaran = $request->status;

        // Jika dikonfirmasi, update tanggal pembayaran
        if ($request->status == 'dikonfirmasi' && !$pembayaran->tanggal_pembayaran) {
            $pembayaran->tanggal_pembayaran = now();
        }

        // Jika status pemesanan juga perlu diupdate berdasarkan status pembayaran
        if ($pembayaran->pemesanan) {
            if ($request->status == 'dikonfirmasi') {
                $pembayaran->pemesanan->status_pemesanan = 'completed';
                $pembayaran->pemesanan->save();
            } elseif ($request->status == 'dibatalkan' || $request->status == 'kadaluarsa') {
                $pembayaran->pemesanan->status_pemesanan = 'canceled';
                $pembayaran->pemesanan->save();
            }
        }

        $pembayaran->save();

        // Hitung ulang statistik sesuai dengan filter yang sama
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        if ($bulan && $tahun) {
            // Dengan filter
            $queryStats = Pembayaran::query()->where(function ($q) use ($tahun, $bulan) {
                $q->where(function ($q1) use ($tahun, $bulan) {
                    $q1->whereYear('tanggal_pembayaran', $tahun)
                        ->whereMonth('tanggal_pembayaran', $bulan);
                })->orWhere(function ($q2) use ($tahun, $bulan) {
                    $q2->whereNull('tanggal_pembayaran')
                        ->whereYear('batas_waktu', $tahun)
                        ->whereMonth('batas_waktu', $bulan);
                });
            });

            $totalPembayaran = $queryStats->count();
            $totalMenunggu = (clone $queryStats)->where('status_pembayaran', 'menunggu')->count();
            $totalDikonfirmasi = (clone $queryStats)->where('status_pembayaran', 'dikonfirmasi')->count();
            $totalKadaluarsa = (clone $queryStats)->where('status_pembayaran', 'kadaluarsa')->count();
        } else {
            // Tanpa filter - hitung semua
            $totalPembayaran = Pembayaran::count();
            $totalMenunggu = Pembayaran::where('status_pembayaran', 'menunggu')->count();
            $totalDikonfirmasi = Pembayaran::where('status_pembayaran', 'dikonfirmasi')->count();
            $totalKadaluarsa = Pembayaran::where('status_pembayaran', 'kadaluarsa')->count();
        }

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diperbarui',
            'new_status' => $request->status,
            'stats' => [
                'totalPembayaran' => $totalPembayaran,
                'totalMenunggu' => $totalMenunggu,
                'totalDikonfirmasi' => $totalDikonfirmasi,
                'totalKadaluarsa' => $totalKadaluarsa
            ]
        ]);
    }

    public function cetakLaporan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Query data berdasarkan filter
        $query = Pembayaran::with(['pemesanan.user', 'pemesanan.jadwal.rute'])
            ->orderBy('tanggal_pembayaran', 'ASC');

        if ($bulan && $tahun) {
            $query->whereYear('tanggal_pembayaran', $tahun)
                ->whereMonth('tanggal_pembayaran', $bulan);
        }

        $pembayaran = $query->get();

        // Hitung total pendapatan yang sudah dikonfirmasi
        $totalPendapatan = $pembayaran->where('status_pembayaran', 'dikonfirmasi')->sum('tot_bayar');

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
        $pdf = PDF::loadView('admin.mod_pembayaran.cetak_laporan', [
            'pembayaran' => $pembayaran,
            'bulan' => $namaBulan,
            'tahun' => $tahun,
            'totalPendapatan' => $totalPendapatan,
            'totalPembayaran' => $pembayaran->count(),
            'totalMenunggu' => $pembayaran->where('status_pembayaran', 'menunggu')->count(),
            'totalDikonfirmasi' => $pembayaran->where('status_pembayaran', 'dikonfirmasi')->count(),
            'totalKadaluarsa' => $pembayaran->where('status_pembayaran', 'kadaluarsa')->count(),
            'totalDibatalkan' => $pembayaran->where('status_pembayaran', 'dibatalkan')->count(),
        ]);

        $pdf->setPaper('A4', 'landscape');

        $namaFile = 'laporan-pembayaran-' . strtolower($namaBulan) . '-' . $tahun . '.pdf';

        return $pdf->download($namaFile);
    }

    public function cetakDetail($id_pembayaran)
    {
        // Ambil data dengan relasi lengkap
        $pembayaran = Pembayaran::with([
            'pemesanan.user',
            'pemesanan.jadwal.rute',
            'pemesanan.penumpang'
        ])->findOrFail($id_pembayaran);

        $pdf = PDF::loadView('admin.mod_pembayaran.cetak_detail', [
            'pembayaran' => $pembayaran
        ]);

        $pdf->setPaper('A4', 'portrait');

        $namaFile = 'detail-pembayaran-' . $pembayaran->kode_pembayaran . '.pdf';

        return $pdf->download($namaFile);
    }
}