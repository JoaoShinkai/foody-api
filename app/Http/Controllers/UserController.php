<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\LoginUserRequest;
use App\Http\Resources\DefaultResource;
use App\Services\User\CreateUserService;
use App\Services\User\ListUserService;
use App\Services\User\LoginUserService;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private CreateUserService $createUserService,
        private ListUserService $listUserService,
        private LoginUserService $loginUserService,
    ) {}

    public function create(CreateUserRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->createUserService->execute($data));
    }

    public function list()
    {
        return new DefaultResource($this->listUserService->execute());
    }

    public function login(LoginUserRequest $req)
    {
        $data = $req->validated();

        return new DefaultResource($this->loginUserService->execute($data));
    }
}
