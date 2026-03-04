<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\CreateCompanyRequest;
use App\Http\Requests\Company\LoginCompanyRequest;
use App\Http\Resources\DefaultResource;
use App\Services\Company\CreateCompanyService;
use App\Services\Company\LoginCompanyService;

class CompanyController extends Controller
{
    public function __construct(
        private CreateCompanyService $createCompanyService,
        private LoginCompanyService $loginCompanyService,
    ) {}

    public function create(CreateCompanyRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->createCompanyService->execute($data));
    }

    public function login(LoginCompanyRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->loginCompanyService->execute($data));
    }
}
