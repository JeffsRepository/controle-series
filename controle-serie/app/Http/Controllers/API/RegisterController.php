<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\RegisterControllerUser;
use App\Service\RegisterControllerService;

class RegisterController extends Controller
{
    public function __construct(private RegisterControllerService $registerService)
    {
    }

    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();
        $user = $this->registerService->createRegister($data);

        return new RegisterControllerUser($user);
    }
}
