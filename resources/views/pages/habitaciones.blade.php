@extends('layouts.app')

@section('content')
    @php
        $rooms = page_list('habitaciones', 'rooms', [
            [
                'title' => __('site.habitaciones.shared'),
                'image' => 'images/bed.png',
                'capacity' => 4,
                'tagline' => __('site.habitaciones.shared_tag'),
            ],
            [
                'title' => __('site.habitaciones.classic'),
                'image' => 'images/habitaciones.png',
                'capacity' => 2,
                'tagline' => __('site.habitaciones.classic_tag'),
            ],
            [
                'title' => __('site.habitaciones.master'),
                'image' => 'images/home2.png',
                'capacity' => 2,
                'tagline' => __('site.habitaciones.master_tag'),
            ],
            [
                'title' => __('site.habitaciones.balcony'),
                'image' => 'images/daypass/1.png',
                'capacity' => 2,
                'tagline' => __('site.habitaciones.balcony_tag'),
            ],
            [
                'title' => __('site.habitaciones.deluxe'),
                'image' => 'images/daypass/2.png',
                'capacity' => 2,
                'tagline' => __('site.habitaciones.deluxe_tag'),
            ],
            [
                'title' => __('site.habitaciones.premium'),
                'image' => 'images/daypass/3.png',
                'capacity' => 2,
                'tagline' => __('site.habitaciones.premium_tag'),
            ],
        ]);
    @endphp

    <section class="flex min-h-[40vh] items-center justify-center bg-blue-100 px-6 py-16 md:min-h-[300px]">
        <div class="mx-auto max-w-3xl text-center text-deep-blue-500">
            <h1 class="text-h1">{{ page_text('habitaciones', 'title') }}</h1>
            <p class="mt-4 text-b2">
                {{ page_text('habitaciones', 'hero', 'site.common.hotel_tagline') }}
            </p>
        </div>
    </section>

    <section class="bg-blue-100 pb-12 md:pb-24">
        <div class="mx-auto grid max-w-6xl gap-12 px-5 md:grid-cols-2 md:gap-x-10 md:gap-y-16 md:px-8">
            @foreach ($rooms as $room)
                <article class="flex flex-col items-center text-center text-deep-blue-500">
                    <h2 class="text-h3 italic">{{ $room['title'] }}</h2>

                    <div class="mt-6 w-full overflow-hidden aspect-[4/5] md:aspect-square">
                        <img
                            src="{{ $room['image'] }}"
                            alt="{{ $room['title'] }}"
                            class="size-full object-cover"
                            loading="lazy"
                        >
                    </div>

                    <p class="mt-6 text-b2 font-medium">
                        {{ site_copy('common.capacity', ['count' => $room['capacity']]) }}
                    </p>
                    <p class="mt-1 max-w-md text-b2">
                        {{ $room['tagline'] }}
                    </p>

                    <div class="mt-6 w-full md:w-auto">
                        <x-button
                            variant="beige-strong"
                            icon="arrow"
                            href="{{ cloudbeds_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ site_copy('common.book') }}
                        </x-button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
