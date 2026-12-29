<?php

namespace App\Support;

class SiteCopy
{
    /**
     * @param  array<string, mixed>  $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        $locale = app()->getLocale();
        $value = data_get(PageContentResolver::record('chrome')?->data, "texts.{$locale}.{$key}");

        if (! is_string($value) || trim($value) === '') {
            $value = __('site.'.$key, $replace);
        } else {
            foreach ($replace as $search => $replacement) {
                $value = str_replace(':'.$search, (string) $replacement, $value);
            }
        }

        return is_string($value) ? Typographic::preventOrphans($value) : '';
    }
}
