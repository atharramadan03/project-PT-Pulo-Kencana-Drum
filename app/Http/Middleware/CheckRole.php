<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Memeriksa level_akses pengguna (owner / gudang) serta status_akun aktif.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status_akun !== 'aktif') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'form.email' => 'Akun Anda sedang dinonaktifkan. Hubungi Owner perusahaan.',
            ]);
        }

        if (! in_array($user->level_akses, $roles, true)) {
            $targetRoute = $user->isOwner() ? 'owner.dashboard' : 'gudang.dashboard';

            return redirect()->route($targetRoute)
                ->with('error', 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.');
        }

        return $next($request);
    }
}
