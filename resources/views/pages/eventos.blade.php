@extends('layouts.app')

@section('content')
    @php
        $gallery = page_list('eventos', 'gallery', collect(range(1, 6))->map(fn ($n) => [
            'image' => 'images/nosotros/gallery-'.$n.'.png',
        ])->all());
    @endphp

    <section class="flex min-h-[40vh] items-center justify-center bg-beige-100 px-6 py-16 md:min-h-[300px]">
        <div class="mx-auto max-w-3xl text-center text-deep-blue-500">
            <h1 class="text-h1">{{ page_text('eventos', 'title') }}</h1>
            <p class="mt-4 text-b2">
                {{ page_text('eventos', 'hero') }}
            </p>
        </div>
    </section>

    <section class="bg-beige-100 pb-12 md:pb-24">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="order-2 text-deep-blue-500 md:order-1">
                <h2 class="text-h2">
                    {{ page_text('eventos', 'memories_before') }} <span class="italic">{{ page_text('eventos', 'memories_italic') }}</span> {{ page_text('eventos', 'memories_after') }}
                </h2>
                <p class="mt-6 text-b2">
                    {{ page_text('eventos', 'body') }}
                </p>
                <div class="mt-8 w-full md:w-auto">
                    <x-button variant="blue-soft" href="{{ route('contacto') }}">
                        {{ site_copy('common.contact_us') }}
                    </x-button>
                </div>
            </div>

            <div class="order-1 overflow-hidden aspect-[4/5] md:order-2 md:aspect-[4/3]">
                <img
                    src="{{ page_image('eventos', 'main', 'images/eventos.png') }}"
                    alt="{{ page_text('eventos', 'alt') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    <section class="bg-beige-100 py-12 md:py-24">
        <div class="mx-auto flex max-w-6xl flex-col items-center px-5 md:px-8">
            <h2 class="text-h2 text-center text-deep-blue-500">{{ site_copy('common.gallery') }}</h2>
            <a
                href="{{ site_instagram() }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 hidden items-center justify-center gap-2 text-deep-blue-500 transition-opacity hover:opacity-70 md:inline-flex"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                    <circle cx="12" cy="12" r="4"/>
                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                </svg>
                <span class="text-b2">@casaamate62</span>
            </a>

            <x-gallery-carousel class="mt-10 md:hidden" :items="$gallery" />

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
