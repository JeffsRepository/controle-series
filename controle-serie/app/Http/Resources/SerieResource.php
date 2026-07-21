<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SerieResource extends JsonResource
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

            'id' => $this->id,
            'nome' => $this->nome,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'cover' => $this->cover,
            'cover_url' => $this->getCoverUrlAttribute(),

            'progress' => $this->progress,

            'favorites' => $this->favorites_count,
            'is_favorite' => $this->is_favorite,
            
            'reviews' => [
                'rating' => round($this->reviews_avg_rating ?? 0, 1),
                'comments' => $this->comments_count ?? 0,
                'link_more_reviews' => "/api/series/{$this->id}/all-reviews-series",
            ],

            'links' => [
                [
                    'rel' => 'self',
                    'url' => "/api/series/{$this->id}"
                ],

                [
                    'rel' => 'seasons',
                    'url' => "/api/series/{$this->id}/seasons"
                ],

                [
                    'rel' => 'episodes',
                    'url' => "/api/series/{$this->id}/episodes"
                ]
            ]
        ];
    }
}
