<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserFavoriteSeriesResource extends JsonResource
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
            'series' => [
                'id' => $this->series->id,
                'name' => $this->series->nome,
                'created_at' => $this->series->created_at,
                'updated_at' => $this->series->updated_at,
                'cover' => $this->series->cover
            ],
        ];
    }
}
