<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\BukaKasir;
use Carbon\Carbon;

class AuthController extends Controller
{
    private const DEFAULT_ACCOUNTS = [
        'Owner' => 'Owner MUR Coffee',
        'Manager' => 'Manager MUR Coffee',
        'Shift Pagi' => 'Shift Pagi (08.00 - 16.00 WIB)',
        'Shift Malam' => 'Shift Malam (16.00 - 23.00 WIB)',
    ];

    /**
     * Memproses autentikasi berdasarkan akun terpilih, PIN 6-Digit,
     * dan wajib input Kas Awal untuk akun kasir (Shift Pagi / Shift Malam) jika shift hari ini belum dibuka.
     */
    public function login(Request $request)
    {
        $request->merge([
            'pin' => trim((string) $request->pin),
        ]);

        $request->validate([
            'account' => 'required|string|in:Owner,Manager,Shift Pagi,Shift Malam',
            'pin' => 'required|string|size:6',
            'kas_awal' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:500',
        ]);

        $accountRole = $request->account;
        $inputPin = $request->pin;

        $user = User::where('role', $accountRole)->first();
        if (!$user) {
            $user = User::create([
                'name' => self::DEFAULT_ACCOUNTS[$accountRole] ?? $accountRole,
                'role' => $accountRole,
                'pin' => '112233',
            ]);
        }

        $pinMatches = ($user->pin === $inputPin) || (str_starts_with((string) $user->pin, '$2y$') && Hash::check($inputPin, $user->pin));

        if (!$pinMatches) {
            return response()->json([
                'status' => 'error',
                'message' => 'PIN salah untuk akun ' . $accountRole . '. Silakan coba lagi.',
            ], 401);
        }

        // Akun kasir (Shift Pagi / Shift Malam) WAJIB input kas awal sebelum login selesai
        if (in_array($user->role, ['Shift Pagi', 'Shift Malam'], true)) {
            $today = Carbon::today()->toDateString();
            $sudahBuka = BukaKasir::whereDate('tanggal', $today)
                ->where('shift', $user->role)
                ->exists();

            if (!$sudahBuka) {
                if (!$request->filled('kas_awal') && $request->kas_awal !== 0 && $request->kas_awal !== '0') {
                    // Jangan login dulu sebelum kas awal diinput
                    return response()->json([
                        'status' => 'require_kas_awal',
                        'nama' => $user->name,
                        'role' => $user->role,
                        'message' => "PIN benar. Masukkan jumlah kas awal untuk membuka {$user->role}.",
                    ], 200);
                }

                BukaKasir::create([
                    'user_id' => $user->id,
                    'tanggal' => $today,
                    'shift' => $user->role,
                    'kas_awal' => (int) $request->kas_awal,
                    'catatan' => $request->catatan,
                    'waktu_buka' => Carbon::now(),
                ]);
            }
        }

        Auth::login($user);

        $redirectTo = in_array($user->role, ['Owner', 'Manager'], true)
            ? route('owner.dashboard')
            : route('kasir.index');

        return response()->json([
            'status' => 'success',
            'nama' => $user->name,
            'role' => $user->role,
            'redirect_to' => $redirectTo,
        ], 200);
    }

    /**
     * Memproses fitur keluar dari sistem (Logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
