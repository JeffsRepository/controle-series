<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ShowSeriesResource extends JsonResource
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
            'serie' => [
                'id' => $this->id,
                'name' => $this->nome,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
                'cover' => $this->cover,
                'cover_url' => $this->cover_url
            ],

            'seasons' => $this->seasons->map(function ($season){
                return [
                    'id' => $season->id,
                    'number' => $season->number,
                    'created_at' => $season->created_at,
                    'updated_at' => $season->updated_at,

                    'episodes' => $season->episodes->map(function($episode) {
                        return [
                            'id' => $episode->id,
                            'number' => $episode->number,
                            'watched' => $episode->watched
                        ];
                    })
                ];
            }),

            'favorite' => $this->favorites,
            'is_fovorite_user' => $this->is_favorite,
            'progress' => $this->progress,

            'comments' => [

               'number_of_comments' => $this->comments_count,
               'all_comments_this_series' => $this->reviews->map(function($review){
                    return [
                        'user' => $review->users->name ?? 'Usuario Anônimo',
                        'comments' => $review->comment
                    ];
               })
               
            ]

        ];
    }
}
