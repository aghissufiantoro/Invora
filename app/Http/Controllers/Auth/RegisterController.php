<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman form register.
     * Jika sudah login, langsung redirect.
     */
    public function showForm()
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user()->role);
        }

        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun pembeli baru.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username', 'alpha_num:ascii'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai, coba yang lain.',
            'username.alpha_num' => 'Username hanya boleh huruf dan angka, tanpa spasi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Buat user baru dengan role 'pembeli'
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pembeli',  // selalu pembeli saat register publik
        ]);

        // Langsung login setelah daftar
        Auth::login($user);

        return redirect()->route('landing_page.index')
            ->with('success', 'Selamat datang, ' . $user->name . '! Akun berhasil dibuat.');
    }

    /**
     * Helper redirect berdasarkan role (sama dengan LoginController).
     */
    private function redirectAfterLogin(string $role): \Illuminate\Http\RedirectResponse
    {
        return match ($role) {
            'owner', 'karyawan' => redirect()->route('dashboard'),
            'pembeli' => redirect()->route('landing_page.index'),
            default => redirect('/'),
        };
    }
}