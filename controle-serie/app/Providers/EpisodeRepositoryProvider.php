<?php

namespace App\Providers;

use App\Repositories\EloquentEpisodeRepository;
use App\Repositories\InterfaceEpisodeRepository;
use Illuminate\Support\ServiceProvider;

class EpisodeRepositoryProvider extends ServiceProvider
{
    public array $bindings = [
        InterfaceEpisodeRepository::class => EloquentEpisodeRepository::class,
    ];
}
