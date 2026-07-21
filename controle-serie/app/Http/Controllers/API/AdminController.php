<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Service\UserService;


class AdminController extends Controller
{
    //declarar propriedade do tipo de UserService
    private UserService $service;

    //laravel me entrega uma instancia de UserService
    public function __construct(UserService $service)
    {
        //passo essa instancia pra propriedade da classe
        $this->service = $service;
    }

    public function adminUsers(RegisterUserRequest $request)
    {
        $user = $this->service->createAdmin($request->validated());

        return new UserResource($user);
    }
}