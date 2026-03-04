<?php

namespace App\Services\Company;

use App\Exceptions\ApiException;
use App\Repositories\CompanyRepository;
use Illuminate\Support\Facades\Hash;

class CreateCompanyService
{
    public function __construct(protected CompanyRepository $companyRepository) {}

    public function execute($company)
    {
        $cnpjAlreadyExists = $this->companyRepository->findByCnpj($company['cnpj']);

        if ($cnpjAlreadyExists) {
            throw new ApiException('CNPJ já cadastrado no sistema', 422);
        }

        $emailAlreadyExists = $this->companyRepository->findByEmail($company['email']);

        if ($emailAlreadyExists) {
            throw new ApiException('Email já cadastrado no sistema', 422);
        }

        $company['password'] = Hash::make($company['password']);

        return $this->companyRepository->create($company);
    }
}
