<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Laravel\Sanctum\Exceptions\MissingAbilityException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        //Quando uma serie n eh encontrada ex.: {id->99999999}
        $this->renderable(function(NotFoundHttpException $e, $request){
            return response()->json([
                'status' => $e->getStatusCode(),
                'message' => 'Series not found'
            ], 404);
        });

        //Quando usuario não tem permissao para um recurso. Verificar as abilities do toke ao criar um usuario;
        $this->renderable(function(MissingAbilityException $e, $request){
            return response()->json([
                'status' => $e->getCode(),
                'message' => 'You dont have permission to access this resource'
            ]);
        });
    }
}
