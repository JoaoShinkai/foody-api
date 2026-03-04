<?php

namespace App\Services\User;

use App\Exceptions\ApiException;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class CreateUserService
{

    public function __construct(protected UserRepository $userRepository) {}

    public function execute($user)
    {

        $userAlreadyExists = $this->userRepository->findByEmail($user['email']);

        if ($userAlreadyExists) {
            throw new ApiException('Usuário com este email já cadastrado no sistema', 422);
        }

        $user['password'] = Hash::make($user['password']);

        return $this->userRepository->create($user);
    }
}
