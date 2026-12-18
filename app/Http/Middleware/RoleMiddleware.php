<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Role 'Owner' setara dengan Superadmin dan selalu diizinkan mengakses seluruh fitur.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Silakan login terlebih dahulu.',
                ], 401);
            }
            return redirect()->route('login');
        }

        // Owner = Superadmin (akses penuh ke semua halaman & aksi)
        if ($user->role === 'Owner') {
            return $next($request);
        }

        if (!in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak untuk akun ' . $user->role . '.',
                ], 403);
            }
            return redirect()->route('kasir.index')->with('access_denied', 'Halaman tersebut hanya dapat diakses oleh ' . implode(' / ', $roles) . ' atau Owner.');
        }

        return $next($request);
    }
}
