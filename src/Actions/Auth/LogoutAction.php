<?php

namespace Alfabet\Actions\Auth;

use Illuminate\Http\Request;

class LogoutAction
{
    use \Alfabet\Actions\Concerns\AsAction;

    public function handle()
    {
        auth()->logout();

        return $this->successResponse(message: 'Logged out successfully');
    }

    public function asController(Request $request)
    {
        return $this->handle();
    }
}
