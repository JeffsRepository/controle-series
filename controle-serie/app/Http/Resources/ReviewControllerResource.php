<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewControllerResource extends JsonResource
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
            'data' => [
                'message' => 'review salva com sucesso',
                'rating' => $this->rating,
                'comment' => $this->comment,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,

                'user' => [
                    'id' => $this->users->id,
                    'name' => $this->users->name,
                ],

                'series' => [
                    'id' => $this->series->id,
                    'nome' => $this->series->nome
                ]
            ]
        ];
    }
}
