<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // allow if logged in AND is_admin true
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
