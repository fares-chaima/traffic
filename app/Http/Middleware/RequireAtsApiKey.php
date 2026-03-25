<?php

namespace App\Http\Middleware;

use App\Models\VirtualAtsClient;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RequireAtsApiKey
{
    /**
     * @param  Closure(Request): JsonResponse  $next
     */
    public function handle(Request $request, Closure $next): JsonResponse
    {
        $apiKey = (string) ($request->header('X-ATS-KEY') ?? $request->query('api_key', ''));
        $sdkToken = (string) ($request->bearerToken() ?? $request->header('X-ATS-TOKEN', ''));

        if ($apiKey === '' && $sdkToken === '') {
            return response()->json([
                'message' => 'Missing ATS credentials. Provide X-ATS-KEY or bearer token.',
            ], 401);
        }

        $client = null;
        if ($apiKey !== '') {
            $client = VirtualAtsClient::query()
                ->where('api_key', $apiKey)
                ->where('is_active', true)
                ->first();
        }

        if (! $client && $sdkToken !== '') {
            $candidates = VirtualAtsClient::query()
                ->whereNotNull('sdk_token_hash')
                ->where('is_active', true)
                ->get();

            foreach ($candidates as $candidate) {
                if ($candidate->token_expires_at && $candidate->token_expires_at->isPast()) {
                    continue;
                }

                if (Hash::check($sdkToken, (string) $candidate->sdk_token_hash)) {
                    $client = $candidate;
                    break;
                }
            }
        }

        if (! $client) {
            return response()->json([
                'message' => 'Invalid ATS credentials.',
            ], 403);
        }

        $request->attributes->set('ats_client', $client);

        return $next($request);
    }
}
