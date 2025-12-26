<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Supir;

class MobilController extends Controller
{
    public function Mobil()
    {
        $mobils = Mobil::all();
        return view('admin.mod_mobil.mobil', compact('mobils'));
    }

    public function tambahMobil()
    {
        $supirs = Supir::all();
        return view('admin.mod_mobil.tambahMobil', compact('supirs'));
    }


    public function storeMobil(Request $request)
    {
        $request->validate([
            'id_supir' => 'required|integer|exists:tbl_supir,id_supir',
            'nama_mobil' => 'required|string|max:100',
            'no_plat' => 'required|string|max:20',
            'kursi_total' => 'required|integer',
            'status' => 'required|in:tersedia,sedang_berangkat,tidak_aktif'
        ]);

        $fileName = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            $path = public_path('assets-admin/image/foto-mobil');
            if (!file_exists($path))
                mkdir($path, 0777, true);

            $file->move($path, $fileName);
        }

        Mobil::create([
            'id_supir' => $request->id_supir,
            'nama_mobil' => $request->nama_mobil,
            'no_plat' => $request->no_plat,
            'kursi_total' => $request->kursi_total,
            'status' => $request->status
        ]);

        return redirect()->route('admin.mobil')
            ->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function editMobil($id)
    {
        $mobil = Mobil::findOrFail($id);
        $supirs = Supir::all();

        return view('admin.mod_mobil.editMobil', compact('mobil', 'supirs'));
    }


    public function updateMobil(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $request->validate([
            'id_supir' => 'required|integer|exists:tbl_supir,id_supir',
            'nama_mobil' => 'required|string|max:100',
            'no_plat' => 'required|string|max:20',
            'kursi_total' => 'required|integer',
            'status' => 'required|in:tersedia,sedang_berangkat,tidak_aktif'
        ]);

        $fileName = $mobil->gambar;

        if ($request->hasFile('gambar')) {

            if ($mobil->gambar && file_exists(public_path('assets-admin/image/foto-mobil/' . $mobil->gambar))) {
                unlink(public_path('assets-admin/image/foto-mobil/' . $mobil->gambar));
            }

            $file = $request->file('gambar');
            $fileName = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            $path = public_path('assets-admin/image/foto-mobil');
            if (!file_exists($path))
                mkdir($path, 0777, true);

            $file->move($path, $fileName);
        }

        $mobil->update([
            'id_supir' => $request->id_supir,
            'nama_mobil' => $request->nama_mobil,
            'no_plat' => $request->no_plat,
            'kursi_total' => $request->kursi_total,
            'status' => $request->status
        ]);

        return redirect()->route('admin.mobil')
            ->with('success', 'Data mobil berhasil diperbarui!');
    }


    public function deleteMobil($id)
    {
        $mobil = Mobil::findOrFail($id);

        if ($mobil->gambar && file_exists(public_path('assets-admin/image/foto-mobil/' . $mobil->gambar))) {
            unlink(public_path('assets-admin/image/foto-mobil/' . $mobil->gambar));
        }

        $mobil->delete();

        return redirect()->route('admin.mobil')
            ->with('success', 'Mobil berhasil dihapus!');
    }

}
