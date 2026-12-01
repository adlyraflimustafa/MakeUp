<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Hanya Super Admin/Pemilik dan Admin Operasional yang boleh masuk dasbor. */
class PastikanAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin() || ! $user->aktif) {
            Auth::logout();

            return redirect()->route('login')->withErrors(['email' => 'Akun Anda tidak memiliki akses ke dasbor.']);
        }

        return $next($request);
    }
}
