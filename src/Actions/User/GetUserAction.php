<?php

namespace Alfabet\Actions\User;

use Alfabet\Actions\Concerns\AsAction;
use Alfabet\Http\Resources\UserResource;
use Alfabet\Http\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GetUserAction
{
    use AsAction;

    public function __construct(
        private UserService $userService
    ) {}

    public function handle()
    {
        try {
            return $this->paginationResponse(data: $this->userService->withPaginate(limit: 10), message: "Users retrieved successfully");
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function asController(Request $request): JsonResponse
    {
        return $this->handle();
    }
}
