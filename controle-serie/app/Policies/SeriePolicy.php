<?php

namespace App\Policies;

use App\Models\Serie;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SeriePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    //Chama o metodo index
    public function viewAny(User $user)
    {
        //$usuario->podeFazer('buscar:series') ou o $usuario com o campo marcado com * pode fazer ('buscar:series') ? ai vai trazer o usuario comum ou o Adm.
        return $user->tokenCan('buscar:series') || $user->tokenCan('*');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Serie  $serie
     * @return \Illuminate\Auth\Access\Response|bool
     */
    //Preciso passar no parametro o model. QUEM vai fazer OQ com a SERIE em questão.
    public function view(User $user, Serie $serie)
    {
        return $user->tokenCan('show:serie') || $user->tokenCan('*');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->tokenCan('series:create') || $user->tokenCan('*');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Serie  $serie
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Serie $serie)
    {
        return $user->tokenCan('series:update') || $user->tokenCan('*');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Serie  $serie
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Serie $serie)
    {
        return $user->tokenCan('series:delete') || $user->tokenCan('*');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Serie  $serie
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Serie $serie)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Serie  $serie
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Serie $serie)
    {
        //
    }

    //Policies criadas a mão. Para usar tenho que usar o can('verTemporadas', 'series'); na rota
    public function verTemporadas(User $user, Serie $serie)
    {
        return $user->tokenCan('temporadas:serie') || $user->tokenCan('*');
    }

    public function verEpisodios(User $user, Serie $serie)
    {
        return $user->tokenCan('episodios:serie') || $user->tokenCan('*');
    }
}
