<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Configuration de Carbon pour le français
        Carbon::setLocale('fr');
        
        // Définir les traductions françaises pour Carbon
        Carbon::macro('diffForHumansFr', function () {
            $diff = $this->diffForHumans();
            
            // Traductions personnalisées
            $translations = [
                'ago' => 'il y a',
                'from now' => 'dans',
                'seconds' => 'secondes',
                'second' => 'seconde',
                'minutes' => 'minutes',
                'minute' => 'minute',
                'hours' => 'heures',
                'hour' => 'heure',
                'days' => 'jours',
                'day' => 'jour',
                'weeks' => 'semaines',
                'week' => 'semaine',
                'months' => 'mois',
                'month' => 'mois',
                'years' => 'années',
                'year' => 'année',
                'yesterday' => 'hier',
                'tomorrow' => 'demain',
                'just now' => 'à l\'instant'
            ];
            
            foreach ($translations as $en => $fr) {
                $diff = str_replace($en, $fr, $diff);
            }
            
            return $diff;
        });
    }
}
