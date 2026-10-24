<?php

namespace App\Http\Middlewares;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle($request, Closure $next, string $role)
    {
        if (auth()->check() && auth()->user()->role_id == $role) {
            return $next($request);
        }
        abort(403);
    }
}
