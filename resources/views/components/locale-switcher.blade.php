@props([
    'lightClass' => null,
])

@php
    $locale = app()->getLocale();
@endphp

<div
    {{ $attributes->class(['inline-flex items-center gap-1.5 text-b3 font-medium']) }}
    @if ($lightClass)
        :class="{{ $lightClass }}"
    @endif
    role="group"
    aria-label="{{ __('site.common.language') }}"
>
    <a
        href="{{ route('locale.switch', 'es') }}"
        class="transition-opacity hover:opacity-70 {{ $locale === 'es' ? 'underline underline-offset-4' : 'opacity-60' }}"
        @if ($locale === 'es') aria-current="true" @endif
        hreflang="es"
        lang="es"
    >ES</a>
    <span class="opacity-40" aria-hidden="true">|</span>
    <a
        href="{{ route('locale.switch', 'en') }}"
        class="transition-opacity hover:opacity-70 {{ $locale === 'en' ? 'underline underline-offset-4' : 'opacity-60' }}"
        @if ($locale === 'en') aria-current="true" @endif
        hreflang="en"
        lang="en"
    >EN</a>
</div>
