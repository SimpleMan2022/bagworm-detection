<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            abort(403, 'Akses Ditolak. Halaman ini hanya untuk pengguna dengan hak akses ' . str_replace('_', ' ', $role) . '.');
        }

        return $next($request);
    }
}
