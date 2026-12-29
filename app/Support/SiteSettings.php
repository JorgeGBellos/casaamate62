<?php

namespace App\Support;

use App\Models\SiteSetting;

class SiteSettings
{
    protected static ?array $cache = null;

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $defaults = SiteSetting::defaults();
        $stored = SiteSetting::query()->first()?->data ?? [];

        return static::$cache = array_replace_recursive($defaults, is_array($stored) ? $stored : []);
    }

    public static function clearCache(): void
    {
        static::$cache = null;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return data_get(static::all(), $key, $default);
    }

    public static function string(string $key, string $fallback = ''): string
    {
        $value = static::get($key);

        return is_string($value) && trim($value) !== '' ? trim($value) : $fallback;
    }

    public static function phone(): string
    {
        return static::string('phone', '+52 (999) 649 1257');
    }

    public static function phoneHref(): string
    {
        $href = static::string('phone_href');

        if ($href !== '') {
            return $href;
        }

        $digits = preg_replace('/\D+/', '', static::phone()) ?: '529996491257';

        return 'tel:+'.$digits;
    }

    public static function whatsapp(): string
    {
        $number = preg_replace('/\D+/', '', static::string('whatsapp')) ?: '';

        if ($number !== '') {
            return $number;
        }

        return preg_replace('/\D+/', '', static::phone()) ?: '529996491257';
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.static::whatsapp();

        if (filled($message)) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public static function email(): string
    {
        return static::string('email', 'hola@casaamate62.com');
    }

    public static function mailto(): string
    {
        return 'mailto:'.static::email();
    }

    public static function address(): string
    {
        return static::string(
            'address',
            'Calle 62 # 42 x 49 y 51 Centro Mérida Yucatán MX 92103',
        );
    }

    public static function hours(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $value = static::get("hours.{$locale}");

        if (is_string($value) && trim($value) !== '') {
            return trim($value);
        }

        $fallback = static::get('hours.es');

        return is_string($fallback) && trim($fallback) !== ''
            ? trim($fallback)
            : (string) __('site.contact.hours');
    }

    public static function instagram(): string
    {
        return static::string('instagram', 'https://www.instagram.com/casaamate62');
    }

    public static function facebook(): string
    {
        return static::string('facebook');
    }

    public static function mapsUrl(): string
    {
        $url = static::string('maps_url');

        if ($url !== '') {
            return $url;
        }

        return 'https://maps.app.goo.gl/jxbcjCd3YXRxaYe58';
    }

    public static function mapsEmbed(): string
    {
        return static::string('maps_embed');
    }

    /**
     * Footer / header social links built from settings.
     *
     * @return array<int, array{label?: string, label_key?: string, href: string}>
     */
    public static function socialLinks(): array
    {
        $links = [];

        if ($instagram = static::instagram()) {
            $links[] = ['label' => 'Instagram', 'href' => $instagram];
        }

        if ($facebook = static::facebook()) {
            $links[] = ['label' => 'Facebook', 'href' => $facebook];
        }

        $links[] = [
            'label_key' => 'site.social.mail',
            'href' => static::mailto(),
        ];

        return $links;
    }

    /**
     * Organization overrides for SEO JSON-LD.
     *
     * @return array<string, mixed>
     */
    public static function organizationOverrides(): array
    {
        $sameAs = array_values(array_filter([
            static::instagram() ?: null,
            static::facebook() ?: null,
        ]));

        return [
            'telephone' => static::phoneHref() !== ''
                ? preg_replace('/^tel:/', '', static::phoneHref())
                : null,
            'email' => static::email() ?: null,
            'same_as' => $sameAs,
            'address' => [
                'street' => static::string('street', data_get(config('seo.organization.address'), 'street')),
                'locality' => static::string('locality', data_get(config('seo.organization.address'), 'locality')),
                'region' => static::string('region', data_get(config('seo.organization.address'), 'region')),
                'postal' => static::string('postal', data_get(config('seo.organization.address'), 'postal')),
                'country' => static::string('country', data_get(config('seo.organization.address'), 'country')),
            ],
            'geo' => [
                'latitude' => static::string('latitude', (string) data_get(config('seo.organization.geo'), 'latitude')),
                'longitude' => static::string('longitude', (string) data_get(config('seo.organization.geo'), 'longitude')),
            ],
        ];
    }
}
