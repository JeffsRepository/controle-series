<?php

namespace App\Providers;

use App\Repositories\EloquentSeriesRepository;
use App\Repositories\InterfaceSeriesRepository;
use Illuminate\Support\ServiceProvider;

class SeriesRepositoryProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceSeriesRepository::class => EloquentSeriesRepository::class,
    ];
}
