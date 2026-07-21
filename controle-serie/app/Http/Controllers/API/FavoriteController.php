<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoritesSeriesUserResource;
use App\Models\Favorites;
use App\Models\Serie;
use App\Service\FavoriteService;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct(private FavoriteService $favoriteService)
    {
    }

    public function store(Serie $series)
    {
        $user = Auth::user();

        $favorites = $this->favoriteService->registerFavoritesSeriesByUser($user->id, $series);

        $message = $favorites->wasRecentlyCreated
                   ? "A Serie {$series->nome} foi favorita com sucesso"
                   : "A serie {$series->nome} já estava favoritada";

        return new FavoritesSeriesUserResource($favorites, $message);

    }

    public function destroy(Serie $series)
    {
        $user = Auth::user();
        $this->favoriteService->destroyFavorite($user, $series);

        return response()->noContent();
    }
}
