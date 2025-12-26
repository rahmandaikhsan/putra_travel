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

class PembayaranController extends Controller
{

    public function Pembayaran($id)
    {
        $pemesanan = Pemesanan::with([
            'jadwal.rute',
            'jadwal.mobil',
            'pembayaran',
            'penumpang'
        ])->findOrFail($id);

        return view('guest.pemesanan.pembayaran', compact('pemesanan'));
    }


    public function uploadBukti(Request $request, $id)
    {
        // Validasi file upload
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'bukti_pembayaran.required' => 'Bukti pembayaran harus diupload',
            'bukti_pembayaran.image' => 'File harus berupa gambar',
            'bukti_pembayaran.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        // Ambil data pemesanan dengan relasi pembayaran
        $pemesanan = Pemesanan::with('pembayaran')->findOrFail($id);
        $pembayaran = $pemesanan->pembayaran;

        // Cek apakah pembayaran ada
        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }

        // Hapus bukti lama jika ada
        if ($pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        // Upload file baru
        $file = $request->file('bukti_pembayaran');
        $filename = 'bukti_' . $pembayaran->id_pembayaran . '_' . time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('asset/bukti_bayar'), $filename);

        $path = 'asset/bukti_bayar/' . $filename;
        $path = str_replace('', '', $path);

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'tanggal_pembayaran' => now(),
            'status_pembayaran' => 'menunggu',
        ]);


        // Redirect ke halaman e-tiket
        return redirect()->route('guest.selesai', $pemesanan->id_pemesanan)
            ->with('success', 'Bukti pembayaran berhasil diupload. Silakan menunggu verifikasi admin.');
    }

    public function etiket($id)
    {
        $pemesanan = Pemesanan::with(['jadwal.mobil', 'jadwal.rute', 'pembayaran'])->findOrFail($id);

        // Cek apakah sudah upload bukti pembayaran
        if (!$pemesanan->pembayaran || !$pemesanan->pembayaran->bukti_pembayaran) {
            return redirect()->route('pemesanan.faktur', $id)
                ->with('error', 'Anda harus upload bukti pembayaran terlebih dahulu');
        }

        return view('guest.pemesanan.e-tiket', compact('pemesanan'));
    }


    public function myTicket(Request $request)
    {
        $userId = auth()->id();
        $tab = $request->get('tab', 'semua');

        $query = Pemesanan::with([
            'jadwal.rute',
            'penumpang.kursi',
            'pembayaran'
        ])
            ->where('users_id', $userId)
            ->orderBy('id_pemesanan', 'DESC');

        if ($tab === 'aktif') {
            // Tiket aktif: belum lewat & tidak dibatalkan & tidak kadaluarsa
            $query->where('status_pemesanan', '!=', 'canceled')
                ->whereHas('pembayaran', function ($q) {
                    $q->where('status_pembayaran', '!=', 'kadaluarsa');
                })
                ->where(function ($q) {
                    // Cek tanggal + jam keberangkatan belum lewat
                    $q->where('tanggal_keberangkatan', '>', now()->format('Y-m-d'))
                        ->orWhere(function ($q2) {
                        $q2->where('tanggal_keberangkatan', '=', now()->format('Y-m-d'))
                            ->whereHas('jadwal', function ($q3) {
                                $q3->whereRaw('jam_berangkat > ?', [now()->format('H:i:s')]);
                            });
                    });
                });

        } elseif ($tab === 'riwayat') {
            // Tiket riwayat: sudah lewat ATAU dibatalkan ATAU kadaluarsa
            $query->where(function ($q) {
                $q->where('status_pemesanan', 'canceled')
                    ->orWhereHas('pembayaran', function ($q2) {
                        $q2->where('status_pembayaran', 'kadaluarsa');
                    })
                    ->orWhere(function ($q3) {
                        // Tanggal sudah lewat
                        $q3->where('tanggal_keberangkatan', '<', now()->format('Y-m-d'))
                            ->orWhere(function ($q4) {
                            // Tanggal hari ini tapi jam sudah lewat
                            $q4->where('tanggal_keberangkatan', '=', now()->format('Y-m-d'))
                                ->whereHas('jadwal', function ($q5) {
                                $q5->whereRaw('jam_berangkat <= ?', [now()->format('H:i:s')]);
                            });
                        });
                    });
            });
        }
        // Tab 'semua' tidak ada filter

        $pemesanan = $query->paginate(5)->withQueryString();

        return view('guest.tiket.e-tiket', compact('pemesanan', 'tab'));
    }




    public function faktur($id)
    {
        $pemesanan = Pemesanan::with(['jadwal.mobil', 'jadwal.rute', 'pembayaran'])->findOrFail($id);
        $pembayaran = $pemesanan->pembayaran;

        return view('guest.pemesanan.faktur', compact('pemesanan', 'pembayaran'));
    }

    public function selesai($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        return view('guest.pemesanan.selesai', [
            'title' => 'Pemesanan Selesai',
            'pemesanan' => $pemesanan
        ]);
    }

}