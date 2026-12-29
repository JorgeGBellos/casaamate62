@php
    $nav = config('site.nav');
    $social = site_social_links();
    $brands = config('site.brands');
@endphp

<footer class="border-t-4 border-blue-500 bg-beige-100 text-black-500">
    <div class="mx-auto flex max-w-5xl flex-col items-center gap-8 px-5 py-12 md:px-8 md:py-14">
        <img
            src="{{ asset('images/footericon.svg') }}"
            alt=""
            class="size-10"
            width="40"
            height="40"
            aria-hidden="true"
        >

        <ul class="flex w-full items-center justify-center gap-x-8 sm:gap-x-10">
            @foreach ($social as $item)
                <li>
                    <a
                        href="{{ $item['href'] }}"
                        class="text-label uppercase text-black-500 transition-opacity hover:opacity-70"
                        @if (str_starts_with($item['href'], 'http'))
                            target="_blank"
                            rel="noopener noreferrer"
                        @endif
                    >
                        {{ isset($item['label_key']) ? site_copy(str_replace('site.', '', $item['label_key'])) : $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Brands: 2x2 móvil, fila desktop --}}
        <div class="grid w-full max-w-sm grid-cols-2 items-center justify-items-center gap-x-8 gap-y-8 md:flex md:max-w-none md:flex-wrap md:justify-center md:gap-x-14 md:gap-y-6">
            @foreach ($brands as $brand)
                @if (! empty($brand['href']))
                    <a
                        href="{{ $brand['href'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="transition-opacity hover:opacity-70"
                        aria-label="{{ $brand['alt'] }}"
                    >
                        <img
                            src="{{ asset($brand['src']) }}"
                            alt="{{ $brand['alt'] }}"
                            class="h-10 w-auto max-w-[140px] object-contain md:h-11 md:max-w-[180px]"
                            height="44"
                        >
                    </a>
                @else
                    <img
                        src="{{ asset($brand['src']) }}"
                        alt="{{ $brand['alt'] }}"
                        class="h-10 w-auto max-w-[140px] object-contain md:h-11 md:max-w-[180px]"
                        height="44"
                    >
                @endif
            @endforeach
        </div>
    </div>

    <div class="border-y-2 border-blue-500">
        <nav
            class="mx-auto grid max-w-5xl grid-cols-3 gap-x-4 gap-y-4 px-5 py-5 text-center md:flex md:flex-wrap md:items-center md:justify-center md:gap-x-8 md:gap-y-3 md:px-8"
            aria-label="{{ site_copy('common.nav_footer') }}"
        >
            @foreach ($nav as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="text-b3 font-medium text-black-500 transition-opacity hover:opacity-70"
                >
                    {{ site_copy('nav.' . $item['key']) }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mx-auto flex max-w-6xl flex-col items-center gap-3 px-5 py-6 text-center md:grid md:grid-cols-3 md:gap-6 md:px-8 md:text-left">
        <a
            href="{{ site_phone_href() }}"
            class="text-label text-black-500 transition-opacity hover:opacity-70 md:justify-self-start"
        >
            {{ site_phone() }}
        </a>

        <a
            href="{{ site_maps_url() }}"
            target="_blank"
            rel="noopener noreferrer"
            class="text-label uppercase text-black-500 transition-opacity hover:opacity-70 md:normal-case md:text-center"
        >
            {{ site_address() }}
        </a>

        <p class="text-label uppercase text-black-500 md:normal-case md:justify-self-end md:text-right">
            {{ site_hours() }}
        </p>
    </div>
</footer>
