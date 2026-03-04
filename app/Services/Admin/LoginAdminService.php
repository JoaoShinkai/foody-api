<?php

namespace App\Services\Admin;

use App\Exceptions\ApiException;
use App\Repositories\AdminRepository;
use Exception;

class LoginAdminService
{
    public function __construct(protected AdminRepository $adminRepository) {}

    public function execute($loginPayload)
    {

        $admin = $this->adminRepository->findByEmail($loginPayload['email']);

        if (!$admin) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        $token = auth('admin')->attempt($loginPayload);

        if (!$token) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        return [
            'access_token' => $token,
            'admin' => $admin,
        ];
    }
}
