<?php

namespace App\Repositories;

use App\Models\User;
use Override;

class EloquentRegisterController implements InterfaceRegisterController
{
    #[Override]
    public function createRegisterEloquent(array $array): User
    {
        return User::create([
            'name' => $array['name'],
            'email' => $array['email'],
            'password' => $array['password']
        ]);
    }
}