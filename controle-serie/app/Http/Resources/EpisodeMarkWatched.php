<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EpisodeMarkWatched extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'message' => 'episódio marcado como assitido',
            'episodes_mark_watched_this_user' => [
                'episode_id' => $this->id,
                'season_id' => $this->season->id,
                'season_number' => $this->season->number,
                'series_id' => $this->season->series->id,
                'series_name' => $this->season->series->nome,
            ]
        ];
    }
}
