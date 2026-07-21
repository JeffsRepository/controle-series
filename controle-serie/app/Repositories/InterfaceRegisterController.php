<?php

namespace App\Repositories;

use App\Models\User;

interface InterfaceRegisterController
{
    public function createRegisterEloquent(array $array): User;
}