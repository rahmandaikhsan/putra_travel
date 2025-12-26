<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rute;

class RuteTravelController extends Controller
{
    public function ruteTravel()
    {
        $rutes = Rute::all();
        return view('admin.mod_ruteTravel.ruteTravel', compact('rutes'));
    }

    public function create()
    {
        return view('admin.mod_ruteTravel.ruteTravelCreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_rute' => 'required|unique:tbl_rute,kode_rute|max:10',
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0'
        ]);

        Rute::create($request->all());

        return redirect()->route('admin.rute.travel')->with('success', 'Rute berhasil ditambahkan!');
    }

    public function edit($id_rute)
    {
        $rute = Rute::findOrFail($id_rute);
        return view('admin.mod_ruteTravel.ruteTravelEdit', compact('rute'));
    }

    public function update(Request $request, $id_rute)
    {
        $rute = Rute::findOrFail($id_rute);

        $request->validate([
            'kode_rute' => 'required|max:10|unique:tbl_rute,kode_rute,' . $rute->id_rute . ',id_rute',
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0'
        ]);

        $rute->update($request->all());

        return redirect()->route('admin.rute.travel')->with('success', 'Rute berhasil diperbarui!');
    }

    public function destroy($id_rute)
    {
        $rute = Rute::findOrFail($id_rute);
        $rute->delete();

        return redirect()->route('admin.rute.travel')->with('success', 'Rute berhasil dihapus!');
    }
}
