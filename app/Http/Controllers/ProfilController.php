<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('user.profil.edit', [
            'user' => $request->user(),
            'title' => 'Profil Saya'
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $validasi = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255'
        ], [
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nama.required' => 'Nama lengkap harus diisi.',
            'no_hp.required' => 'Nomor telepon harus diisi.'
        ]);

        $user->nama = $validasi['nama'];
        $user->email = $validasi['email'];
        $user->no_hp = $validasi['no_hp'];
        $user->alamat = $validasi['alamat'] ?? null;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
