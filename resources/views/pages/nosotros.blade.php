@extends('layouts.app')

@section('content')
    @php
        $gallery = page_list('nosotros', 'gallery', collect(range(1, 6))->map(fn ($n) => [
            'image' => 'images/nosotros/gallery-'.$n.'.png',
        ])->all());
    @endphp

    {{-- Hero + intro: en móvil apilados a pantalla completa; en desktop 2 columnas --}}
    <section class="grid md:min-h-[calc(100vh-95px)] md:grid-cols-2">
        <div class="relative flex min-h-[100dvh] items-center justify-center overflow-hidden bg-deep-blue-500 px-8 py-16 md:min-h-0">
            <x-media-bg
                :video="page_video('nosotros', 'hero', 'videos/nosotros-general.mp4')"
                :image="page_image('nosotros', 'hero', 'images/introduccion.png')"
            />
            <div class="absolute inset-0 bg-black/25" aria-hidden="true"></div>
            <div class="relative z-10 max-w-md text-center text-white">
                <h1 class="text-h1">{{ page_text('nosotros', 'title') }}</h1>
                <p class="mt-4 text-b2">
                    {{ page_text('nosotros', 'hero') }}
                </p>
            </div>
        </div>

        <div class="flex min-h-[100dvh] items-center justify-center bg-blue-100 px-8 py-16 md:min-h-0 md:px-12 lg:px-16">
            <div class="max-w-md space-y-6 text-center text-b2 text-deep-blue-500">
                <p>{{ page_text('nosotros', 'p1') }}</p>
                <p>{{ page_text('nosotros', 'p2') }}</p>
                <p>{{ page_text('nosotros', 'p3') }}</p>
            </div>
        </div>
    </section>

    {{-- Galería --}}
    <section class="bg-beige-100 py-12 md:py-24">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h2 class="text-h2 text-center text-deep-blue-500">{{ site_copy('common.gallery') }}</h2>

            <x-gallery-carousel class="mt-10 md:hidden" :items="$gallery" />

            <div class="mt-14 hidden grid-cols-3 gap-4 md:grid">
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

    {{-- Voluntariado: texto + imagen --}}
    <section class="bg-beige-100 pb-12 pt-4 md:pb-24 md:pt-0">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="text-deep-blue-500">
                <h2 class="text-h2">
                    {{ page_text('nosotros', 'volunteer_title') }}
                    <span class="italic">{{ page_text('nosotros', 'volunteer_title_italic') }}</span>
                </h2>
                <div class="mt-6 space-y-5 text-b2">
                    <p>{{ page_text('nosotros', 'volunteer_p1') }}</p>
                    <p>{{ page_text('nosotros', 'volunteer_p2') }}</p>
                </div>
            </div>

            <div class="hidden overflow-hidden aspect-square md:block">
                <img
                    src="{{ page_image('nosotros', 'volunteer', 'images/nosotros/experiencias.png') }}"
                    alt="{{ page_text('nosotros', 'alt_patio') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-6xl px-5 md:hidden">
            <div class="overflow-hidden aspect-square">
                <img
                    src="{{ page_image('nosotros', 'volunteer', 'images/nosotros/experiencias.png') }}"
                    alt="{{ page_text('nosotros', 'alt_patio') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    {{-- Formulario voluntariado --}}
    <section id="voluntariado" class="bg-beige-100 pb-16 md:pb-24">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 md:grid-cols-2 md:px-8">
            <div>
                <h2 class="text-h3 text-deep-blue-500 md:text-h2">
                    {{ page_text('nosotros', 'form_title') }}
                </h2>
                <p class="mt-2 text-b2 text-deep-blue-500 md:text-b1">
                    {{ page_text('nosotros', 'form_subtitle') }}
                </p>

                <form
                    action="{{ route('volunteer.store') }}"
                    method="POST"
                    class="mt-8 space-y-5"
                >
                    @csrf

                    <x-form-field
                        :label="page_text('nosotros', 'name')"
                        name="name"
                        :placeholder="page_text('nosotros', 'name_ph')"
                    />

                    <x-form-field
                        :label="page_text('nosotros', 'email')"
                        name="email"
                        type="email"
                        :placeholder="page_text('nosotros', 'email_ph')"
                    />

                    <x-form-field
                        :label="page_text('nosotros', 'phone')"
                        name="phone"
                        type="tel"
                        :placeholder="page_text('nosotros', 'phone_ph')"
                    />

                    <x-form-field
                        :label="page_text('nosotros', 'month')"
                        name="month"
                        type="select"
                    >
                        <option value="" @selected(old('month') === null || old('month') === '')>{{ page_text('nosotros', 'month_placeholder') }}</option>
                        @foreach (__('site.months') as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('month') === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </x-form-field>

                    <div class="pt-4">
                        <x-button type="submit" variant="blue-soft" class="w-full md:w-auto">
                            {{ site_copy('common.send') }}
                        </x-button>
                    </div>
                </form>
            </div>

            <div class="hidden md:block" aria-hidden="true"></div>
        </div>
    </section>
@endsection
