<?php

if (!function_exists('formatDateFr')) {
    /**
     * Formate une date en français
     */
    function formatDateFr($date) {
        if (!$date) return '';
        
        $carbon = \Carbon\Carbon::parse($date);
        
        $diff = $carbon->diffForHumans();
        
        // Traductions françaises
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
    }
} 