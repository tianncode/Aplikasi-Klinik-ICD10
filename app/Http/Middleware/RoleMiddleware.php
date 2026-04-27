<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Ambil semua role user
        $userRoles = $user->roles->pluck('name')->toArray();

        // Jika user tidak punya role sama sekali
        if (empty($userRoles)) {
            abort(403, 'Akun ini belum memiliki role.');
        }

        // Jika user adalah admin, izinkan semua akses
        if (in_array('admin', $userRoles)) {
            return $next($request);
        }

        // Cek apakah role user termasuk dalam daftar yang diizinkan
        if (!array_intersect($userRoles, $roles)) {

            // Flash message ke session
            $message = 'Anda tidak memiliki akses ke halaman ini, Mau ngapain lu akses kesitu?';

            if (in_array('dokter', $userRoles)) {
                return redirect()->route('dokter.dashboard')->with('error', $message);
            }
            if (in_array('resepsionis', $userRoles)) {
                return redirect()->route('resepsionis.dashboard')->with('error', $message);
            }
            if (in_array('farmasi', $userRoles)) {
                return redirect()->route('farmasi.dashboard')->with('error', $message);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
