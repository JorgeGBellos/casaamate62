<?php

namespace App\Models;

use App\Support\PageContentDefaults;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    public const PAGES = [
        'home',
        'nosotros',
        'habitaciones',
        'daypass',
        'experiencias',
        'eventos',
        'contacto',
        'chrome',
        'seo',
    ];

    protected $fillable = [
        'page',
        'is_active',
        'data',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'data' => 'array',
        ];
    }

    public static function for(string $page): self
    {
        $record = static::query()->firstOrCreate(
            ['page' => $page],
            [
                'is_active' => true,
                'data' => PageContentDefaults::for($page),
            ],
        );

        $defaults = PageContentDefaults::for($page);
        $stored = $record->data ?? [];

        if ($page === 'chrome' && isset($stored['texts']) && is_array($stored['texts'])) {
            $stored['texts'] = PageContentDefaults::normalizeChromeTexts($stored['texts']);
        }

        $merged = PageContentDefaults::merge($defaults, $stored);

        if (! $record->is_active || $merged !== ($record->data ?? [])) {
            $record->is_active = true;
            $record->data = $merged;
            $record->save();
        }

        return $record;
    }
}
