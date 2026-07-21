<?php

namespace App\Observers;

use App\Models\Serie;
use Illuminate\Support\Facades\Storage;

class SeriesDeleteObserver
{
    /**
     * Handle the Serie "created" event.
     *
     * @param  \App\Models\Serie  $serie
     * @return void
     */
    public function created(Serie $serie)
    {
        //
    }

    /**
     * Handle the Serie "updated" event.
     *
     * @param  \App\Models\Serie  $serie
     * @return void
     */
    public function updated(Serie $serie)
    {
        //
    }

    /**
     * Handle the Serie "deleted" event.
     *
     * @param  \App\Models\Serie  $serie
     * @return void
     */

    //registrei em AppServiceProvider em boot()
    public function deleted(Serie $serie)
    {      
        //Apaga a serie se estiver com capa ou se n tiver capa
        Storage::disk('public')->delete($serie->cover ?? '');
    }

    /**
     * Handle the Serie "restored" event.
     *
     * @param  \App\Models\Serie  $serie
     * @return void
     */
    public function restored(Serie $serie)
    {
        //
    }

    /**
     * Handle the Serie "force deleted" event.
     *
     * @param  \App\Models\Serie  $serie
     * @return void
     */
    public function forceDeleted(Serie $serie)
    {
        //
    }
}
