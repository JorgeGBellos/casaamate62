@extends('layouts.app')

@section('content')
    <section class="grid md:min-h-[calc(100vh-95px)] md:grid-cols-2">
        <div
            class="relative flex min-h-[100dvh] items-center justify-center px-8 py-16 md:min-h-0 md:px-12 lg:px-16"
            style="background-image: url('{{ page_image('contacto', 'hero', 'images/reserva.png') }}'); background-size: cover; background-position: center;"
        >
            <div class="absolute inset-0 bg-black/20 md:hidden" aria-hidden="true"></div>
            <div class="relative z-10 w-full max-w-sm text-left text-white">
                <h2 class="text-h2">{{ page_text('contacto', 'info_title') }}</h2>
                <div class="mt-6 space-y-1 text-b3">
                    <p>{{ site_hours() }}</p>
                    <p>{{ page_text('contacto', 'check_in') }}</p>
                    <p>{{ page_text('contacto', 'check_out') }}</p>
                </div>
                <div class="mt-6 space-y-1 text-b3">
                    <p>
                        <a
                            href="{{ site_maps_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="underline underline-offset-2 transition-opacity hover:opacity-80"
                        >
                            {{ site_address() }}
                        </a>
                    </p>
                    <p>
                        <a href="{{ site_phone_href() }}" class="transition-opacity hover:opacity-80">
                            {{ site_phone() }}
                        </a>
                    </p>
                    @if ($mapsUrl = site_maps_url())
                        <p>
                            <a
                                href="{{ $mapsUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="underline underline-offset-2 transition-opacity hover:opacity-80"
                            >
                                {{ site_copy('contact.maps') }}
                            </a>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex min-h-[100dvh] items-center justify-center bg-beige-100 px-8 py-16 md:min-h-0 md:px-12 lg:px-16">
            <div class="w-full max-w-md text-left">
                <h1 class="text-h1 text-deep-blue-500">{{ page_text('contacto', 'title') }}</h1>
                <p class="mt-4 text-b3 text-deep-blue-500">
                    {{ page_text('contacto', 'intro') }}
                </p>

                <form
                    action="{{ route('contact.store') }}"
                    method="POST"
                    class="mt-8 space-y-5"
                >
                    @csrf

                    <x-form-field
                        :label="page_text('contacto', 'name')"
                        name="name"
                        :placeholder="page_text('contacto', 'name_ph')"
                    />

                    <x-form-field
                        :label="page_text('contacto', 'email')"
                        name="email"
                        type="email"
                        :placeholder="page_text('contacto', 'email_ph')"
                    />

                    <x-form-field
                        :label="page_text('contacto', 'phone')"
                        name="phone"
                        type="tel"
                        :placeholder="page_text('contacto', 'phone_ph')"
                    />

                    <x-form-field
                        :label="page_text('contacto', 'message')"
                        name="message"
                        type="textarea"
                        :placeholder="page_text('contacto', 'message_ph')"
                        :rows="5"
                    />

                    <div class="pt-2">
                        <x-button type="submit" variant="blue-soft">
                            {{ site_copy('common.send') }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @if ($mapsEmbed = \App\Support\SiteSettings::mapsEmbed())
        <section class="bg-beige-100 px-5 pb-12 md:px-8 md:pb-24">
            <div class="mx-auto max-w-6xl overflow-hidden [&_iframe]:aspect-video [&_iframe]:h-auto [&_iframe]:w-full [&_iframe]:border-0">
                {!! $mapsEmbed !!}
            </div>
        </section>
    @endif
@endsection
