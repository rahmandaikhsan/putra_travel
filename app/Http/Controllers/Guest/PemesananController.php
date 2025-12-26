<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Jadwal;
use App\Models\KursiMobil;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use App\Models\Pembayaran;

class PemesananController extends Controller
{
    public function Pemesanan($jadwalId)
    {
        $jadwal = Jadwal::with(['rute', 'mobil'])->findOrFail($jadwalId);

        // gunakan satu variabel untuk tanggal
        $tanggal = request()->get('tanggal') ?? now()->format('Y-m-d');

        $tiket = (object) [
            'asal' => $jadwal->rute->kota_asal ?? 'Asal',
            'tujuan' => $jadwal->rute->kota_tujuan ?? 'Tujuan',
            'jam' => \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i'),
            'harga' => $jadwal->harga ?? 0,
            'tanggal_keberangkatan' => $tanggal,
        ];

        // Ambil semua kursi dari tabel kursi_mobil (fixed 7 kursi)
        $jumlahKursi = DB::table('tbl_kursi_mobil')->count();
        $user = Auth::user();

        // Ambil nomor kursi yang sudah dipesan untuk jadwal & tanggal tertentu
        $kursiTerpakai = DB::table('tbl_penumpang as p')
            ->join('tbl_pemesanan as pm', 'p.id_pemesanan', '=', 'pm.id_pemesanan')
            ->join('tbl_kursi_mobil as km', 'p.kursi_id', '=', 'km.id_kursi')
            ->where('pm.jadwal_id', $jadwalId)
            ->whereDate('pm.tanggal_keberangkatan', $tanggal)  // Gunakan tanggal_keberangkatan
            ->where('pm.status_pemesanan', '!=', 'canceled')  // Ignore canceled
            ->pluck('km.nomor_kursi')
            ->toArray();

        return view('guest.pemesanan.pemesanan', compact('jadwal', 'tiket', 'jumlahKursi', 'user', 'kursiTerpakai'));
    }


