<?php

namespace App\Services\User;

use App\Repositories\UserRepository;

class ListUserService
{

    public function __construct(protected UserRepository $userRepository) {}

    public function execute()
    {
        return $this->userRepository->list();
    }
}
