<?php

namespace App\Service;

use App\Models\Episode;
use App\Models\User;
use App\Repositories\InterfaceUserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(private InterfaceUserRepository $userRepository)
    {
    }

    public function createAdmin(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['admin'] = true;

        return $this->userRepository->create($data);
    }

    public function EpisodeAsWatched(Episode $episode, User $user, bool $watched): void
    {
        $this->userRepository->markEpisodeAsWatched($episode, $user, $watched);
    }
}