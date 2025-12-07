<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Contribution;
use App\Observers\ContributionObserver;
use App\Models\Evenement;
use App\Observers\EvenementObserver;
use App\Models\Annonce;
use App\Observers\AnnonceObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Contribution::observe(\App\Observers\ContributionObserver::class);
        \App\Models\Evenement::observe(\App\Observers\EvenementObserver::class);
        \App\Models\Annonce::observe(\App\Observers\AnnonceObserver::class);
    }
}
