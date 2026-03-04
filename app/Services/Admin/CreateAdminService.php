<?php

namespace App\Services\Admin;

use App\Repositories\AdminRepository;
use Exception;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class CreateAdminService
{
    public function __construct(protected AdminRepository $adminRepository) {}

    public function execute($admin)
    {
        $emailAlreadyExists = $this->adminRepository->findByEmail($admin['email']);

        if ($emailAlreadyExists) {
            throw new Exception('Admin com esse email já cadastrado no sistema');
        }

        $admin['password'] = Hash::make($admin['password']);

        $admin = $this->adminRepository->create($admin);

        $token = JWTAuth::fromUser($admin);

        return [
            'access_token' => $token,
            'admin' => $admin
        ];
    }
}
