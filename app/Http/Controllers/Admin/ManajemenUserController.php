<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ManajemenUserController extends Controller
{
    /**
     * Menampilkan daftar semua user
     */
    public function users()
    {
        $users = User::orderBy('id', 'asc')->get();
        return view('admin.mod_user.user', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat user baru
     */
    public function create()
    {
        return view('admin.mod_user.userCreate');
    }

    /**
     * Menyimpan user baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:tbl_users,email',
            'no_telp' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,customer'
        ]);

        // Hash password sebelum disimpan
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit user
     */
    public function edit($id_user)
    {
        $user = User::findOrFail($id_user);
        return view('admin.mod_user.userEdit', compact('user'));
    }

    /**
     * Update user di database
     */
    public function update(Request $request, $id_user)
    {
        $user = User::findOrFail($id_user);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('tbl_users', 'email')->ignore($user->id)
            ],
            'no_telp' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,customer'
        ]);

        // Hanya update password jika diisi
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Menghapus user dari database
     */
    public function destroy($id_user)
    {
        $user = User::findOrFail($id_user);

        // Cegah penghapusan diri sendiri jika diperlukan
        if (auth()->check() && auth()->id() == $user->id) {
            return redirect()->route('admin.user')
                ->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.user')
            ->with('success', 'User berhasil dihapus!');
    }
}