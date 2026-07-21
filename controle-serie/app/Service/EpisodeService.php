<?php

namespace App\Service;

use App\Models\Serie;
use App\Models\User;
use App\Repositories\InterfaceEpisodeRepository;
use Illuminate\Support\Collection;

class EpisodeService
{
    public function __construct(private InterfaceEpisodeRepository $episodeRepository)
    {
    }

    public function getEpisodeWatched(User $user): Collection
    {
        return $this->episodeRepository->getEpisodesWithWatchedStatus($user);
    }

    public function getEpisode(Serie $serie): Collection
    {
        return $this->episodeRepository->getEpisodes($serie);
    }
}