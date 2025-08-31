<?php

namespace Alfabet\Actions\Auth;

use Alfabet\Actions\Concerns\AsAction;
use Illuminate\Http\Request;

class ResfreshTokenAction
{
    use AsAction;

    public function handle()
    {
        $token = auth()->refresh();

        return response()->json(
            [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth()->factory()->getTTL() * 60
            ]
        );
    }

    public function asController(Request $request)
    {
        return $this->handle();
    }
}
