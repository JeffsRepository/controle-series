<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reviews extends Model
{
    use HasFactory;

    //Mass Assingment: O que é filtravel aposd validado:
    protected $fillable = [
        'users_id',
        'series_id',
        'rating',
        'comment'
    ];

    //Tabela Reviews pertence a tabela Users
    public function users()
    {
        return $this->belongsTo(User::class);
    }

    //Tabela Reviews pertence a tabela Serie
    public function series()
    {
        return $this->belongsTo(Serie::class, 'series_id');
    }
}
