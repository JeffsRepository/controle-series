<?php

namespace App\Providers;

use App\Repositories\EloquentUserRepository;
use App\Repositories\InterfaceUserRepository;
use Illuminate\Support\ServiceProvider;

class UsersRepositoryProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceUserRepository::class => EloquentUserRepository::class
    ];
}
