<?php

namespace App\Http\Resources;

use App\Models\Serie;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

class FavoritesSeriesUserResource extends JsonResource
{
    private string $message;

    #[Override]
    public function __construct($resource, string $message = '')
    {
        parent::__construct($resource);
        $this->message = $message;
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        parent::toArray($request);

        return [
            'data' => [
                'message' => $this->message,

                'favorites' => [
                    'id' => $this->id,
                    'user_id' => $this->users_id,
                    'series_id' => $this->series_id,
                    'created_at' => $this->created_at,
                    'updated_at' => $this->updated_at
                ],

                'series' => [
                    'series_id' => $this->series->id,
                    'series_name' => $this->series->nome,
                    'series_cover' => $this->series->cover
                ],

                'user' => [
                    'user_id' => $this->users->id,
                    'user_name' => $this->users->name,
                    'user_email' => $this->users->email,
                    'user_admin' => $this->users->admin ? 'Sim' : 'Não'
                ]
            ]
        ];
    }
}
