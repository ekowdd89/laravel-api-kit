<?php

namespace Alfabet\Actions\Auth;

use Alfabet\Actions\Concerns\AsAction;
use Alfabet\Http\Requests\RegisterFormRequest;
use Alfabet\Http\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegisterAction
{
    use AsAction;

    public function __construct(
        private UserService $userService
    ) {}

    public function handle(
        array $payload
    ) {
        try {
            $user = $this->userService->create($payload);
            return $this->successResponse(data: $user, message: "User created successfully");
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }
    public function asController(RegisterFormRequest $request)
    {
        $validator = $request->validated();
        if (!$validator) {
            return $this->validateErrorResponse(errors: $validator);
        }
        return $this->handle($request->all());
    }
}
