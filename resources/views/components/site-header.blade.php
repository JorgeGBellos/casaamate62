@php
    $nav = config('site.nav');
    $reserveHref = cloudbeds_url();
    $isHome = request()->routeIs('home');
@endphp

<header
    class="z-50 transition-colors duration-300"
    x-data="{
        open: false,
        overHero: {{ $isHome ? 'true' : 'false' }},
        get light() {
            return this.overHero && ! this.open;
        },
        syncHeader() {
            const hero = document.getElementById('home-hero');
            if (!hero) {
                this.overHero = false;
                return;
            }

            this.overHero = hero.getBoundingClientRect().bottom > 95;
        },
        init() {
            this.$watch('open', (value) => {
                document.body.classList.toggle('overflow-hidden', value);
            });

            @if ($isHome)
                this.syncHeader();
                window.addEventListener('scroll', () => this.syncHeader(), { passive: true });
                window.addEventListener('resize', () => this.syncHeader());
            @endif
        },
    }"
    @keydown.escape.window="open = false"
    :class="[
        open
            ? 'fixed inset-0 flex flex-col bg-beige-100'
            : '{{ $isHome ? 'fixed inset-x-0 top-0' : 'relative' }} ' + (overHero ? 'bg-transparent' : 'bg-blue-300'),
    ]"
>
    <div class="relative mx-auto flex h-[95px] w-full max-w-7xl shrink-0 items-center justify-between px-5 md:px-8">
        <a href="{{ route('home') }}" class="relative z-10 shrink-0">
            <img
                src="{{ asset('images/logo-azul.svg') }}"
                alt="{{ config('app.name') }}"
                class="h-6 w-auto transition-[filter] duration-300"
                width="217"
                height="24"
                :class="light ? 'brightness-0 invert' : ''"
            >
        </a>

        <nav class="absolute left-1/2 top-1/2 hidden -translate-x-1/2 -translate-y-1/2 items-center gap-7 lg:flex" aria-label="{{ site_copy('common.nav_main') }}">
            @foreach ($nav as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="text-b3 font-medium transition-colors duration-300 hover:opacity-70"
                    :class="light ? 'text-white' : 'text-deep-blue-500'"
                    @class([
                        'underline underline-offset-4' => request()->routeIs($item['route']),
                    ])
                >
                    {{ site_copy('nav.' . $item['key']) }}
                </a>
            @endforeach
        </nav>

        <div class="relative z-10 flex items-center gap-3 md:gap-4">
            <div class="hidden lg:block">
                <x-locale-switcher light-class="light ? 'text-white' : 'text-deep-blue-500'" />
            </div>

            <div class="hidden lg:block">
                <x-button
                    variant="blue-soft"
                    size="sm"
                    :href="$reserveHref"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ site_copy('common.reserve') }}
                </x-button>
            </div>

            <button
                type="button"
                class="inline-flex size-10 items-center justify-center transition-colors duration-300 lg:hidden"
                :class="light ? 'text-white' : 'text-deep-blue-500'"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                :aria-label="open ? '{{ site_copy('common.close_menu') }}' : '{{ site_copy('common.open_menu') }}'"
            >
                <svg x-show="!open" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                </svg>
                <svg x-show="open" x-cloak class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    <div
        id="mobile-nav"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="flex min-h-0 flex-1 flex-col overflow-y-auto bg-beige-100 lg:hidden"
    >
        <nav class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-5 pb-10 pt-2" aria-label="{{ site_copy('common.nav_mobile') }}">
            @foreach ($nav as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="py-3.5 text-b2 text-deep-blue-500 transition-opacity hover:opacity-70"
                    @class([
                        'underline underline-offset-4' => request()->routeIs($item['route']),
                    ])
                    @click="open = false"
                >
                    {{ site_copy('nav.' . $item['key']) }}
                </a>
            @endforeach

            <div class="pt-4">
                <x-locale-switcher class="text-deep-blue-500" />
            </div>

            <div class="mt-auto pt-8">
                <x-button
                    variant="blue-soft"
                    :href="$reserveHref"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ site_copy('common.reserve') }}
                </x-button>
            </div>
        </nav>
    </div>
</header>
