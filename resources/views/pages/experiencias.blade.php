@extends('layouts.app')

@section('content')
    @php
        $experiences = page_list('experiencias', 'experiences', [
            [
                'title' => __('site.experiencias.cultural_title'),
                'title_html' => __('site.experiencias.cultural_html'),
                'image' => 'images/nosotros/experiencias.png',
                'alt' => __('site.experiencias.alt_cultural'),
                'description' => __('site.experiencias.cultural_body'),
            ],
            [
                'title' => __('site.experiencias.workshops_title'),
                'title_html' => __('site.experiencias.workshops_title'),
                'image' => 'images/cursos.png',
                'alt' => __('site.experiencias.alt_workshops'),
                'description' => __('site.experiencias.workshops_body'),
            ],
            [
                'title' => 'Daypass',
                'title_html' => '<span class="italic">Daypass</span>',
                'image' => 'images/column1.png',
                'alt' => __('site.experiencias.alt_daypass'),
                'description' => __('site.experiencias.daypass_body'),
            ],
            [
                'title' => 'Co-work',
                'title_html' => '<span class="italic">Co-work</span>',
                'image' => 'images/column2.png',
                'alt' => __('site.experiencias.alt_cowork'),
                'description' => __('site.experiencias.cowork_body'),
            ],
        ]);

        $cinemaDays = collect(page_list('experiencias', 'cinema', []))
            ->groupBy(fn (array $movie) => $movie['day'] ?? '')
            ->map(fn ($movies, $label) => [
                'label' => $label,
                'movies' => $movies->values()->all(),
            ])
            ->values();
    @endphp

    <section class="flex min-h-[40vh] items-center justify-center bg-beige-100 px-6 py-16 md:min-h-[300px]">
        <div class="mx-auto max-w-3xl text-center text-deep-blue-500">
            <h1 class="text-h1">{{ page_text('experiencias', 'title') }}</h1>
            <p class="mt-4 text-b2">
                {{ page_text('experiencias', 'hero') }}
            </p>
        </div>
    </section>

    <section class="bg-beige-100 pb-12 md:pb-24">
        <div class="mx-auto grid max-w-6xl gap-12 px-5 md:grid-cols-2 md:gap-x-10 md:gap-y-16 md:px-8">
            @foreach ($experiences as $experience)
                <article class="flex flex-col items-center text-center text-deep-blue-500">
                    <h2 class="text-h2">{!! $experience['title_html'] ?? e($experience['title']) !!}</h2>

                    <div class="mt-6 w-full overflow-hidden aspect-[4/5] md:aspect-[700/400]">
                        <img
                            src="{{ $experience['image'] }}"
                            alt="{{ $experience['alt'] }}"
                            class="size-full object-cover"
                            loading="lazy"
                        >
                    </div>

                    <p class="mt-6 max-w-md text-b2">
                        {{ $experience['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="bg-beige-100 pb-12 md:pb-24">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="text-deep-blue-500">
                <h2 class="text-h2 italic">{{ page_text('experiencias', 'cinema') }}</h2>

                @if ($cinemaDays->isNotEmpty())
                    {{-- Mobile: días en scroll horizontal --}}
                    <div class="mt-8 flex gap-6 overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] md:hidden [&::-webkit-scrollbar]:hidden">
                        @foreach ($cinemaDays as $day)
                            <div class="w-[70%] shrink-0">
                                <p class="text-b2 font-medium">{{ $day['label'] }}</p>
                                <ul class="mt-4 space-y-4">
                                    @foreach ($day['movies'] as $movie)
                                        <li class="text-b2">
                                            <p>{{ $movie['title'] ?? '' }}</p>
                                            <p class="mt-0.5">{{ $movie['time'] ?? '' }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    {{-- Desktop --}}
                    <div class="mt-8 hidden grid-cols-3 gap-4 md:grid md:gap-6">
                        @foreach ($cinemaDays as $day)
                            <div>
                                <p class="text-b2 font-medium">{{ $day['label'] }}</p>
                                <ul class="mt-4 space-y-4">
                                    @foreach ($day['movies'] as $movie)
                                        <li class="text-b2">
                                            <p>{{ $movie['title'] ?? '' }}</p>
                                            <p class="mt-0.5">{{ $movie['time'] ?? '' }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="overflow-hidden aspect-square md:aspect-[4/3]">
                <img
                    src="{{ page_image('experiencias', 'cinema', 'images/cine.png') }}"
                    alt="{{ page_text('experiencias', 'alt_cinema') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>
@endsection
