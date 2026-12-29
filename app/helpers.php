<?php

use App\Support\PageContentResolver;
use App\Support\SiteCopy;
use App\Support\SiteSettings;

if (! function_exists('page_text')) {
    function page_text(string $page, string $key, ?string $fallbackKey = null, array $replace = []): string
    {
        return PageContentResolver::text($page, $key, $fallbackKey, $replace);
    }
}

if (! function_exists('site_copy')) {
    function site_copy(string $key, array $replace = []): string
    {
        return SiteCopy::get($key, $replace);
    }
}

if (! function_exists('page_image')) {
    function page_image(string $page, string $key, string $fallbackAsset): string
    {
        return PageContentResolver::image($page, $key, $fallbackAsset);
    }
}

if (! function_exists('page_video')) {
    function page_video(string $page, string $key, ?string $fallbackAsset = null): ?string
    {
        return PageContentResolver::video($page, $key, $fallbackAsset);
    }
}

if (! function_exists('page_list')) {
    /**
     * @param  array<int, array<string, mixed>>  $fallback
     * @return array<int, array<string, mixed>>
     */
    function page_list(string $page, string $key, array $fallback): array
    {
        return PageContentResolver::list($page, $key, $fallback);
    }
}

if (! function_exists('site_phone')) {
    function site_phone(): string
    {
        return SiteSettings::phone();
    }
}

if (! function_exists('site_phone_href')) {
    function site_phone_href(): string
    {
        return SiteSettings::phoneHref();
    }
}

if (! function_exists('site_whatsapp_url')) {
    function site_whatsapp_url(?string $message = null): string
    {
        return SiteSettings::whatsappUrl($message);
    }
}

if (! function_exists('site_email')) {
    function site_email(): string
    {
        return SiteSettings::email();
    }
}

if (! function_exists('site_address')) {
    function site_address(): string
    {
        return SiteSettings::address();
    }
}

if (! function_exists('site_hours')) {
    function site_hours(?string $locale = null): string
    {
        return SiteSettings::hours($locale);
    }
}

if (! function_exists('site_instagram')) {
    function site_instagram(): string
    {
        return SiteSettings::instagram();
    }
}

if (! function_exists('site_maps_url')) {
    function site_maps_url(): string
    {
        return SiteSettings::mapsUrl();
    }
}

if (! function_exists('site_social_links')) {
    /**
     * @return array<int, array{label?: string, label_key?: string, href: string}>
     */
    function site_social_links(): array
    {
        return SiteSettings::socialLinks();
    }
}

if (! function_exists('cloudbeds_url')) {
    /**
     * @param  array{checkin?: string|null, checkout?: string|null, adults?: int|null, promo?: string|null}  $params
     */
    function cloudbeds_url(array $params = []): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $host = rtrim((string) config('site.cloudbeds.host', 'https://hotels.cloudbeds.com'), '/');
        $property = (string) config('site.cloudbeds.property', 'WyN1d8');
        $currency = (string) config('site.cloudbeds.currency', 'mxn');

        $query = array_filter([
            'currency' => $currency,
            'checkin' => $params['checkin'] ?? null,
            'checkout' => $params['checkout'] ?? null,
            'adults' => $params['adults'] ?? null,
            'promo' => filled($params['promo'] ?? null) ? $params['promo'] : null,
        ], fn ($value) => $value !== null && $value !== '');

        $url = "{$host}/{$locale}/reservation/{$property}";

        return $query === [] ? $url : $url.'?'.http_build_query($query);
    }
}
