<?php

namespace App\Repositories;

use App\Models\Episode;
use App\Models\User;
use Override;

class EloquentUserRepository implements InterfaceUserRepository
{
    #[Override]
    public function create(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'admin' => $data['admin']
        ]);
    }

    #[Override]
    public function markEpisodeAsWatched(Episode $episode, User $user, bool $watched): void
    {        
        //se o vinculo existir cria uma linha na TBL pivot
        $user->episodes()->syncWithoutDetaching([
            $episode->id
        ]);

        $user->episodes()->updateExistingPivot($episode->id, ['watched' => $watched]);
    }
}