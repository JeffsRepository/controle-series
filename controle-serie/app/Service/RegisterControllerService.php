<?php

namespace App\Service;

use App\Models\User;
use App\Repositories\InterfaceRegisterController;
use Illuminate\Support\Facades\Hash;

class RegisterControllerService
{
    public function __construct(private InterfaceRegisterController $registerEloquent)
    {
    }

    public function createRegister(array $array): User
    {
        $array['password'] = Hash::make($array['password']);
        return $this->registerEloquent->createRegisterEloquent($array);
    }
}