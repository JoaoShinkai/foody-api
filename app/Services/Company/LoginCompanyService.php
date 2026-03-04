<?php

namespace App\Services\Company;

use App\Exceptions\ApiException;
use App\Repositories\CompanyRepository;

class LoginCompanyService
{
    public function __construct(
        protected CompanyRepository $companyRepository
    ) {}

    public function execute($loginPayload)
    {
        $company = $this->companyRepository->findByEmail($loginPayload['email']);

        if (!$company) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        $token = auth('company')->attempt($loginPayload);

        if (!$token) {
            throw new ApiException('Email e/ou senha inválidos', 401);
        }

        return [
            'access_token' => $token,
            'company' => $company,
        ];
    }
}
