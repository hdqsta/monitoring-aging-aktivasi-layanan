<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!$request->user()) {
            abort(403);
        }

        // Support multiple roles separated by comma
        $allowedRoles = array_map('trim', explode(',', $roles));

        if (!in_array($request->user()->role, $allowedRoles)) {
            abort(403);
        }

        return $next($request);
    }
}
