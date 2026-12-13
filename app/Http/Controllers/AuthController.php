<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

// untuk kelola autentikasi
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // tampilkan login
    public function login()
    {
        return view('auth.login', ['title' => 'Login']);
    }

    // tampilkan form registrasi
    public function register()
    {
        return view('auth.register', ['title' => 'Register']);
    }

    // proses registrasi pelanggan
    public function prosesRegister(Request $request)
    {
        // validasi input
        $validasi = $request->validate(
            [
                'nama' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|string|email|max:255|unique:users,email',
                'no_hp' => 'required|string|max:20',
                'alamat' => 'nullable|string|max:255',
                'password' => 'required|string|min:8|confirmed'
            ],
            [
                'nama.required' => 'Nama lengkap harus diisi.',
                'nama.string' => 'Nama lengkap harus berupa teks.',
                'nama.max' => 'Nama lengkap maksimal 255 karakter.',
                'username.required' => 'Username harus diisi.',
                'username.string' => 'Username harus berupa teks.',
                'username.max' => 'Username maksimal 255 karakter.',
                'username.unique' => 'Username sudah digunakan.',
                'email.required' => 'Email harus diisi.',
                'email.string' => 'Email harus berupa teks.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 255 karakter.',
                'email.unique' => 'Email sudah terdaftar.',
                'no_hp.required' => 'Nomor telepon harus diisi.',
                'no_hp.string' => 'Nomor telepon harus berupa teks.',
                'no_hp.max' => 'Nomor telepon maksimal 20 karakter.',
                'alamat.string' => 'Alamat harus berupa teks.',
                'alamat.max' => 'Alamat maksimal 255 karakter.',
                'password.required' => 'Password harus diisi.',
                'password.string' => 'Password harus berupa teks.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.'
            ]
        );

        // simpan data pelanggan
        User::create([
            'nama' => $validasi['nama'],
            'username' => $validasi['username'],
            'email' => $validasi['email'],
            'no_hp' => $validasi['no_hp'],
            'alamat' => $validasi['alamat'] ?? null,
            'password' => Hash::make($validasi['password'])
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan masuk ke akun Anda.');
    }

    // proses login
    public function prosesLogin(Request $request)
    {

        // validasi input
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // cek autentikasi login
        if (Auth::attempt($credentials)) {

            // update session
            $request->session()->regenerate();

            // simpan data pengguna login
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->intended('/');
            }
        }

        // jika gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Mengakhiri autentikasi pengguna
        Auth::logout();

        // Menghancurkan session
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        return redirect('login');
    }
}
