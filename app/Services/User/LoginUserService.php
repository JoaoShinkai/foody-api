<?php

namespace App\Services\User;

use App\Exceptions\ApiException;
use App\Repositories\UserRepository;

class LoginUserService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function execute($loginPayload)
    {
        $user = $this->userRepository->findByEmail($loginPayload['email']);

        if (!$user) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        $token = auth('user')->attempt($loginPayload);

        if (!$token) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        return [
            'access_token' => $token,
            'user' => $user,
        ];
    }
}
