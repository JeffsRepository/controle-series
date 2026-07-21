<?php

namespace App\Service;

use App\DTOs\SerieData;
use App\Events\SeriesCreatedEvent;
use App\Models\Serie;
use App\Models\User;
use App\Repositories\InterfaceSeriesRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class SeriesService
{
    public function __construct(private InterfaceSeriesRepository $repository)
    {
    }

    //REVISAR CODIGO: REPOSITORY TEM REGRA DE NGC
    public function seriesIndex(User $user, ?string $search): LengthAwarePaginator
    {
        if (!$search || $search === null) {
            return $this->repository->getAllSeriesWithReviews($user);
        }

        $series = $this->repository->search(
            user: $user,
            search: $search
        );

        return $series;

    }

    public function seriesStore(array $data, ?UploadedFile $cover): Serie
    {
        $coverPath = $cover
        ? $cover->store('series_cover', 'public')
        : 'series_cover/default.png';

        $data['cover'] = $coverPath;

        $seriesDataDto = SerieData::fromArray($data);

        $series = $this->repository->add($seriesDataDto);

        SeriesCreatedEvent::dispatch(
            $series->nome,
            $data['seasonsQty'],
            $data['episodesPerSeason'],
            $series->id
        );

        return $series;
    }

    public function seriesShow(int $serie, User $user): Serie
    {
        //REGRA DE NEGÓCIO:
        $serie = $this->repository->showSerie($serie, $user);
        $watchedEpisodesIds = $this->repository->getEpisodeWatchedIds($user);

        $serie->seasons->each(function ($season) use ($watchedEpisodesIds) {
            $season->episodes->each(function ($episode) use ($watchedEpisodesIds) {
                $episode->watched = in_array($episode->id, $watchedEpisodesIds);
            });
        });

        $serie->progress = $serie->progressUser($user);

        return $serie;
    }

    public function seriesUpdate(array $data, Serie $serie): Serie
    {
        return $this->repository->updateSerie($data, $serie);
    }

    public function seriesDestroy(int $serie): int
    {
       return $this->repository->destroySerie($serie);
    }
}