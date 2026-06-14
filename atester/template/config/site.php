<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DU SITE CLIENT
    | Modifiez uniquement ce fichier pour personnaliser le site.
    |--------------------------------------------------------------------------
    */

    'name'        => 'Artisan Pro',
    'tagline'     => 'Votre artisan de confiance depuis 2010',
    'description' => 'Expert en plomberie, électricité et rénovation en Île-de-France.',

    'logo'        => null, // Chemin relatif à /public ex: 'images/logo.png' — null = nom du site affiché

    'phone'       => '06 12 34 56 78',
    'email'       => 'contact@artisanpro.fr',
    'address'     => '12 rue des Lilas, 75001 Paris',
    'city'        => 'Paris',
    'zipcode'     => '75001',

    // Zone d'intervention affichée en page d'accueil
    'zone'        => 'Paris et Île-de-France',

    // Horaires d'ouverture
    'hours'       => 'Lun–Ven : 8h–18h · Sam : 9h–12h',

    /*
    |--------------------------------------------------------------------------
    | RÉSEAUX SOCIAUX — mettre null pour masquer l'icône
    |--------------------------------------------------------------------------
    */
    'socials' => [
        'facebook'  => 'https://facebook.com/artisanpro',
        'instagram' => 'https://instagram.com/artisanpro',
        'linkedin'  => null,
        'twitter'   => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | BOUTON WHATSAPP FLOTTANT
    |--------------------------------------------------------------------------
    */
    'whatsapp' => [
        'enabled' => true,
        'number'  => '33612345678', // Format international sans + ni 0
        'message' => 'Bonjour, je souhaite obtenir un devis.',
    ],

    /*
    |--------------------------------------------------------------------------
    | COULEURS (injectées dans le CSS via la variable CSS --bs-primary etc.)
    | Modifiez ici sans toucher au CSS.
    |--------------------------------------------------------------------------
    */
    'colors' => [
        'primary'   => '#e67e22', // Orange artisan
        'secondary' => '#2c3e50', // Bleu foncé
        'accent'    => '#27ae60', // Vert CTA
    ],

    /*
    |--------------------------------------------------------------------------
    | PAGE D'ACCUEIL — Hero
    |--------------------------------------------------------------------------
    */
    'hero' => [
        'title'    => 'Vos travaux entre de bonnes mains',
        'subtitle' => 'Devis gratuit sous 24h · Intervention rapide · Garantie décennale',
        'cta_text' => 'Demander un devis gratuit',
        'image'    => 'images/hero.jpg', // relatif à /public
    ],

    /*
    |--------------------------------------------------------------------------
    | SERVICES (page accueil + page services)
    |--------------------------------------------------------------------------
    */
    'services' => [
        [
            'icon'        => 'bi-droplet-fill',
            'title'       => 'Plomberie',
            'description' => 'Dépannage, installation sanitaire, chauffe-eau, fuite d\'eau.',
            'image'       => 'images/service-plomberie.jpg',
        ],
        [
            'icon'        => 'bi-lightning-charge-fill',
            'title'       => 'Électricité',
            'description' => 'Mise aux normes, tableau électrique, prises, éclairage.',
            'image'       => 'images/service-electricite.jpg',
        ],
        [
            'icon'        => 'bi-house-fill',
            'title'       => 'Rénovation',
            'description' => 'Carrelage, peinture, parquet, faux-plafond, isolation.',
            'image'       => 'images/service-renovation.jpg',
        ],
        [
            'icon'        => 'bi-tools',
            'title'       => 'Dépannage urgent',
            'description' => 'Intervention sous 2h pour les urgences du quotidien.',
            'image'       => 'images/service-urgence.jpg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | TÉMOIGNAGES
    |--------------------------------------------------------------------------
    */
    'testimonials' => [
        [
            'name'   => 'Marie D.',
            'city'   => 'Paris 15e',
            'text'   => 'Intervention rapide et soignée pour une fuite d\'eau. Tarif honnête, je recommande !',
            'rating' => 5,
        ],
        [
            'name'   => 'Jean-Paul M.',
            'city'   => 'Boulogne',
            'text'   => 'Rénovation complète de salle de bain. Excellent travail, délais respectés.',
            'rating' => 5,
        ],
        [
            'name'   => 'Sophie L.',
            'city'   => 'Versailles',
            'text'   => 'Très professionnel, ponctuel et propre. Je ferai de nouveau appel à ses services.',
            'rating' => 5,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | CHIFFRES CLÉS (bandeau stats)
    |--------------------------------------------------------------------------
    */
    'stats' => [
        ['value' => '15+',  'label' => 'Ans d\'expérience'],
        ['value' => '1 200', 'label' => 'Clients satisfaits'],
        ['value' => '48h',  'label' => 'Délai de réponse'],
        ['value' => '100%', 'label' => 'Garantie décennale'],
    ],

    /*
    |--------------------------------------------------------------------------
    | EMAIL DE RÉCEPTION DU FORMULAIRE DE CONTACT
    |--------------------------------------------------------------------------
    */
    'contact_email' => env('CONTACT_EMAIL', 'contact@artisanpro.fr'),

];
