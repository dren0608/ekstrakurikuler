<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage in routes: ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            // Not authenticated; let auth middleware handle it
            abort(403, 'Unauthorized.');
        }

        if (! in_array($user->role, $roles)) {
            // Friendly redirect so users see a helpful message instead of raw 403
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }

            return redirect()->route('dashboard')->with('status', 'Akses ditolak: kamu tidak memiliki izin untuk halaman ini.');
        }

        return $next($request);
    }
}
