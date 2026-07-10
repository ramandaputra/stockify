<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // Jalankan Absen Masuk
    public function absenMasuk(Request $request)
    {
        $request->validate([
            'shift' => 'required|in:Pagi,Malam'
        ]);

        $userId = Auth::id() ?? 2; // Default fallback ke user ID 2 jika ngetes tanpa login middleware

        // Cek apakah hari ini user sudah absen masuk dan belum absen pulang
        $sudahAbsen = Absensi::where('user_id', $userId)
            ->whereNull('waktu_keluar')
            ->whereDate('waktu_masuk', Carbon::today())
            ->exists();

        if ($sudahAbsen) {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah melakukan absen masuk hari ini!'], 400);
        }

        $absensi = Absensi::create([
            'user_id' => $userId,
            'shift' => $request->shift,
            'waktu_masuk' => Carbon::now()
        ]);

        return response()->json(['status' => 'success', 'message' => 'Absen masuk berhasil jam ' . Carbon::now()->format('H:i')], 200);
    }

    // Jalankan Absen Pulang
    public function absenPulang()
    {
        $userId = Auth::id() ?? 2;

        // Cari data absen masuk hari ini yang kolom waktu_keluar-nya masih kosong
        $absensi = Absensi::where('user_id', $userId)
            ->whereNull('waktu_keluar')
            ->latest()
            ->first();

        if (!$absensi) {
            return response()->json(['status' => 'error', 'message' => 'Data absen masuk tidak ditemukan atau Anda sudah absen pulang!'], 400);
        }

        $absensi->update([
            'waktu_keluar' => Carbon::now()
        ]);

        return response()->json(['status' => 'success', 'message' => 'Absen pulang berhasil. Terima kasih atas kerja kerasnya!'], 200);
    }
}
