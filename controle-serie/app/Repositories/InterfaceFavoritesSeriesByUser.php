<?php

namespace App\Repositories;

use App\Models\Favorites;
use App\Models\Serie;
use App\Models\User;

interface InterfaceFavoritesSeriesByUser
{
    public function firstOrCreateByFavoritesUser(int $userId, int $seriesId): Favorites;
    public function destroyFavoriteByUser(User $user, Serie $serie): void;
}