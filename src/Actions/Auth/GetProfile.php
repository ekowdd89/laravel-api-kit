<?php

namespace Alfabet\Actions\Auth;

use Alfabet\Actions\Concerns\AsAction;
use Illuminate\Http\Request;

class GetProfile
{
    use AsAction;


    public function handle()
    {
        $user = auth()->user();
        return $this->successResponse(data: $user, message: "Profile retrieved successfully");
    }

    public function asController(Request $request)
    {
        return $this->handle();
    }
}
