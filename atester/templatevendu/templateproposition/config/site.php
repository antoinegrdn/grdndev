<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DU SITE CLIENT
    | Modifiez uniquement ce fichier pour personnaliser le site.
    |--------------------------------------------------------------------------
    */

    'name'        => 'Moreau Électricité',
    'tagline'     => 'Électricien certifié RGE depuis 2009',
    'description' => 'Électricien qualifié RGE pour particuliers et professionnels dans le Nord. Mise aux normes, tableau électrique, domotique et dépannage urgent.',

    'logo'        => null, // Chemin relatif à /public ex: 'images/logo.png' — null = nom du site affiché

    'phone'       => '06 23 45 67 89',
    'email'       => 'contact@moreau-electricite.fr',
    'address'     => '8 rue Léon Blum, 59000 Lille',
    'city'        => 'Lille',
    'zipcode'     => '59000',

    // Zone d'intervention affichée en page d'accueil
    'zone'        => 'Lille, Villeneuve-d\'Ascq, Roubaix, Tourcoing et agglomération',

    // Horaires d'ouverture
    'hours'       => 'Lun–Ven : 7h30–18h30 · Sam : 8h–12h · Urgences 24h/24',

    /*
    |--------------------------------------------------------------------------
    | RÉSEAUX SOCIAUX — mettre null pour masquer l'icône
    |--------------------------------------------------------------------------
    */
    'socials' => [
        'facebook'  => 'https://facebook.com/moreauelectricite',
        'instagram' => 'https://instagram.com/moreauelectricite',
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
        'number'  => '33623456789', // Format international sans + ni 0
        'message' => 'Bonjour, je souhaite obtenir un devis pour des travaux d\'électricité.',
    ],

    /*
    |--------------------------------------------------------------------------
    | COULEURS (injectées dans le CSS via la variable CSS --bs-primary etc.)
    | Modifiez ici sans toucher au CSS.
    |--------------------------------------------------------------------------
    */
    'colors' => [
        'primary'   => '#f39c12', // Jaune électricité
        'secondary' => '#1a2744', // Bleu marine profond
        'accent'    => '#27ae60', // Vert CTA
    ],

    /*
    |--------------------------------------------------------------------------
    | PAGE D'ACCUEIL — Hero
    |--------------------------------------------------------------------------
    */
    'hero' => [
        'title'    => 'Votre électricien de confiance dans le Nord',
        'subtitle' => 'Devis gratuit sous 24h · Certifié RGE · Urgences 24h/24 · Garantie décennale',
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
            'icon'        => 'bi-lightning-charge-fill',
            'title'       => 'Tableau électrique',
            'description' => 'Remplacement, mise aux normes NF C 15-100, ajout de disjoncteurs différentiels et protection contre les surtensions.',
            'image'       => null,
        ],
        [
            'icon'        => 'bi-plug-fill',
            'title'       => 'Installation électrique',
            'description' => 'Câblage neuf ou rénovation, pose de prises, interrupteurs, VMC, spots encastrés et luminaires.',
            'image'       => null,
        ],
        [
            'icon'        => 'bi-house-gear-fill',
            'title'       => 'Domotique & éclairage LED',
            'description' => 'Automatisation des volets, éclairage connecté, détecteurs de présence, économies d\'énergie certifiées RGE.',
            'image'       => null,
        ],
        [
            'icon'        => 'bi-exclamation-triangle-fill',
            'title'       => 'Dépannage urgent 24h/24',
            'description' => 'Panne générale, disjoncteur qui saute, court-circuit, absence de courant — intervention sous 1h sur Lille et agglomération.',
            'image'       => null,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | TÉMOIGNAGES
    |--------------------------------------------------------------------------
    */
    'testimonials' => [
        [
            'name'   => 'Christine B.',
            'city'   => 'Villeneuve-d\'Ascq',
            'text'   => 'Mise aux normes du tableau électrique réalisée en une journée. Travail impeccable, explication claire des travaux effectués. Je recommande vivement !',
            'rating' => 5,
        ],
        [
            'name'   => 'Frédéric L.',
            'city'   => 'Roubaix',
            'text'   => 'Dépannage en urgence un dimanche soir suite à une panne totale. Arrivée en 45 minutes, problème résolu en 1h. Tarif raisonnable malgré l\'urgence.',
            'rating' => 5,
        ],
        [
            'name'   => 'Nathalie et Marc V.',
            'city'   => 'Tourcoing',
            'text'   => 'Installation domotique complète dans notre maison neuve. Très compétent, ponctuel et propre. On a déjà fait appel à lui pour d\'autres travaux.',
            'rating' => 5,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | CHIFFRES CLÉS (bandeau stats)
    |--------------------------------------------------------------------------
    */
    'stats' => [
        ['value' => '15+',   'label' => 'Ans d\'expérience'],
        ['value' => '900+',  'label' => 'Chantiers réalisés'],
        ['value' => '1h',    'label' => 'Délai intervention urgence'],
        ['value' => 'RGE',   'label' => 'Certification Qualifelec'],
    ],

    /*
    |--------------------------------------------------------------------------
    | EMAIL DE RÉCEPTION DU FORMULAIRE DE CONTACT
    |--------------------------------------------------------------------------
    */
    'contact_email' => env('CONTACT_EMAIL', 'contact@moreau-electricite.fr'),

];
