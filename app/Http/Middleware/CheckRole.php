<?php

namespace App\Http\Middleware;

use Closure;

class CheckRole
{
    public function handle($request, Closure $next, string $role)
    {
        abort_unless($request->user()?->role === $role, 403);
        return $next($request);
    }
}
