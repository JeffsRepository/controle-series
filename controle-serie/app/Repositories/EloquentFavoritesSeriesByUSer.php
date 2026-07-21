<?php

namespace App\Repositories;

use App\Models\Favorites;
use App\Models\User;
use App\Models\Serie;
use Override;

class EloquentFavoritesSeriesByUSer implements InterfaceFavoritesSeriesByUser
{
    #[Override]
    public function firstOrCreateByFavoritesUser(int $userId, int $seriesId): Favorites
    {
        return Favorites::with(['series', 'users'])
        ->firstOrCreate([
            'users_id' => $userId,
            'series_id' => $seriesId
        ]);
    }

    #[Override]
    public function destroyFavoriteByUser(User $user, Serie $serie): void
    {
        Favorites::where('users_id', $user->id)
                        ->where('series_id', $serie->id)
                        ->delete();
    }
}