<?php

namespace App\Repositories;

use App\Models\Serie;
use App\Models\User;
use Illuminate\Support\Collection;

interface InterfaceEpisodeRepository
{
    public function getEpisodesWithWatchedStatus(User $user): Collection;
    public function getEpisodes(Serie $series): Collection;
}