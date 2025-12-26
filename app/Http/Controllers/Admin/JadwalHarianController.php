<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalHarian;
use App\Models\Jadwal;
use App\Models\Mobil;

class JadwalHarianController extends Controller
{
    public function jadwalHarian()
    {
        $jadwalHarian = JadwalHarian::with(['jadwal.rute', 'mobil'])
            ->orderBy('tanggal', 'DESC')
            ->get();

        return view('admin.mod_jadwalHarian.jadwalHarian', compact('jadwalHarian'));
    }

    public function create()
    {
        $jadwals = Jadwal::with('rute')->get();
        $mobils = Mobil::where('status', 'tersedia')->get();

        return view('admin.mod_jadwalHarian.jadwalHarianCreate', compact('jadwals', 'mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:tbl_jadwal,id_jadwal',
            'id_mobil' => 'required|exists:tbl_mobil,id_mobil',
            'tanggal' => 'required|date',
            'status' => 'required|in:pending,berangkat,batal'
        ], [
            'id_jadwal.required' => 'Jadwal harus dipilih',
            'id_mobil.required' => 'Mobil harus dipilih',
            'tanggal.required' => 'Tanggal harus diisi',
            'status.required' => 'Status harus dipilih'
        ]);

        JadwalHarian::create([
            'jadwal_id' => $request->id_jadwal,
            'mobil_id' => $request->id_mobil,
            'tanggal' => $request->tanggal,
            'status' => $request->status
        ]);


        return redirect()->route('admin.jadwal.harian')
            ->with('success', 'Jadwal harian berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwalHarian = JadwalHarian::findOrFail($id);
        $jadwal = Jadwal::with('rute')->get();
        $mobil = Mobil::get();

        return view('admin.mod_jadwalHarian.jadwalHarianEdit', compact('jadwalHarian', 'jadwal', 'mobil'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:tbl_jadwal,id_jadwal',
            'id_mobil' => 'required|exists:tbl_mobil,id_mobil',
            'tanggal' => 'required|date',
            'status' => 'required|in:pending,berangkat,batal'
        ], [
            'id_jadwal.required' => 'Jadwal harus dipilih',
            'id_mobil.required' => 'Mobil harus dipilih',
            'tanggal.required' => 'Tanggal harus diisi',
            'status.required' => 'Status harus dipilih'
        ]);

        $jadwalHarian = JadwalHarian::findOrFail($id);
        $jadwalHarian->update([
            'id_jadwal' => $request->id_jadwal,
            'id_mobil' => $request->id_mobil,
            'tanggal' => $request->tanggal,
            'status' => $request->status
        ]);

        return redirect()->route('admin.jadwal.harian')
            ->with('success', 'Jadwal harian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwalHarian = JadwalHarian::findOrFail($id);
        $jadwalHarian->delete();

        return redirect()->route('admin.jadwal.harian')
            ->with('success', 'Jadwal harian berhasil dihapus!');
    }
}