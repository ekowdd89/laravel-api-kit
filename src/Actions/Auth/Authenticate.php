<?php

namespace Alfabet\Actions\Auth;

// use Alfabet\Http\Requests\AuthCredentialRequest;

use Alfabet\Actions\Concerns\AsAction;
use Alfabet\Http\Requests\AuthCredentialRequest;
use Alfabet\Traits\ApiResponder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class Authenticate
{
    use AsAction;
    public function handle(array $credential)
    {
        if (!$token = JWTAuth::attempt($credential)) {
            return $this->unauthorizedResponse(message: 'Unauthorized', statusCode: 401);
        }
        return $this->respondWithToken($token);
    }

    public function asController(AuthCredentialRequest $request)
    {
        $validator = $request->validated();
        if (!$validator) {
            return $this->validateErrorResponse(errors: $validator->errors());
        }
        return $this->handle($request->only('email', 'password'));
    }
    protected function respondWithToken($token): JsonResponse
    {
        return response()->json(
            [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth()->factory()->getTTL() * 60,
                'user' => auth()->user()
            ]
        );
    }
}
