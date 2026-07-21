<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EpisodeResource extends JsonResource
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
            'episode' => [
                'id' => $this->id,
                'number' => $this->number,
                'watched' => $this->is_watched,

                'links' => [
                    [
                        'rel' => 'self',
                        'url' => "/api/series/{$this->season->series_id}/episodes"
                    ],

                    [
                        'rel' => 'seasons',
                        'url' => "/api/series/{$this->season->series_id}/seasons"
                    ],

                    [
                        'rel' => 'series',
                        'url' => "/api/series/{$this->season->series_id}"
                    ]
                ]
            ]
        ];
    }
}
