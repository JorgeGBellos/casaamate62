<?php

namespace App\Support;

use App\Models\PageContent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class Seo
{
    /**
     * @return array<string, mixed>
     */
    public static function forCurrentRoute(?string $routeName = null): array
    {
        $routeName = $routeName ?? Route::currentRouteName();
        $pageKey = static::pageKeyFromRoute($routeName);
        $config = $pageKey ? config("seo.pages.{$pageKey}", []) : [];
        $locale = app()->getLocale();
        $overrides = static::cmsOverrides();

        $title = static::stringOrNull(data_get($overrides, "texts.{$locale}.{$pageKey}_title"))
            ?? static::translated(data_get($config, 'title_key'))
            ?? static::stringOrNull(data_get($overrides, "texts.{$locale}.default_title"))
            ?? config('seo.site_name', config('app.name'));

        $description = static::stringOrNull(data_get($overrides, "texts.{$locale}.{$pageKey}_description"))
            ?? static::translated(data_get($config, 'description_key'))
            ?? static::stringOrNull(data_get($overrides, "texts.{$locale}.default_description"))
            ?? (string) __('site.meta.description');

        $keywords = static::stringOrNull(data_get($overrides, "texts.{$locale}.keywords"))
            ?? static::translated('seo.keywords')
            ?? '';

        $ogImage = static::resolveImage(
            data_get($overrides, 'images.og_image'),
            data_get($config, 'og_image', config('seo.default_og_image')),
        );

        $index = $pageKey
            ? (bool) data_get($config, 'index', true)
            : false;
        if (array_key_exists('robots_index', $overrides['flags'] ?? [])) {
            $index = $index && (bool) $overrides['flags']['robots_index'];
        }

        $canonical = url()->current();
        $siteName = static::stringOrNull(data_get($overrides, "texts.{$locale}.site_name"))
            ?? config('seo.site_name', config('app.name'));

        $twitter = static::stringOrNull(data_get($overrides, "texts.{$locale}.twitter_handle"))
            ?? config('seo.twitter_handle');

        $verification = static::stringOrNull(data_get($overrides, "texts.{$locale}.google_site_verification"));

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'robots' => $index ? 'index, follow, max-image-preview:large' : 'noindex, nofollow',
            'og_type' => 'website',
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_url' => $canonical,
            'og_site_name' => $siteName,
            'og_locale' => config("seo.locales.{$locale}", config('seo.locale_default')),
            'og_locale_alternate' => collect(config('seo.locales', []))
                ->except($locale)
                ->values()
                ->all(),
            'twitter_card' => 'summary_large_image',
            'twitter_site' => $twitter,
            'twitter_title' => $title,
            'twitter_description' => $description,
            'twitter_image' => $ogImage,
            'theme_color' => config('seo.theme_color', '#002b6f'),
            'google_site_verification' => $verification,
            'site_name' => $siteName,
            'page_key' => $pageKey,
            'index' => $index,
            'json_ld' => static::jsonLd($siteName, $ogImage, $description),
        ];
    }

    protected static function pageKeyFromRoute(?string $routeName): ?string
    {
        if (! $routeName) {
            return null;
        }

        return array_key_exists($routeName, config('seo.pages', [])) ? $routeName : null;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function cmsOverrides(): array
    {
        $record = PageContent::for('seo');

        return [
            'texts' => $record->data['texts'] ?? [],
            'images' => $record->data['images'] ?? [],
            'flags' => [
                'robots_index' => (bool) data_get($record->data, 'flags.robots_index', true),
            ],
        ];
    }

    protected static function stringOrNull(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value !== '' ? $value : null;
    }

    protected static function translated(?string $key): ?string
    {
        if (! $key) {
            return null;
        }

        $translated = __($key);

        if (! is_string($translated) || $translated === $key) {
            return null;
        }

        return $translated;
    }

    protected static function resolveImage(?string $cmsPath, ?string $fallbackAsset): string
    {
        if (is_string($cmsPath) && $cmsPath !== '') {
            if (str_starts_with($cmsPath, 'http://') || str_starts_with($cmsPath, 'https://')) {
                return $cmsPath;
            }

            if (Storage::disk('public')->exists($cmsPath)) {
                return url(Storage::disk('public')->url($cmsPath));
            }

            if (file_exists(public_path($cmsPath))) {
                return asset($cmsPath);
            }
        }

        return asset($fallbackAsset ?: config('seo.default_og_image'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function jsonLd(string $siteName, string $image, string $description): array
    {
        $org = array_replace_recursive(
            config('seo.organization', []),
            SiteSettings::organizationOverrides(),
        );
        $url = rtrim((string) ($org['url'] ?? config('app.url')), '/');

        $telephone = $org['telephone'] ?? null;
        if (is_string($telephone) && str_starts_with($telephone, '+')) {
            // keep E.164-ish
        } elseif (is_string($telephone)) {
            $telephone = preg_replace('/^tel:/', '', $telephone);
        }

        $hotel = array_filter([
            '@context' => 'https://schema.org',
            '@type' => $org['type'] ?? 'Hotel',
            'name' => $siteName,
            'legalName' => $org['legal_name'] ?? $siteName,
            'description' => $description,
            'url' => $url,
            'image' => array_values(array_unique([$image, asset($org['image'] ?? 'images/home.png')])),
            'logo' => asset($org['logo'] ?? 'images/logo-azul.svg'),
            'telephone' => $telephone,
            'email' => $org['email'] ?? null,
            'priceRange' => $org['price_range'] ?? null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => data_get($org, 'address.street'),
                'addressLocality' => data_get($org, 'address.locality'),
                'addressRegion' => data_get($org, 'address.region'),
                'postalCode' => data_get($org, 'address.postal'),
                'addressCountry' => data_get($org, 'address.country'),
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => data_get($org, 'geo.latitude'),
                'longitude' => data_get($org, 'geo.longitude'),
            ],
            'sameAs' => array_values(array_filter($org['same_as'] ?? [])),
        ]);

        $website = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => $url,
            'inLanguage' => [app()->getLocale() === 'en' ? 'en-US' : 'es-MX'],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset($org['logo'] ?? 'images/logo-azul.svg'),
                ],
            ],
        ];

        return [$hotel, $website];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function sitemapEntries(): array
    {
        $entries = [];

        foreach (config('seo.pages', []) as $route => $page) {
            if (! ($page['index'] ?? true) || ! Route::has($route)) {
                continue;
            }

            $entries[] = [
                'loc' => route($route),
                'changefreq' => $page['changefreq'] ?? 'monthly',
                'priority' => $page['priority'] ?? 0.5,
                'lastmod' => now()->toAtomString(),
            ];
        }

        return $entries;
    }
}
