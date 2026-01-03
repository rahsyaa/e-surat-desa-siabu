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
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Belum login
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // 2. Role kosong / rusak
        if (!$user->role) {
            abort(403, 'Role akun tidak valid. Hubungi administrator.');
        }

        // 3. Role tidak sesuai route
        if (!in_array($user->role, $roles, true)) {

            // Redirect ke dashboard SESUAI role ASLI user
            return match ($user->role) {
                'admin'        => redirect()->route('admin.dashboard'),
                'staff'        => redirect()->route('staff.dashboard'),
                'kepala_desa'  => redirect()->route('kepala-desa.dashboard'),
                'warga'        => redirect()->route('warga.dashboard'),
                default        => abort(403, 'Role tidak dikenali oleh sistem.')
            };
        }

        // 4. Role sesuai → lanjut
        return $next($request);
    }
}
