<?php

namespace Alfabet\Middlewares;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenValid
{
    public function handle(Request $request, Closure $next): Response
    {
        $jwt = $request->bearerToken();

        if (is_null($jwt)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $pkey = file_get_contents(base_path('secrets/public.key'));
        try {
            $decoded = JWT::decode($jwt, new Key($pkey, 'RS256'));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
        $request->merge(['user_id' => $decoded->sub]);
        return $next($request);
    }
}
