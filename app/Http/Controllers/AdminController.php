<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Http\Requests\Admin\CreateAdminRequest;
use App\Http\Requests\Admin\LoginAdminRequest;
use App\Http\Resources\DefaultResource;
use App\Services\Admin\CreateAdminService;
use App\Services\Admin\LoginAdminService;
use Exception;

class AdminController extends Controller
{
    public function __construct(
        private LoginAdminService $loginAdminService,
        private CreateAdminService $createAdminService
    ) {}

    public function login(LoginAdminRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->loginAdminService->execute($data));
    }

    public function create(CreateAdminRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->createAdminService->execute($data));
    }
}
