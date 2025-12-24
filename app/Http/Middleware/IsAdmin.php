<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Si no hay usuario logueado o no es admin => 403
        if (! $request->user()?->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
