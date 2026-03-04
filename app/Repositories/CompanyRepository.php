<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\User;

class CompanyRepository
{
    public function create($company)
    {
        return Company::create($company);
    }

    public function findByEmail($email)
    {
        return Company::where('email', $email)->first();
    }

    public function findByCnpj($cnpj)
    {
        return Company::where('cnpj', $cnpj)->first();
    }
}
