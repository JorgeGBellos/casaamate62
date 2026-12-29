<?php

namespace App\Support;

use App\Models\PageContent;
use Illuminate\Support\Facades\Storage;

class PageContentResolver
{
    /** @var array<string, PageContent|null> */
    protected static array $cache = [];

    public static function record(string $page): ?PageContent
    {
        if (! array_key_exists($page, static::$cache)) {
            static::$cache[$page] = PageContent::for($page);
        }

        return static::$cache[$page];
    }

    public static function clearCache(): void
    {
        static::$cache = [];
    }

    public static function text(string $page, string $key, ?string $fallbackKey = null, array $replace = []): string
    {
        $fallbackKey ??= "site.{$page}.{$key}";
        $fallback = __($fallbackKey, $replace);

        $locale = app()->getLocale();
        $value = data_get(static::record($page)?->data, "texts.{$locale}.{$key}");

        if (is_string($value) && trim($value) !== '') {
            if ($replace === []) {
                return Typographic::preventOrphans($value);
            }

            foreach ($replace as $search => $replacement) {
                $value = str_replace(':'.$search, (string) $replacement, $value);
            }

            return Typographic::preventOrphans($value);
        }

        return Typographic::preventOrphans($fallback);
    }

    public static function image(string $page, string $key, string $fallbackAsset): string
    {
        $path = data_get(static::record($page)?->data, "images.{$key}");

        if (is_string($path) && $path !== '') {
            $resolved = static::resolvePublicPath($path);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        return static::assetUrl($fallbackAsset);
    }

    /**
     * Prefer CMS video, then fallback video asset. Returns null when neither exists.
     */
    public static function video(string $page, string $key, ?string $fallbackAsset = null): ?string
    {
        $path = data_get(static::record($page)?->data, "videos.{$key}");

        if (is_string($path) && $path !== '') {
            $resolved = static::resolvePublicPath($path);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        if (! is_string($fallbackAsset) || $fallbackAsset === '') {
            return null;
        }

        if (file_exists(public_path($fallbackAsset))) {
            return static::assetUrl($fallbackAsset);
        }

        return null;
    }

    protected static function resolvePublicPath(string $path): ?string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if (file_exists(public_path($path))) {
            return static::assetUrl($path);
        }

        return null;
    }

    protected static function assetUrl(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $segments = preg_split('#[/\\\\]#', $path) ?: [];
        $encoded = collect($segments)
            ->filter(fn ($segment) => $segment !== '')
            ->map(fn (string $segment) => rawurlencode($segment))
            ->implode('/');

        return asset($encoded);
    }

    /**
     * @param  array<int, array<string, mixed>>  $fallback
     * @return array<int, array<string, mixed>>
     */
    public static function list(string $page, string $key, array $fallback): array
    {
        $normalize = function (array $items): array {
            return collect($items)
                ->map(function (array $item) {
                    if (isset($item['image']) && is_string($item['image']) && $item['image'] !== '') {
                        $item['image'] = static::resolveStoredImage($item['image'], $item['image']);
                    }

                    return $item;
                })
                ->values()
                ->all();
        };

        $items = data_get(static::record($page)?->data, "lists.{$key}");

        if (! is_array($items) || $items === []) {
            return $normalize($fallback);
        }

        $locale = app()->getLocale();

        $merged = collect($items)
            ->map(function (array $item, int $index) use ($fallback, $locale) {
                $base = $fallback[$index] ?? [];

                foreach ($item as $field => $value) {
                    if ($field === 'image') {
                        if (is_string($value) && $value !== '') {
                            $base['image'] = $value;
                        }

                        continue;
                    }

                    if (is_array($value)) {
                        $localized = $value[$locale] ?? null;
                        if (is_string($localized) && trim($localized) !== '') {
                            $base[$field] = Typographic::preventOrphans($localized);
                        }

                        continue;
                    }

                    if (is_string($value) && trim($value) !== '') {
                        $base[$field] = Typographic::preventOrphans($value);
                    } elseif (is_numeric($value)) {
                        $base[$field] = $value;
                    }
                }

                return $base;
            })
            ->values()
            ->all();

        return $normalize($merged);
    }

    protected static function resolveStoredImage(string $path, ?string $fallback = null): string
    {
        $resolved = static::resolvePublicPath($path);

        if ($resolved !== null) {
            return $resolved;
        }

        if ($fallback) {
            return static::assetUrl($fallback);
        }

        return static::assetUrl($path);
    }
}
