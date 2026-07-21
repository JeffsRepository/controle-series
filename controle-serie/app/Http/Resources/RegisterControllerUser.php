<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegisterControllerUser extends JsonResource
{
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
                'message' => 'Usuario criado com sucesso',
                'user_id' => $this->id,
                'user_name' => $this->name,
                'user_email' => $this->email
            ]
        ];
    }
}
