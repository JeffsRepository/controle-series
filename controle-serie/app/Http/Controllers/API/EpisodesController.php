<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EpisodeWatchedRequest;
use App\Http\Resources\EpisodeMarkWatched;
use App\Http\Resources\EpisodeResource;
use App\Models\Episode;
use App\Models\Serie;
use App\Service\EpisodeService;
use App\Service\UserService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class EpisodesController extends Controller
{
    public function __construct(
        private UserService $userService,
        private EpisodeService $episodeService
    ){
    }

    public function index(Serie $series)
    {
        $episodes = $this->episodeService->getEpisode($series);

        return EpisodeResource::collection($episodes);
    }

    public function watched(Episode $episode, EpisodeWatchedRequest $request)
    {
        $user = Auth::user();

        $this->userService->EpisodeAsWatched($episode, $user, $request->validated('watched')); //ok funcionando prftmnt
        $episodeWatchedThisUser = $this->episodeService->getEpisodeWatched($user);

        return EpisodeMarkWatched::collection($episodeWatchedThisUser);
    }
}
