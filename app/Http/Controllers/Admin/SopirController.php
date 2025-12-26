<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supir;

class SopirController extends Controller
{
    public function supir()
    {
        $supirs = Supir::all();
        return view('admin.mod_supir.supir', compact('supirs'));
    }

    public function tambahSupir()
    {
        return view('admin.mod_supir.tambahSupir');
    }

    public function storeSupir(Request $request)
    {
        $request->validate([
            'nama_supir' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'no_sim' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Path tujuan
            $destinationPath = public_path('assets-admin/image/foto-supir');

            // Buat folder jika belum ada
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Pindahkan file
            $file->move($destinationPath, $photoName);
        }

        // Simpan ke database
        Supir::create([
            'nama_supir' => $request->nama_supir,
            'no_hp' => $request->no_hp,
            'no_sim' => $request->no_sim,
            'alamat' => $request->alamat,
            'photo' => $photoName, // simpan nama saja!
        ]);

        return redirect()->route('admin.supir')
            ->with('success', 'Supir berhasil ditambahkan!');
    }

    public function editSupir($id)
    {
        $supir = Supir::findOrFail($id);
        return view('admin.mod_supir.editSupir', compact('supir'));
    }

    public function updateSupir(Request $request, $id)
    {
        $request->validate([
            'nama_supir' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'no_sim' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $supir = Supir::findOrFail($id);
        $photoName = $supir->photo; // default = foto lama

        // Jika upload foto baru
        if ($request->hasFile('photo')) {

            // Hapus foto lama jika ada
            if ($supir->photo && file_exists(public_path('assets-admin/image/foto-supir/' . $supir->photo))) {
                unlink(public_path('assets-admin/image/foto-supir/' . $supir->photo));
            }

            $file = $request->file('photo');
            $photoName = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('assets-admin/image/foto-supir');
            if (!file_exists($destinationPath))
                mkdir($destinationPath, 0777, true);

            $file->move($destinationPath, $photoName);
        }

        // Update data
        $supir->update([
            'nama_supir' => $request->nama_supir,
            'no_hp' => $request->no_hp,
            'no_sim' => $request->no_sim,
            'alamat' => $request->alamat,
            'photo' => $photoName,
        ]);

        return redirect()->route('admin.supir')->with('success', 'Data supir berhasil diperbarui!');
    }

    public function deleteSupir($id)
    {
        $supir = Supir::findOrFail($id);

        // Cek foreign key — apakah supir masih dipakai mobil
        if ($supir->mobil()->count() > 0) {
            return redirect()->route('admin.supir')
                ->with('error', 'Supir tidak bisa dihapus karena masih digunakan pada data Mobil!');
        }

        // Hapus foto jika ada
        if ($supir->photo && file_exists(public_path('assets-admin/image/foto-supir/' . $supir->photo))) {
            unlink(public_path('assets-admin/image/foto-supir/' . $supir->photo));
        }

        // Hapus data
        $supir->delete();

        return redirect()->route('admin.supir')->with('success', 'Supir berhasil dihapus!');
    }

}
