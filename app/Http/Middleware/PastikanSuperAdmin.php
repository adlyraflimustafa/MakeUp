<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PastikanSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user && $user->isSuperAdmin() && $user->aktif, 403, 'Hanya Super Admin aktif yang dapat membuka halaman ini.');

        return $next($request);
    }
}
