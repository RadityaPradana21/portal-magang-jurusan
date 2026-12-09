<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user !== null, 401);
        abort_unless(in_array($user->role, $roles, true), 403);

        if ($user->status === 'suspended') {
            abort(403);
        }

        if ($user->role === 'hr' && $user->status === 'pending') {
            if ($request->routeIs('hr.verifikasi-menunggu')) {
                return $next($request);
            }

            return redirect()->route('hr.verifikasi-menunggu');
        }

        return $next($request);
    }
}
