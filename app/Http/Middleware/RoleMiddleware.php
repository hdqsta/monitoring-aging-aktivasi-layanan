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

        // Support multiple roles separated by comma, case-insensitive
        $allowedRoles = array_map(function($role) {
            return strtolower(trim($role));
        }, explode(',', $roles));

        $userRole = strtolower(trim($request->user()->role));

        if (!in_array($userRole, $allowedRoles)) {
            abort(403);
        }

        return $next($request);
    }
}
