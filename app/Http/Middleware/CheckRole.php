<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Usage in route: ->middleware('role:admin') or ->middleware('role:admin,manager')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            // Check if it's an API request or web request
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect('/login');
        }

        if (! $user->hasRole($roles)) {
            // Check if it's an API request or web request
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Forbidden. Insufficient role privileges.',
                    'required_roles' => $roles,
                    'your_role'      => $user->role,
                ], 403);
            }
            // For web, redirect to dashboard with error
            return redirect('/traffic-hub/dashboard')->with('error', 'Accès refusé. Rôle insuffisant.');
        }

        return $next($request);
    }
}
