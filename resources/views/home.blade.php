@extends('layouts.app')

@section('content')
    @php
        $gallery = page_list('home', 'gallery', collect(range(1, 6))->map(fn ($n) => [
            'image' => 'images/nosotros/gallery-'.$n.'.png',
        ])->all());
    @endphp

    {{-- Hero --}}
    <section
        id="home-hero"
        class="relative flex min-h-[100dvh] flex-col overflow-hidden bg-deep-blue-500 md:min-h-screen"
    >
        <x-media-bg
            :video="page_video('home', 'hero', 'videos/hero-ubicacion.mp4')"
            :image="page_image('home', 'hero', 'images/home.png')"
        />
        <div class="absolute inset-0 bg-black/10" aria-hidden="true"></div>

        <div class="relative z-10 flex flex-1 flex-col items-center justify-center px-6 pb-28 pt-[95px] md:pb-36">
            <h1 class="text-h1 max-w-xl text-balance text-center text-white md:max-w-2xl">
                {{ page_text('home', 'hero_line1') }}<br>
                <span class="italic">{{ page_text('home', 'hero_line2') }}</span><br>
                <span class="italic">{{ page_text('home', 'hero_line3') }}</span>
            </h1>

            <img
                src="{{ asset('images/62icon.svg') }}"
                alt=""
                class="mt-8 size-10 brightness-0 invert md:hidden"
                width="40"
                height="40"
                aria-hidden="true"
            >
        </div>

        <div class="relative z-10 mx-auto w-full max-w-5xl px-4 pb-5 md:px-8 md:pb-6">
            <x-booking-bar />
        </div>
    </section>

    {{-- Intro --}}
    <section class="bg-beige-100 py-12 md:py-24">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="max-w-md text-deep-blue-500">
                <h2 class="text-h2 text-balance">
                    {{ page_text('home', 'intro_title') }}
                </h2>
                <div class="mt-5 space-y-4 text-pretty text-b2 md:mt-6 md:space-y-5">
                    <p>{{ page_text('home', 'intro_p1') }}</p>
                    <p>{{ page_text('home', 'intro_p2') }}</p>
                </div>
                <div class="mt-7 md:mt-8">
                    <x-button
                        variant="blue-soft"
                        href="{{ cloudbeds_url() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ site_copy('common.reserve') }}
                    </x-button>
                </div>
            </div>

            <div class="overflow-hidden aspect-[4/5] md:aspect-square">
                <img
                    src="{{ page_image('home', 'intro', 'images/home2.png') }}"
                    alt="{{ page_text('home', 'alt_facade') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    {{-- Habitaciones: imagen a pantalla completa, contenido centrado arriba --}}
    <section
        class="relative flex min-h-[100dvh] flex-col justify-start bg-cover bg-center md:min-h-screen"
        style="background-image: url('{{ page_image('home', 'rooms', 'images/bed.png') }}')"
    >
        <div class="relative z-10 mx-auto flex w-full max-w-3xl flex-col items-center px-6 pb-16 pt-16 text-center md:pt-20 lg:pt-24">
            <h2 class="text-h2 text-balance text-beige-500">{{ page_text('home', 'rooms_title') }}</h2>
            <p class="mt-3 max-w-md text-pretty text-b2 text-beige-500">
                {{ page_text('home', 'rooms_subtitle') }}
            </p>
            <div class="mt-8">
                <x-button variant="beige-strong" href="{{ route('habitaciones') }}">
                    {{ site_copy('common.learn_more') }}
                </x-button>
            </div>
        </div>
    </section>

    {{-- Daypass + Co-work --}}
    <section class="grid md:grid-cols-2">
        <div class="relative flex min-h-[100dvh] flex-col items-center justify-center overflow-hidden bg-deep-blue-500 md:min-h-screen md:justify-end">
            <x-media-bg
                :video="page_video('home', 'daypass', 'videos/daypass.mp4')"
                :image="page_image('home', 'daypass', 'images/column1.png')"
            />
            <div class="absolute inset-0 bg-black/35 md:bg-gradient-to-t md:from-black/55 md:via-black/20 md:to-transparent" aria-hidden="true"></div>
            <div class="relative z-10 flex w-full flex-col items-center px-6 py-16 text-center text-white md:justify-end md:pb-16 md:pt-24">
                <h3 class="text-h3">
                    {{ page_text('home', 'daypass_title_before') }} <span class="italic">Daypass</span>
                </h3>
                <div class="mt-4 max-w-sm space-y-1 text-b2">
                    <p>{{ page_text('home', 'daypass_days') }}</p>
                    <p>{{ page_text('home', 'daypass_hours') }}</p>
                    <p>{{ page_text('home', 'daypass_price') }}</p>
                    <p>{{ page_text('home', 'daypass_includes') }}</p>
                    <p class="text-b3">{{ page_text('home', 'daypass_note') }}</p>
                </div>
                <div class="mt-8 flex w-full flex-col items-stretch gap-3 sm:items-center md:w-auto">
                    <x-button variant="beige-strong" href="{{ route('daypass') }}">
                        {{ site_copy('common.learn_more') }}
                    </x-button>
                    <div class="w-full md:hidden">
                        <x-button
                            variant="blue-soft"
                            icon="whatsapp"
                            href="{{ site_whatsapp_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ site_copy('common.reserve') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative flex min-h-[100dvh] flex-col items-center justify-center overflow-hidden bg-deep-blue-500 md:min-h-screen md:justify-end">
            <x-media-bg
                :video="page_video('home', 'cowork', 'videos/cowork.mp4')"
                :image="page_image('home', 'cowork', 'images/column2.png')"
            />
            <div class="absolute inset-0 bg-black/35 md:bg-gradient-to-t md:from-black/55 md:via-black/20 md:to-transparent" aria-hidden="true"></div>
            <div class="relative z-10 flex w-full flex-col items-center px-6 py-16 text-center text-white md:justify-end md:pb-16 md:pt-24">
                <h3 class="text-h3">
                    {{ page_text('home', 'cowork_title_before') }} <span class="italic">Co-work</span>
                </h3>
                <div class="mt-4 max-w-sm space-y-1 text-b2">
                    <p>{{ page_text('home', 'daypass_days') }}</p>
                    <p>{{ page_text('home', 'daypass_hours') }}</p>
                    <p>{{ page_text('home', 'daypass_price') }}</p>
                    <p>{{ page_text('home', 'cowork_reserve') }}</p>
                    <p class="text-b3">{{ page_text('home', 'cowork_note') }}</p>
                </div>
                <div class="mt-8 flex w-full flex-col items-stretch gap-3 sm:items-center md:w-auto">
                    <x-button variant="beige-strong" href="{{ route('experiencias') }}">
                        {{ site_copy('common.learn_more') }}
                    </x-button>
                    <div class="w-full md:hidden">
                        <x-button
                            variant="blue-soft"
                            icon="whatsapp"
                            href="{{ site_whatsapp_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ site_copy('common.reserve') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Talleres --}}
    <section class="bg-beige-100 py-12 md:py-24">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="text-deep-blue-500">
                <h2 class="text-h2 text-balance">
                    {{ page_text('home', 'workshops_title') }}
                </h2>
                <p class="mt-5 text-pretty text-b2 md:mt-6">
                    {{ page_text('home', 'workshops_body') }}
                </p>
                <div class="mt-7 md:mt-8">
                    <x-button variant="beige-strong" href="{{ route('experiencias') }}">
                        {{ site_copy('common.learn_more') }}
                    </x-button>
                </div>
            </div>

            <div class="overflow-hidden aspect-square md:aspect-[4/3]">
                <img
                    src="{{ page_image('home', 'workshops', 'images/cursos.png') }}"
                    alt="{{ page_text('home', 'alt_workshops') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    {{-- Eventos --}}
    <section
        class="relative flex min-h-[100dvh] flex-col justify-center bg-cover bg-center md:min-h-screen"
        style="background-image: url('{{ page_image('home', 'events', 'images/habitaciones.png') }}')"
    >
        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/25 to-black/10" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex w-full max-w-3xl flex-col items-center px-6 pb-16 pt-[95px] text-center md:pb-20">
            <h2 class="text-h2 text-balance text-white">{{ page_text('home', 'events_title') }}</h2>
            <p class="mt-3 max-w-xl text-pretty text-b1 text-white">
                {{ page_text('home', 'events_subtitle') }}
            </p>
            <div class="mt-8">
                <x-button variant="beige-strong" href="{{ route('eventos') }}">
                    {{ site_copy('common.learn_more') }}
                </x-button>
            </div>
        </div>
    </section>

    {{-- Galería --}}
    <section class="bg-beige-100 py-12 md:py-24">
        <div class="mx-auto flex max-w-6xl flex-col items-center px-5 md:px-8">
            <h2 class="text-h2 text-center text-deep-blue-500">{{ site_copy('common.gallery') }}</h2>
            <a
                href="{{ site_instagram() }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex items-center justify-center gap-2 text-deep-blue-500 transition-opacity hover:opacity-70"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                    <circle cx="12" cy="12" r="4"/>
                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                </svg>
                <span class="text-b2">@casaamate62</span>
            </a>

            <x-gallery-carousel class="mt-10 md:hidden" :items="$gallery" />

            {{-- Desktop grid --}}
            <div class="mt-14 hidden w-full grid-cols-3 gap-4 md:grid">
                @foreach ($gallery as $item)
                    <div class="overflow-hidden aspect-[360/420]">
                        <img
                            src="{{ $item['image'] }}"
                            alt="Casa Amate 62"
                            class="size-full object-cover"
                            loading="lazy"
                        >
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
