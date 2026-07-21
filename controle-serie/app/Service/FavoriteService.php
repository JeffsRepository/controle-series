<?php

namespace App\Service;

use App\Models\Favorites;
use App\Models\Serie;
use App\Models\User;
use App\Repositories\InterfaceFavoritesSeriesByUser;

class FavoriteService
{
    public function __construct(private InterfaceFavoritesSeriesByUser $favoritesSeriesUser)
    {
    }

    public function registerFavoritesSeriesByUser(int $userId, Serie $series): Favorites
    {
        return $this->favoritesSeriesUser->firstOrCreateByFavoritesUser($userId, $series->id);
    }

    public function destroyFavorite(User $user, Serie $serie): void
    {
        $this->favoritesSeriesUser->destroyFavoriteByUser($user, $serie);
    }
}