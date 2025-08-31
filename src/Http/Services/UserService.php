<?php

namespace Alfabet\Http\Services;

use Alfabet\Http\Contracts\UserContract;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserService
{
    public function __construct(
        private UserContract $userRepository
    ) {}

    public function all()
    {
        if (is_null($this->userRepository->all())) {
            throw new NotFoundHttpException('User record empty', code: 404);
        }
        return $this->userRepository->all();
    }
    public function withPaginate(int $limit)
    {
        if (is_null($this->userRepository->withPaginate(limit: $limit))) {
            throw new NotFoundHttpException('User record empty', code: 404);
        }
        return $this->userRepository->withPaginate(limit: $limit);
    }
    public function create(array $payload)
    {
        $payload['password'] = bcrypt($payload['password']);
        return $this->userRepository->create($payload);
    }
}
