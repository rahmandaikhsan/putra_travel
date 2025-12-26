<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Mobil;
use App\Models\Rute;

class JadwalTravelController extends Controller
{
    public function jadwalTravel()
    {
        $jadwalTravel = Jadwal::with(['rute'])
            ->orderBy('id_jadwal', 'DESC')
            ->get();

        return view('admin.mod_jadwalTravel.jadwalTravel', compact('jadwalTravel'));
    }


    public function create()
    {
        $rutes = Rute::all(); // Pastikan model Rute sudah dibuat
        return view('admin.mod_jadwalTravel.jadwalTravelCreate', compact('rutes'));
    }

    // app/Http\Controllers/Admin/JadwalTravelController.php
    public function toggleStatus(Request $request, $id_jadwal)
    {
        $request->validate([
            'status' => 'required|in:Tersedia,Tidak Tersedia'
        ]);

        $jadwal = Jadwal::findOrFail($id_jadwal);
        $jadwal->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.jadwal.travel')
            ->with('success', 'Status berhasil diubah!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rute_id' => 'required|exists:tbl_rute,id_rute',
            'jam_berangkat' => 'required|date_format:H:i',
            'kursi_total' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Tidak Tersedia'
        ], [
            'rute_id.required' => 'Rute harus dipilih',
            'jam_berangkat.required' => 'Jam berangkat harus diisi',
            'kursi_total.required' => 'Jumlah kursi harus diisi',
            'harga.required' => 'Harga harus diisi',
            'status.required' => 'Status harus dipilih'
        ]);

        Jadwal::create([
            'rute_id' => $request->rute_id,
            'jam_berangkat' => $request->jam_berangkat,
            'kursi_total' => $request->kursi_total,
            'harga' => $request->harga,
            'status' => $request->status
        ]);

        return redirect()->route('admin.jadwal.travel')
            ->with('success', 'Jadwal travel berhasil ditambahkan!');
    }

    public function edit($id_jadwal)
    {
        $jadwal = Jadwal::findOrFail($id_jadwal);
        $rutes = Rute::all();
        return view('admin.mod_jadwalTravel.jadwalTravelEdit', compact('jadwal', 'rutes'));
    }

    public function update(Request $request, $id_jadwal)
    {
        $request->validate([
            'rute_id' => 'required|exists:tbl_rute,id_rute',
            'jam_berangkat' => 'required|date_format:H:i',
            'kursi_total' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Tidak Tersedia'
        ], [
            'rute_id.required' => 'Rute harus dipilih',
            'jam_berangkat.required' => 'Jam berangkat harus diisi',
            'kursi_total.required' => 'Jumlah kursi harus diisi',
            'harga.required' => 'Harga harus diisi',
            'status.required' => 'Status harus dipilih'
        ]);

        $jadwal = Jadwal::findOrFail($id_jadwal);
        $jadwal->update([
            'rute_id' => $request->rute_id,
            'jam_berangkat' => $request->jam_berangkat,
            'kursi_total' => $request->kursi_total,
            'harga' => $request->harga,
            'status' => $request->status
        ]);

        return redirect()->route('admin.jadwal.travel')
            ->with('success', 'Jadwal travel berhasil diperbarui!');
    }


    public function destroy($id_jadwal)
    {
        $jadwalTravel = Jadwal::findOrFail($id_jadwal);
        $jadwalTravel->delete();

        return redirect()->route('admin.jadwal.travel')
            ->with('success', 'Jadwal travel berhasil dihapus!');
    }
}