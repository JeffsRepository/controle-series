<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Serie extends Model
{
    use HasFactory;

    //quando tiver Serie::create(request->all()) vem apenas o nome:
    protected $fillable = ['nome', 'cover'];

    //relacionamento de serie com temporadas:
    public function seasons()
    {
        return $this->hasMany(Season::class, 'series_id');
    }

    public function episodes()
    {
        return $this->hasManyThrough(Episode::class, Season::class, 'series_id');
    }

    public function reviews()
    {
        return $this->hasMany(Reviews::class, 'series_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorites::class, 'series_id');
    }

    protected static function booted()
    {
        self::addGlobalScope('ordered', function(Builder $queryBuilder){
            $queryBuilder->orderBy('nome');
        });
    }

    //Accessor: isso gera uma prop. chamada: cover_url
    public function getCoverUrlAttribute(): string
    {
        return Storage::url($this->cover);
    }

/*
    Serie
    └── Season
            └── Episode

    Ou seja:

    Episode
        ->belongsTo(Season::class)

    e

    Season
        ->belongsTo(Serie::class)

    Quando fazemos:

    $user->watchedEpisodes()

    o resultado é uma query em episodes.

    Mas a tabela episodes não possui series_id, ela possui apenas:

    episodes
    - id
    - season_id
    - number

    Então para descobrir se um episódio pertence à série atual ($this), precisamos passar pela temporada:

    ->whereHas('season', function ($query) {
        $query->where('series_id', $this->id);
    })

    Traduzindo para português:

    "Pegue os episódios assistidos por esse usuário cujo relacionamento season tenha series_id = id da série atual."

    Exemplo:

    Série 1
    Breaking Bad

    Tem:

    Season 1 (id=1)
    Season 2 (id=2)
    Episódios
    Episode 1 -> season_id=1
    Episode 2 -> season_id=1
    Episode 3 -> season_id=2

    Quando você faz:

    $user->watchedEpisodes()

    o Laravel está consultando a tabela episodes.

    Como episodes não tem series_id, você precisa dizer:

    ->whereHas('season')

    para o Laravel fazer algo equivalente a:

    SELECT *
    FROM episodes
    WHERE EXISTS (
        SELECT *
        FROM seasons
        WHERE seasons.id = episodes.season_id
        AND seasons.series_id = ?
    )
*/

    public function progressUser(User $user): float
    {
        $totalEpisodes = $this->episodes()->count();

        if ($totalEpisodes === 0) {
            return 0.0;
        }

        $watchedEpisodes = $user->episodes()
                            ->wherePivot('watched', true)
                            //isso é para ver o relacionamento entre Season e episodios, pq n tem id de serie em episodio. Entao carrega o relacionamento para pegar o id da serie em season e passar pra episodes.
                            ->whereHas('season', fn ($q) =>
                                $q->where('series_id', $this->id)
                            )
                            ->count();

        return round(
            ($watchedEpisodes / $totalEpisodes)* 100,2
        );
    }
}
