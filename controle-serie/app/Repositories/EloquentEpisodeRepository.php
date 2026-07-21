<?php

namespace App\Repositories;

use App\Models\Episode;
use App\Models\Serie;
use App\Models\User;
use Illuminate\Support\Collection;
use Override;

class EloquentEpisodeRepository implements InterfaceEpisodeRepository
{
    #[Override]
    public function getEpisodesWithWatchedStatus(User $user): Collection
    {
        return Episode::query()
                    ->with(['season.series:id,nome'])
                    ->whereHas('users', function ($query) use ($user) {
                        $query->where('users.id', $user->id)
                              ->where('episode_user.watched', true);
                    })
                    ->get();
    }

    #[Override]
    public function getEpisodes(Serie $series): Collection
    {
        return $series->episodes()
            ->with('season')
            ->get();
    }
}