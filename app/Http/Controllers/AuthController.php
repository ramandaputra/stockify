<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Memproses autentikasi menggunakan kode PIN 6-Digit
     */
    public function login(Request $request)
    {
        // 1. Bersihkan input PIN dari spasi yang tidak disengaja (antisipasi whitespace)
        $request->merge([
            'pin' => trim($request->pin)
        ]);

        // 2. Validasi input PIN wajib berupa string berukuran tepat 6 karakter
        $request->validate([
            'pin' => 'required|string|size:6',
        ]);

        // 3. Cari user berdasarkan PIN biasa (Plain Text)
        $user = User::where('pin', $request->pin)->first();

        // 4. OPSI CADANGAN: Jika PIN di database di-hash/enkripsi (Bcrypt)
        // Hapus tanda komentar (uncomment) blok di bawah ini jika login plain text di atas gagal
        /*
        $user = null;
        $allUsers = User::all();
        foreach ($allUsers as $u) {
            if (Hash::check($request->pin, $u->pin)) {
                $user = $u;
                break;
            }
        }
        */

        // 5. Eksekusi Login jika User ditemukan
        if ($user) {
            // Daftarkan user ke session login Laravel
            Auth::login($user);

            // Tentukan rute pengalihan berdasarkan role pengguna
            // Jika role-nya owner ke dashboard owner, jika kasir/lainnya ke halaman kasir
            $redirectTo = ($user->role === 'owner') 
                ? route('owner.dashboard') 
                : route('kasir.index');

            // Kembalikan respons sukses berformat JSON untuk dibaca JavaScript
            return response()->json([
                'status' => 'success',
                'nama' => $user->name,
                'redirect_to' => $redirectTo
            ], 200);
        }

        // 6. Jika PIN tidak ditemukan / salah, kirim respons gagal
        return response()->json([
            'status' => 'error',
            'message' => 'PIN salah atau user tidak terdaftar. Akses ditolak!'
        ], 401);
    }

    /**
     * Memproses fitur keluar dari sistem (Logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hancurkan session dan buat ulang token CSRF demi keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}