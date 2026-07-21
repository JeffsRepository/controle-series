<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginStoreRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(LoginStoreRequest $request)
    {
        $credentials = $request->validated();
        
        if (Auth::attempt($credentials) === false) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $user = Auth::user();

        //deletar outros tokens armazenados pelo usuario:
        $user->tokens()->delete();

        if ($user->admin) {

            $token = $user->createToken('tokenAdmin', ['*']);

            return response()->json([
                'token' => $token->plainTextToken,
                'user' => new UserResource($user)
            ]);
        }
        
        //criando outro token para usuario
        //se usuario pode fazer alguma ação:
        //$token = $user->createToken('token', 'series:delete');

        $token = $user->createToken(
            'tokenPublic',
            [
                'buscar:series',
                'show:serie',
                'temporadas:serie',
                'episodios:serie'
            ]
        );

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => new UserResource($user)
        ]);
    }
}
