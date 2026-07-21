<?php

namespace App\Repositories;

use App\DTOs\SerieData;
use App\Models\Episode;
use App\Models\Season;
use App\Models\Serie;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Override;

class EloquentSeriesRepository implements InterfaceSeriesRepository
{
    public function add(SerieData $data): Serie
    {
        return DB::transaction(function() use($data) {
            $series = Serie::create([
                'nome' => $data->nome,
                'cover' => $data->coverPath
            ]);

            $seasons = [];

            for($i = 1; $i <= $data->seasonsQty; $i++){
                $seasons[] = [
                    'series_id' => $series->id,
                    'number' => $i
                ];
            }
            Season::insert($seasons);

            $series->load('seasons');

            $episodes = [];
            
            foreach($series->seasons as $season){
                for($j = 1; $j <= $data->episodesPerSeason; $j++){
                    $episodes[] = [
                        'season_id' => $season->id,
                        'number' => $j
                    ];
                }
            }
            Episode::insert($episodes);

            return $series;
        });
    }

    #[Override]
    public function search(User $user, string $search): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator $series */

        $series = Serie::query()
            ->where('nome', 'like', "%{$search}%")
            ->paginate(5) //Objeto Paginator
            ->through(  //transformar ele retorna apenas os itens modificados e descarta toda as informações de paginação, por isso vou usar o through
                function ($serie) use ($user) {
                    $serie->progress = $serie->progressUser($user); //Retirar pois é regra de negócio

                    return $serie;
                }
            );

        return $series;
    }

    #[Override]
    public function getAllSeriesWithReviews(User $user): LengthAwarePaginator
    {
        $query = Serie::query()
            ->withCount([
                'reviews as comments_count' => function ($query) {
                    $query->whereNotNull('comment')
                          ->where('comment', '!=', '');
                }, 'favorites'
            ])
            ->withAvg('reviews', 'rating') // Isso adiciona uma coluna na Model Serie chamada: <relacionamento>_avg_<coluna>, reviews_avg_rating||| Mesma coisa acontece com comments_count essa coluna vai p/ Model Serie
            ->withExists([
                'favorites as is_favorite' => function ($query) use ($user){
                    $query->where('users_id', $user->id);
                }
            ]);

        /** @var LengthAwarePaginator $series*/
        $series = $query->paginate(5);

        $series->getCollection()->transform(function ($serie) use ($user){
            $serie->progress = $serie->progressUser($user);

            return $serie;
        });

        return $series;
    }

    #[Override]
    public function showSerie(int $serie, User $user): Serie
    {
        return Serie::query()
            ->with(['seasons.episodes', 
                    'reviews' => function($q) {
                        $q->select('id', 'users_id', 'series_id', 'comment')
                        ->whereNotNull('comment')
                        ->where('comment', '!=', '')
                        ->with('users:id,name'); //review terá um obejto dentro, onde terá acesso ao nome do usuario. Ex.: $review->users->name. Para mostrar quem comentou aquela serie.
                    }
            ])
            ->withCount([
                'favorites',
                'reviews as comments_count' => function ($q) {
                    $q->whereNotNull('comment')
                    ->where('comment', '!=', '');
                }
            ])
            ->withAvg('reviews', 'rating')
            ->withExists([
                'favorites as is_favorite' => function($query) use ($user) {
                    $query->where('users_id', $user->id);
                }
            ])
            ->findOrFail($serie);
    }

    #[Override]
    public function getEpisodeWatchedIds(User $user): array
    {
        return $episodeWatched = $user->episodes()
            ->wherePivot('watched', true)
            ->pluck('episodes.id')
            ->toArray();
    }

    #[Override]
    public function updateSerie(array $data, Serie $serie): Serie
    {
        $serie->fill($data);
        $serie->save();

        return $serie;
    }

    #[Override]
    public function destroySerie(int $serie): int
    {
        return Serie::destroy($serie);
    }
}