    public function storePemesanan(Request $request)
    {
        $validated = $request->validate([
            'id_jadwal' => 'required|integer|exists:tbl_jadwal,id_jadwal',
            'nama_pemesan' => 'required|string|max:100',
            'email_pemesan' => 'required|email|max:100',
            'no_telepon' => 'required|string|max:20',
            'tanggal_keberangkatan' => 'required|date',
            'metode_pembayaran' => 'required|string',
            'catatan' => 'nullable|string',
            'penumpang' => 'required|array|min:1',
            'penumpang.*.nama_penumpang' => 'required|string|max:100',
            'penumpang.*.no_kursi' => 'required|string|max:10',
        ]);

        $jadwal = Jadwal::findOrFail($validated['id_jadwal']);
        $hargaPerKursi = $jadwal->harga ?? 0;
        $jumlahPenumpang = count($validated['penumpang']);
        $totalHarga = bcmul((string) $hargaPerKursi, (string) $jumlahPenumpang, 2);

        // Kumpulkan kursi yang dipilih
        $selectedSeats = collect($validated['penumpang'])
            ->map(fn($p) => trim($p['no_kursi'] ?? ''))
            ->filter(fn($s) => $s !== '')
            ->values()
            ->unique()
            ->all();

        // Validasi: Pastikan semua penumpang memilih kursi
        if (count($selectedSeats) !== $jumlahPenumpang) {
            return back()
                ->withInput()
                ->withErrors(['kursi' => 'Semua penumpang harus memilih kursi.']);
        }

        // Cek bentrok kursi
        if (!empty($selectedSeats)) {
            $conflict = DB::table('tbl_penumpang as p')
                ->join('tbl_pemesanan as pm', 'p.id_pemesanan', '=', 'pm.id_pemesanan')
                ->join('tbl_kursi_mobil as km', 'p.kursi_id', '=', 'km.id_kursi')
                ->where('pm.jadwal_id', $validated['id_jadwal'])
                ->whereDate('pm.tanggal_keberangkatan', $validated['tanggal_keberangkatan'])
                ->where('pm.status_pemesanan', '!=', 'canceled')
                ->whereIn('km.nomor_kursi', $selectedSeats)
                ->select('km.nomor_kursi', 'pm.id_pemesanan', 'pm.nama_pemesan')
                ->get();

            if ($conflict->isNotEmpty()) {
                $seats = $conflict->pluck('nomor_kursi')->unique()->implode(', ');
                return back()
                    ->withInput()
                    ->withErrors(['kursi' => "Kursi berikut sudah dipesan: {$seats}"]);
            }
        }

        // Simpan transaksi
        DB::beginTransaction();
        try {
            // Generate kode pemesanan
            $kodePemesanan = 'PJ-' . Carbon::now()->format('ymdHis');
            $kodeBooking = 'TRV-' . Carbon::now()->format('ymdHis');


            // Insert ke tbl_pemesanan
            $pemesanan = Pemesanan::create([
                'kode_pemesanan' => $kodePemesanan,
                'kode_booking' => $kodeBooking,
                'users_id' => Auth::id(),
                'jadwal_id' => $validated['id_jadwal'],
                'tanggal_pemesanan' => now(),
                'tanggal_keberangkatan' => $validated['tanggal_keberangkatan'],
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_telp' => $validated['no_telepon'],
                'total_penumpang' => $jumlahPenumpang,
                'total_harga' => $totalHarga,
                'status_pemesanan' => 'pending',
                'catatan' => $validated['catatan'] ?? null,
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);

            // ✅ Simpan semua penumpang dulu
            $penumpangIds = [];
            foreach ($validated['penumpang'] as $p) {
                $noKursi = trim($p['no_kursi']);

                // Cari kursi_id dari tbl_kursi_mobil
                $kursi = DB::table('tbl_kursi_mobil')
                    ->where('nomor_kursi', $noKursi)
                    ->first();

                if (!$kursi) {
                    throw new \Exception("Kursi nomor {$noKursi} tidak ditemukan.");
                }

                $penumpang = Penumpang::create([
                    'id_pemesanan' => $pemesanan->id_pemesanan,
                    'kursi_id' => $kursi->id_kursi,
                    'nama_penumpang' => $p['nama_penumpang'],
                ]);

                // Simpan data untuk insert kursi terpakai nanti
                $penumpangIds[] = [
                    'kursi_id' => $kursi->id_kursi,
                    'penumpang_id' => $penumpang->id_penumpang,
                ];
            }

            // ✅ Hitung total kursi tersedia (SEBELUM insert ke tbl_kursi_terpakai)
            $totalKursi = DB::table('tbl_kursi_mobil')->count();

            // Hitung kursi yang sudah terpakai untuk jadwal ini
            $kursiTerpakaiCount = DB::table('tbl_kursi_terpakai')
                ->where('jadwal_id', $validated['id_jadwal'])
                ->whereDate('tanggal_keberangkatan', $validated['tanggal_keberangkatan'])
                ->whereIn('status', ['booked', 'terpakai'])
                ->count();

            // Kursi tersedia = total - yang sudah dipakai
            $kursiTersedia = $totalKursi - ($kursiTerpakaiCount + count($penumpangIds));

            // ✅ Insert ke tbl_kursi_terpakai dengan kursi_tersedia yang sudah dihitung
            foreach ($penumpangIds as $data) {
                DB::table('tbl_kursi_terpakai')->insert([
                    'jadwal_id' => $validated['id_jadwal'],
                    'kursi_id' => $data['kursi_id'],
                    'penumpang_id' => $data['penumpang_id'],
                    'tanggal_keberangkatan' => $validated['tanggal_keberangkatan'],
                    'status' => 'booked',
                    'kursi_tersedia' => $kursiTersedia, // Gunakan nilai yang sudah dihitung
                ]);

                // Kurangi kursi tersedia untuk insert berikutnya
                $kursiTersedia--;
            }

            // Create record pembayaran
            $kodePembayaran = 'PAY-' . Carbon::now()->format('ymdHis');
            $batasWaktu = Carbon::now()->addHours(24);

            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id_pemesanan,
                'kode_pembayaran' => $kodePembayaran,
                'tot_bayar' => $totalHarga,
                'metode_pembayaran' => $validated['metode_pembayaran'] === 'transfer' ? 'transfer_bank' : 'e-wallet',
                'batas_waktu' => $batasWaktu,
                'status_pembayaran' => 'menunggu',
            ]);

            DB::commit();

            // Redirect ke halaman pembayaran
            return redirect()->route('guest.pembayaran', ['id' => $pemesanan->id_pemesanan])
                ->with('success', 'Pemesanan berhasil dibuat. Silakan lanjutkan proses pembayaran.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Store Pemesanan Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return back()
                ->withInput()
                ->withErrors(['server' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function getKursiTerpakai($jadwalId)
    {
        $tanggal = request()->get('tanggal');

        if (!$tanggal) {
            return response()->json(['kursi' => []]);
        }

        $kursiTerpakai = DB::table('tbl_penumpang as p')
            ->join('tbl_pemesanan as pm', 'p.id_pemesanan', '=', 'pm.id_pemesanan')
            ->join('tbl_kursi_mobil as km', 'p.kursi_id', '=', 'km.id_kursi')
            ->where('pm.jadwal_id', $jadwalId)
            ->whereDate('pm.tanggal_keberangkatan', $tanggal)  // Gunakan tanggal_keberangkatan
            ->where('pm.status_pemesanan', '!=', 'canceled')  // Ignore canceled
            ->pluck('km.nomor_kursi')
            ->toArray();

        return response()->json(['kursi' => $kursiTerpakai]);
    }

    public function halamanBatalkan($id)
    {
        $pemesanan = Pemesanan::with('pembayaran')->findOrFail($id);

        // Hanya boleh dibatalkan jika pembayaran kadaluarsa
        if (($pemesanan->pembayaran->status_pembayaran ?? '') !== 'kadaluarsa') {
            return redirect()->back()->with('error', 'Pemesanan tidak dapat dibatalkan.');
        }

        return view('guest.tiket.konfirmasi-batal', compact('pemesanan'));
    }

    public function prosesBatalkan($id)
    {
        $pemesanan = Pemesanan::with('pembayaran')->findOrFail($id);

        if (($pemesanan->pembayaran->status_pembayaran ?? '') !== 'kadaluarsa') {
            return redirect()->back()->with('error', 'Pemesanan tidak dapat dibatalkan.');
        }

        // Update status pembayaran (opsional)
        if ($pemesanan->pembayaran) {
            $pemesanan->pembayaran->update([
                'status_pembayaran' => 'dibatalkan'
            ]);
        }

        // Update status pemesanan
        $pemesanan->update([
            'status_pemesanan' => 'dibatalkan'
        ]);

        return redirect()->route('pemesanan.myticket')
            ->with('success', 'Pemesanan berhasil dibatalkan.');
    }

    public function cetak($id)
    {
        $pemesanan = Pemesanan::with(['jadwal.rute', 'jadwal.mobil', 'penumpang.kursi', 'pembayaran'])->findOrFail($id);

        return view('guest.pemesanan.cetak', compact('pemesanan'));
    }

}