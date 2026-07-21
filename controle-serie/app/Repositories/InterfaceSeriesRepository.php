<?php

namespace App\Repositories;

use App\DTOs\SerieData;
use App\Models\Serie;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface InterfaceSeriesRepository
{
    public function add(SerieData $data): Serie;
    public function search(User $user, string $search): LengthAwarePaginator;
    public function getAllSeriesWithReviews(User $user): LengthAwarePaginator;
    public function showSerie(int $serie, User $user): Serie;
    public function getEpisodeWatchedIds(User $user): array;
    public function updateSerie(array $data, Serie $serie): Serie;
    public function destroySerie(int $serie): int;
}