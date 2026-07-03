<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ad slots
    |--------------------------------------------------------------------------
    |
    | Each slot can hold arbitrary ad network HTML/JS (Google AdSense, etc.),
    | configurable from the admin settings page. The "size" is only used to
    | reserve a sensible placeholder height when a slot is empty.
    |
    */

    'slots' => [
        'header' => ['label' => 'Bandeau sous le menu', 'size' => 'h-24'],
        'home_middle' => ['label' => 'Accueil - entre les sections', 'size' => 'h-32'],
        'search_sidebar' => ['label' => 'Recherche - bas de la barre latérale', 'size' => 'h-64'],
        'property_sidebar' => ['label' => 'Fiche annonce - barre latérale', 'size' => 'h-64'],
        'footer_top' => ['label' => "Au-dessus du pied de page", 'size' => 'h-32'],
    ],

];
