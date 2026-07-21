<?php

namespace App\Providers;

use App\Repositories\EloquentRegisterController;
use App\Repositories\InterfaceRegisterController;
use Illuminate\Support\ServiceProvider;

class RegisterControllerProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceRegisterController::class => EloquentRegisterController::class
    ];
}
