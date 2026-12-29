<?php

namespace App\Support;

class PageContentDefaults
{
    /**
     * @return array{texts: array<string, array<string, string>>, images: array<string, string>, videos: array<string, string>, lists: array<string, mixed>, flags?: array<string, mixed>}
     */
    public static function for(string $page): array
    {
        return match ($page) {
            'seo' => static::seo(),
            'chrome' => static::chrome(),
            default => static::page($page),
        };
    }

    /**
     * Convert dotted chrome keys (nav.nosotros) into nested arrays Filament can fill.
     *
     * @param  array<string, mixed>  $texts
     * @return array<string, mixed>
     */
    public static function normalizeChromeTexts(array $texts): array
    {
        $normalized = [];

        foreach ($texts as $locale => $fields) {
            if (! is_array($fields)) {
                continue;
            }

            $nested = [];

            foreach ($fields as $key => $value) {
                if (is_array($value)) {
                    $nested[$key] = array_replace_recursive($nested[$key] ?? [], $value);

                    continue;
                }

                if (is_string($key) && str_contains($key, '.')) {
                    data_set($nested, $key, $value);

                    continue;
                }

                $nested[$key] = $value;
            }

            $normalized[$locale] = $nested;
        }

        return $normalized;
    }

    /**
     * Fill empty stored values with defaults without overwriting edited content.
     *
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $stored
     * @return array<string, mixed>
     */
    public static function merge(array $defaults, array $stored): array
    {
        foreach ($defaults as $key => $value) {
            if (! array_key_exists($key, $stored)) {
                $stored[$key] = $value;

                continue;
            }

            if (is_array($value) && is_array($stored[$key])) {
                if (array_is_list($value)) {
                    if ($stored[$key] === []) {
                        $stored[$key] = $value;
                    }
                } else {
                    $stored[$key] = static::merge($value, $stored[$key]);
                }

                continue;
            }

            if (! filled($stored[$key]) && filled($value)) {
                $stored[$key] = $value;
            }
        }

        return $stored;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function page(string $page): array
    {
        return [
            'texts' => [
                'es' => static::pageTexts($page, 'es'),
                'en' => static::pageTexts($page, 'en'),
            ],
            'images' => static::images($page),
            'videos' => static::videos($page),
            'lists' => static::lists($page),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function pageTexts(string $page, string $locale): array
    {
        $lines = trans('site.'.$page, [], $locale);

        if (! is_array($lines)) {
            $lines = [];
        }

        return collect($lines)
            ->filter(fn ($value) => is_string($value))
            ->all();
    }

    /**
     * @return array<string, string>
     */
    protected static function images(string $page): array
    {
        return match ($page) {
            'home' => [
                'hero' => 'images/home.png',
                'intro' => 'images/home2.png',
                'rooms' => 'images/bed.png',
                'daypass' => 'images/column1.png',
                'cowork' => 'images/column2.png',
                'workshops' => 'images/cursos.png',
                'events' => 'images/habitaciones.png',
            ],
            'nosotros' => [
                'hero' => 'images/introduccion.png',
                'volunteer' => 'images/nosotros/experiencias.png',
            ],
            'daypass' => [
                'info' => 'images/home2.png',
                'cowork' => 'images/column2.png',
            ],
            'experiencias' => [
                'cinema' => 'images/cine.png',
            ],
            'eventos' => [
                'main' => 'images/eventos.png',
            ],
            'contacto' => [
                'hero' => 'images/reserva.png',
            ],
            default => [],
        };
    }

    /**
     * @return array<string, string>
     */
    protected static function videos(string $page): array
    {
        return match ($page) {
            'home' => [
                'hero' => 'videos/hero-ubicacion.mp4',
                'daypass' => 'videos/daypass.mp4',
                'cowork' => 'videos/cowork.mp4',
            ],
            'nosotros' => [
                'hero' => 'videos/nosotros-general.mp4',
            ],
            'daypass' => [
                'cowork' => 'videos/cowork.mp4',
            ],
            default => [],
        };
    }

    /**
     * @return array<string, mixed>
     */
    protected static function lists(string $page): array
    {
        $gallery = collect(range(1, 6))->map(fn (int $n) => [
            'image' => 'images/nosotros/gallery-'.$n.'.png',
        ])->all();

        return match ($page) {
            'home', 'nosotros', 'daypass', 'eventos' => [
                'gallery' => $gallery,
                ...($page === 'daypass' ? ['access' => static::daypassAccess()] : []),
            ],
            'habitaciones' => [
                'rooms' => static::rooms(),
            ],
            'experiencias' => [
                'experiences' => static::experiences(),
                'cinema' => [],
            ],
            default => [],
        };
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function rooms(): array
    {
        $defs = [
            ['key' => 'shared', 'image' => 'images/bed.png', 'capacity' => 4],
            ['key' => 'classic', 'image' => 'images/habitaciones.png', 'capacity' => 2],
            ['key' => 'master', 'image' => 'images/home2.png', 'capacity' => 2],
            ['key' => 'balcony', 'image' => 'images/daypass/1.png', 'capacity' => 2],
            ['key' => 'deluxe', 'image' => 'images/daypass/2.png', 'capacity' => 2],
            ['key' => 'premium', 'image' => 'images/daypass/3.png', 'capacity' => 2],
        ];

        return collect($defs)->map(fn (array $room) => [
            'title' => [
                'es' => (string) trans('site.habitaciones.'.$room['key'], [], 'es'),
                'en' => (string) trans('site.habitaciones.'.$room['key'], [], 'en'),
            ],
            'tagline' => [
                'es' => (string) trans('site.habitaciones.'.$room['key'].'_tag', [], 'es'),
                'en' => (string) trans('site.habitaciones.'.$room['key'].'_tag', [], 'en'),
            ],
            'image' => $room['image'],
            'capacity' => $room['capacity'],
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function daypassAccess(): array
    {
        return [
            [
                'title' => [
                    'es' => (string) trans('site.daypass.pool', [], 'es'),
                    'en' => (string) trans('site.daypass.pool', [], 'en'),
                ],
                'image' => 'images/daypass/1.png',
            ],
            [
                'title' => [
                    'es' => (string) trans('site.daypass.common', [], 'es'),
                    'en' => (string) trans('site.daypass.common', [], 'en'),
                ],
                'image' => 'images/daypass/2.png',
            ],
            [
                'title' => [
                    'es' => (string) trans('site.daypass.restaurant', [], 'es'),
                    'en' => (string) trans('site.daypass.restaurant', [], 'en'),
                ],
                'image' => 'images/daypass/3.png',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function experiences(): array
    {
        return [
            [
                'title' => [
                    'es' => (string) trans('site.experiencias.cultural_title', [], 'es'),
                    'en' => (string) trans('site.experiencias.cultural_title', [], 'en'),
                ],
                'title_html' => [
                    'es' => (string) trans('site.experiencias.cultural_html', [], 'es'),
                    'en' => (string) trans('site.experiencias.cultural_html', [], 'en'),
                ],
                'description' => [
                    'es' => (string) trans('site.experiencias.cultural_body', [], 'es'),
                    'en' => (string) trans('site.experiencias.cultural_body', [], 'en'),
                ],
                'alt' => [
                    'es' => (string) trans('site.experiencias.alt_cultural', [], 'es'),
                    'en' => (string) trans('site.experiencias.alt_cultural', [], 'en'),
                ],
                'image' => 'images/nosotros/experiencias.png',
            ],
            [
                'title' => [
                    'es' => (string) trans('site.experiencias.workshops_title', [], 'es'),
                    'en' => (string) trans('site.experiencias.workshops_title', [], 'en'),
                ],
                'title_html' => [
                    'es' => (string) trans('site.experiencias.workshops_title', [], 'es'),
                    'en' => (string) trans('site.experiencias.workshops_title', [], 'en'),
                ],
                'description' => [
                    'es' => (string) trans('site.experiencias.workshops_body', [], 'es'),
                    'en' => (string) trans('site.experiencias.workshops_body', [], 'en'),
                ],
                'alt' => [
                    'es' => (string) trans('site.experiencias.alt_workshops', [], 'es'),
                    'en' => (string) trans('site.experiencias.alt_workshops', [], 'en'),
                ],
                'image' => 'images/cursos.png',
            ],
            [
                'title' => ['es' => 'Daypass', 'en' => 'Daypass'],
                'title_html' => ['es' => '<span class="italic">Daypass</span>', 'en' => '<span class="italic">Daypass</span>'],
                'description' => [
                    'es' => (string) trans('site.experiencias.daypass_body', [], 'es'),
                    'en' => (string) trans('site.experiencias.daypass_body', [], 'en'),
                ],
                'alt' => [
                    'es' => (string) trans('site.experiencias.alt_daypass', [], 'es'),
                    'en' => (string) trans('site.experiencias.alt_daypass', [], 'en'),
                ],
                'image' => 'images/column1.png',
            ],
            [
                'title' => ['es' => 'Co-work', 'en' => 'Co-work'],
                'title_html' => ['es' => '<span class="italic">Co-work</span>', 'en' => '<span class="italic">Co-work</span>'],
                'description' => [
                    'es' => (string) trans('site.experiencias.cowork_body', [], 'es'),
                    'en' => (string) trans('site.experiencias.cowork_body', [], 'en'),
                ],
                'alt' => [
                    'es' => (string) trans('site.experiencias.alt_cowork', [], 'es'),
                    'en' => (string) trans('site.experiencias.alt_cowork', [], 'en'),
                ],
                'image' => 'images/column2.png',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected static function seo(): array
    {
        $pages = ['home', 'nosotros', 'habitaciones', 'daypass', 'experiencias', 'eventos', 'contacto', 'gracias'];
        $texts = ['es' => [], 'en' => []];

        foreach (['es', 'en'] as $locale) {
            $texts[$locale]['site_name'] = (string) config('seo.site_name', 'Casa Amate 62');
            $texts[$locale]['default_title'] = (string) trans('seo.home.title', [], $locale);
            $texts[$locale]['default_description'] = (string) trans('seo.home.description', [], $locale);
            $texts[$locale]['keywords'] = (string) trans('seo.keywords', [], $locale);
            $texts[$locale]['twitter_handle'] = (string) config('seo.twitter_handle', '@casaamate62');
            $texts[$locale]['google_site_verification'] = '';

            foreach ($pages as $page) {
                $texts[$locale]["{$page}_title"] = (string) trans("seo.{$page}.title", [], $locale);
                $texts[$locale]["{$page}_description"] = (string) trans("seo.{$page}.description", [], $locale);
            }
        }

        return [
            'texts' => $texts,
            'images' => [
                'og_image' => (string) config('seo.default_og_image', 'images/home.png'),
            ],
            'videos' => [],
            'lists' => [],
            'flags' => [
                'robots_index' => true,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected static function chrome(): array
    {
        $groups = ['common', 'nav', 'booking', 'contact', 'social', 'gracias', 'errors'];
        $texts = ['es' => [], 'en' => []];

        foreach (['es', 'en'] as $locale) {
            foreach ($groups as $group) {
                $lines = trans('site.'.$group, [], $locale);
                if (! is_array($lines)) {
                    continue;
                }
                foreach ($lines as $key => $value) {
                    if (is_string($value)) {
                        $texts[$locale][$group][$key] = $value;
                    }
                }
            }

            $texts[$locale]['daypass']['prev'] = (string) trans('site.daypass.prev', [], $locale);
            $texts[$locale]['daypass']['next'] = (string) trans('site.daypass.next', [], $locale);
        }

        return [
            'texts' => $texts,
            'images' => [],
            'videos' => [],
            'lists' => [],
        ];
    }
}
