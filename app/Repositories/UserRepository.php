<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{

    public function create($user)
    {
        return User::create($user);
    }

    public function list()
    {
        return User::get();
    }

    public function findByEmail($email)
    {
        return User::where('email', $email)->first();
    }
}
