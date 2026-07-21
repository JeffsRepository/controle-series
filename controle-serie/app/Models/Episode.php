<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['number']; //remover watched pq esta na tabela pivot

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'episode_user', 'episodes_id', 'users_id')
        ->withPivot(['watched', 'progress']);
        //->withTimestamps();
    }


    //Acessor e Mutators: Isso faz com que possa manipular os dados de uma coluna da model.
    //protected function watched(): Attribute
    //{
    //    return new Attribute(
    //        get: fn ($watched) => (bool) $watched,
    //    );
    //}
    //Ou fazer o uso de $casts nas propriedades da classe se apenas quiser alterar o valor da coluna
}
