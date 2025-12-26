<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penumpang;
use App\Models\Pemesanan;
use App\Models\KursiMobil;

class PenumpangController extends Controller
{
    public function penumpang()
    {
        $penumpang = Penumpang::with(['pemesanan', 'kursi'])
            ->orderBy('id_penumpang', 'DESC')
            ->paginate(10);

        return view('admin.mod_penumpang.penumpang', compact('penumpang'));
    }




    public function edit($id_penumpang)
    {
        $penumpang = Penumpang::with(['pemesanan', 'kursi'])->findOrFail($id_penumpang);

        // Ambil kursi yang belum terpakai ATAU kursi yang sedang dipakai oleh penumpang ini
        $kursi = KursiMobil::where(function ($query) use ($id_penumpang) {
            $query->whereNotIn('id_kursi', function ($subQuery) use ($id_penumpang) {
                $subQuery->select('kursi_id')
                    ->from('tbl_penumpang')
                    ->whereNotNull('kursi_id')
                    ->where('id_penumpang', '!=', $id_penumpang);
            });
        })
            ->orderBy('nomor_kursi', 'asc')
            ->get();

        return view('admin.mod_penumpang.penumpangEdit', compact('penumpang', 'kursi'));
    }

    public function update(Request $request, $id_penumpang)
    {
        $penumpang = Penumpang::findOrFail($id_penumpang);

        $request->validate([
            'kursi_id' => 'nullable|exists:tbl_kursi_mobil,id_kursi',
            'nama_penumpang' => 'required|string|max:255',
        ], [
            'kursi_id.exists' => 'Kursi tidak valid',
            'nama_penumpang.required' => 'Nama penumpang harus diisi',
            'nama_penumpang.max' => 'Nama penumpang maksimal 255 karakter',
        ]);

        // Cek apakah kursi sudah terpakai oleh penumpang lain
        if ($request->kursi_id) {
            $kursiTerpakai = Penumpang::where('kursi_id', $request->kursi_id)
                ->where('id_penumpang', '!=', $id_penumpang)
                ->exists();
            if ($kursiTerpakai) {
                return back()->withInput()->withErrors(['kursi_id' => 'Kursi sudah terpakai oleh penumpang lain']);
            }
        }

        $penumpang->update([
            'kursi_id' => $request->kursi_id,
            'nama_penumpang' => $request->nama_penumpang,
        ]);

        return redirect()->route('admin.penumpang')->with('success', 'Data penumpang berhasil diperbarui');
    }
    public function destroy($id_penumpang)
    {
        $penumpang = Penumpang::findOrFail($id_penumpang);
        $penumpang->delete();

        return redirect()->route('admin.penumpang')->with('success', 'Penumpang berhasil dihapus');
    }
}
