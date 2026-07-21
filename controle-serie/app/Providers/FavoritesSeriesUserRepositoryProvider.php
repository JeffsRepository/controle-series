<?php

namespace App\Providers;

use App\Repositories\EloquentFavoritesSeriesByUSer;
use App\Repositories\InterfaceFavoritesSeriesByUser;
use Illuminate\Support\ServiceProvider;

class FavoritesSeriesUserRepositoryProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceFavoritesSeriesByUser::class => EloquentFavoritesSeriesByUSer::class
    ];
}
