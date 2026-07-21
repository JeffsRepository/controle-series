<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SeasonResource extends JsonResource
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
            'season' => [
                
                'id' => $this->id,
                'number' => $this->number,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,

                'links' => [
                    [
                        'rel' => 'self',
                        'url' => "/api/series/{$this->series_id}/seasons"
                    ],

                    [
                        'rel' => 'episodes',
                        'url' => "/api/series/{$this->series_id}/episodes"
                    ],

                    [
                        'rel' => 'series',
                        'url' => "/api/series/{$this->series_id}"
                    ]
                ]
            ]
        ];
    }
}
