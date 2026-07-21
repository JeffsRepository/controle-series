<?php

namespace App\Repositories;

use App\Models\Episode;
use App\Models\User;

interface InterfaceUserRepository
{
    public function create(array $data): User;
    public function markEpisodeAsWatched(Episode $episodeId, User $user, bool $watched);
}