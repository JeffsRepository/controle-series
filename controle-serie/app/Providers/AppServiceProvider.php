<?php

namespace App\Providers;

use App\Models\Serie;
use App\Observers\SeriesDeleteObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    
    //Quando uma série for excluida ela será automaticamente excluida
    public function boot()
    {
        Serie::observe(SeriesDeleteObserver::class);
    }
}
