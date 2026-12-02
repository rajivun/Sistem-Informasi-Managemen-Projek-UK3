<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hanya role bph dan staf yang boleh memakai aplikasi.
 * Akun lama (menengah/operasional) ditolak, termasuk jika sesinya masih aktif.
 */
class EnsureActiveRole {
    public function handle(Request $request, Closure $next): Response {
        $user = $request->user();
        if (!$user || !in_array($user->role, ['bph', 'staf'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->withErrors(['email' => 'Akun ini tidak memiliki akses ke aplikasi.']);
        }
        return $next($request);
    }
}
