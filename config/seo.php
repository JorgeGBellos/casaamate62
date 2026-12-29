<?php

return [
    'site_name' => env('SEO_SITE_NAME', 'Casa Amate 62'),

    'title_separator' => ' — ',

    'default_og_image' => 'images/home.png',

    'twitter_handle' => '@casaamate62',

    'locale_default' => 'es_MX',

    'locales' => [
        'es' => 'es_MX',
        'en' => 'en_US',
    ],

    'theme_color' => '#002b6f',

    'organization' => [
        'type' => 'Hotel',
        'name' => 'Casa Amate 62',
        'legal_name' => 'Casa Amate 62',
        'url' => null, // falls back to config('app.url')
        'logo' => 'images/logo-azul.svg',
        'image' => 'images/home.png',
        'telephone' => '+52-999-649-1257',
        'email' => 'hola@casaamate62.com',
        'same_as' => [
            'https://www.instagram.com/casaamate62',
        ],
        'address' => [
            'street' => 'Calle 62 #42',
            'locality' => 'Mérida',
            'region' => 'Yucatán',
            'postal' => '97000',
            'country' => 'MX',
        ],
        'geo' => [
            'latitude' => 20.967370,
            'longitude' => -89.623703,
        ],
        'price_range' => '$$',
        'star_rating' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Per-route SEO defaults (titles/descriptions live in lang/{locale}/seo.php)
    |--------------------------------------------------------------------------
    */
    'pages' => [
        'home' => [
            'title_key' => 'seo.home.title',
            'description_key' => 'seo.home.description',
            'og_image' => 'images/home.png',
            'index' => true,
            'priority' => 1.0,
            'changefreq' => 'weekly',
        ],
        'nosotros' => [
            'title_key' => 'seo.nosotros.title',
            'description_key' => 'seo.nosotros.description',
            'og_image' => 'images/introduccion.png',
            'index' => true,
            'priority' => 0.8,
            'changefreq' => 'monthly',
        ],
        'habitaciones' => [
            'title_key' => 'seo.habitaciones.title',
            'description_key' => 'seo.habitaciones.description',
            'og_image' => 'images/bed.png',
            'index' => true,
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'daypass' => [
            'title_key' => 'seo.daypass.title',
            'description_key' => 'seo.daypass.description',
            'og_image' => 'images/column1.png',
            'index' => true,
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'experiencias' => [
            'title_key' => 'seo.experiencias.title',
            'description_key' => 'seo.experiencias.description',
            'og_image' => 'images/cursos.png',
            'index' => true,
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'eventos' => [
            'title_key' => 'seo.eventos.title',
            'description_key' => 'seo.eventos.description',
            'og_image' => 'images/eventos.png',
            'index' => true,
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'contacto' => [
            'title_key' => 'seo.contacto.title',
            'description_key' => 'seo.contacto.description',
            'og_image' => 'images/reserva.png',
            'index' => true,
            'priority' => 0.6,
            'changefreq' => 'yearly',
        ],
        'gracias' => [
            'title_key' => 'seo.gracias.title',
            'description_key' => 'seo.gracias.description',
            'index' => false,
        ],
    ],

    'sitemap_exclude' => [
        'locale.switch',
        'volunteer.store',
        'contact.store',
        'gracias',
    ],
];
