<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\TrafficHubToken;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrafficHubAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization');
        
        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['error' => 'Unauthenticated. Missing API Key.'], 401);
        }

        $plainToken = str_replace('Bearer ', '', $header);
        $hashedToken = hash('sha256', $plainToken);

        $token = TrafficHubToken::where('token', $hashedToken)
            ->where('is_active', true)
            ->first();

        if (!$token) {
            return response()->json(['error' => 'Invalid or revoked API Key.'], 401);
        }

        // Update last used timestamp
        $token->update(['last_used_at' => now()]);

        return $next($request);
    }
}
