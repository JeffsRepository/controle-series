<?php

namespace App\Providers;

use App\Repositories\EloquentReviewController;
use App\Repositories\InterfaceReviewController;
use Illuminate\Support\ServiceProvider;

class ReviewControllerProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceReviewController::class => EloquentReviewController::class,
    ];
}
