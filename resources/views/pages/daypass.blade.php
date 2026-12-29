@extends('layouts.app')

@section('content')
    @php
        $accessItems = page_list('daypass', 'access', [
            [
                'title' => __('site.daypass.pool'),
                'image' => 'images/daypass/1.png',
            ],
            [
                'title' => __('site.daypass.common'),
                'image' => 'images/daypass/2.png',
            ],
            [
                'title' => __('site.daypass.restaurant'),
                'image' => 'images/daypass/3.png',
            ],
        ]);

        $gallery = page_list('daypass', 'gallery', collect(range(1, 6))->map(fn ($n) => [
            'image' => 'images/nosotros/gallery-'.$n.'.png',
        ])->all());
    @endphp

    {{-- Hero --}}
    <section class="flex min-h-[40vh] items-center justify-center bg-beige-100 px-6 py-16 md:min-h-[300px]">
        <div class="mx-auto max-w-3xl text-center text-deep-blue-500">
            <h1 class="text-h1">{{ page_text('daypass', 'title') }}</h1>
            <p class="mt-4 text-b2">
                {{ page_text('daypass', 'hero', 'site.common.hotel_tagline') }}
            </p>
        </div>
    </section>

    {{-- Info + imagen --}}
    <section class="bg-beige-100 pb-12 md:pb-24">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-5 md:grid-cols-2 md:gap-12 md:px-8 lg:gap-16">
            <div class="text-deep-blue-500">
                <h2 class="text-h2 italic md:not-italic">
                    {{ page_text('daypass', 'available') }}
                    <span class="italic"> {{ page_text('daypass', 'available_of') }} </span>
                    {{ page_text('daypass', 'available_days') }}
                </h2>
                <div class="mt-6 space-y-1 text-b2">
                    <p>{{ page_text('daypass', 'hours') }}</p>
                    <p class="font-semibold">{{ page_text('daypass', 'price') }}</p>
                    <p>{{ page_text('daypass', 'includes') }}</p>
                </div>
                <p class="mt-4 text-b3">
                    {{ page_text('daypass', 'note') }}
                </p>
                <div class="mt-8">
                    <div class="w-full md:hidden">
                        <x-button
                            variant="blue-soft"
                            href="{{ site_whatsapp_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ site_copy('common.reserve') }}
                        </x-button>
                    </div>
                    <div class="hidden md:block">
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

            <div class="overflow-hidden aspect-[4/5] md:aspect-square">
                <img
                    src="{{ page_image('daypass', 'info', 'images/home2.png') }}"
                    alt="{{ page_text('daypass', 'alt') }}"
                    class="size-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    {{-- Acceso a --}}
    <section class="bg-blue-100 py-12 md:py-24">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h2 class="text-h2 text-center text-deep-blue-500">
                {{ page_text('daypass', 'access') }}
            </h2>

            {{-- Mobile: scroll-snap carousel --}}
            <div
                class="relative mt-10 md:hidden"
                x-data="{
                    index: 0,
                    count: {{ count($accessItems) }},
                    dragging: false,
                    startX: 0,
                    scrollStart: 0,
                    go(i) {
                        this.index = ((i % this.count) + this.count) % this.count;
                        const track = this.$refs.track;
                        const slide = track?.children[this.index];
                        if (track && slide) {
                            track.scrollTo({ left: slide.offsetLeft, behavior: 'smooth' });
                        }
                    },
                    syncFromScroll() {
                        const track = this.$refs.track;
                        if (! track?.children?.length) return;
                        let closest = 0;
                        let min = Infinity;
                        Array.from(track.children).forEach((el, i) => {
                            const d = Math.abs(el.offsetLeft - track.scrollLeft);
                            if (d < min) {
                                min = d;
                                closest = i;
                            }
                        });
                        this.index = closest;
                    },
                    onPointerDown(e) {
                        if (e.pointerType === 'touch') return;
                        if (e.button !== undefined && e.button !== 0) return;
                        const track = this.$refs.track;
                        if (! track) return;
                        this.dragging = true;
                        this.startX = e.clientX;
                        this.scrollStart = track.scrollLeft;
                        track.classList.add('cursor-grabbing');
                        track.classList.remove('scroll-smooth');
                        track.style.scrollSnapType = 'none';
                        track.setPointerCapture?.(e.pointerId);
                    },
                    onPointerMove(e) {
                        if (! this.dragging) return;
                        const track = this.$refs.track;
                        if (! track) return;
                        track.scrollLeft = this.scrollStart - (e.clientX - this.startX);
                    },
                    onPointerUp(e) {
                        if (! this.dragging) return;
                        const track = this.$refs.track;
                        this.dragging = false;
                        if (track) {
                            track.classList.remove('cursor-grabbing');
                            track.classList.add('scroll-smooth');
                            track.style.scrollSnapType = '';
                            try { track.releasePointerCapture?.(e.pointerId); } catch (_) {}
                        }
                        this.syncFromScroll();
                        this.go(this.index);
                    },
                }"
            >
                <div
                    x-ref="track"
                    class="relative flex cursor-grab snap-x snap-mandatory gap-3 overflow-x-auto scroll-smooth [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                    @scroll.passive="syncFromScroll()"
                    @pointerdown="onPointerDown($event)"
                    @pointermove="onPointerMove($event)"
                    @pointerup="onPointerUp($event)"
                    @pointercancel="onPointerUp($event)"
                    @dragstart.prevent
                >
                    @foreach ($accessItems as $item)
                        <div class="w-[72%] shrink-0 snap-start select-none">
                            <h3 class="mb-4 text-center text-h3 text-deep-blue-500">
                                {{ $item['title'] }}
                            </h3>
                            <div class="overflow-hidden aspect-[3/4]">
                                <img
                                    src="{{ $item['image'] }}"
                                    alt="{{ $item['title'] }}"
                                    class="pointer-events-none size-full object-cover"
                                    loading="lazy"
                                    draggable="false"
                                >
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center justify-center gap-4">
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border border-deep-blue-500 text-deep-blue-500"
                        @click="go(index - 1)"
                        aria-label="{{ site_copy('daypass.prev') }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M15 6 9 12l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border border-deep-blue-500 text-deep-blue-500"
                        @click="go(index + 1)"
                        aria-label="{{ site_copy('daypass.next') }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Desktop carousel --}}
            <div
                class="relative mt-14 hidden md:block"
                x-data="{
                    active: 0,
                    perView: 2.5,
                    source: @js($accessItems),
                    dragging: false,
                    dragPx: 0,
                    startX: 0,
                    lastX: 0,
                    lastT: 0,
                    velocity: 0,
                    get items() {
                        return [...this.source, ...this.source];
                    },
                    get slidePercent() {
                        return 100 / this.perView;
                    },
                    trackWidth() {
                        return this.$refs.viewport?.clientWidth || 1;
                    },
                    slideWidth() {
                        return this.trackWidth() / this.perView;
                    },
                    next() {
                        this.active = (this.active + 1) % this.items.length;
                    },
                    prev() {
                        this.active = (this.active - 1 + this.items.length) % this.items.length;
                    },
                    onPointerDown(e) {
                        if (e.pointerType === 'touch') return;
                        if (e.button !== undefined && e.button !== 0) return;
                        this.dragging = true;
                        this.dragPx = 0;
                        this.startX = e.clientX;
                        this.lastX = e.clientX;
                        this.lastT = performance.now();
                        this.velocity = 0;
                        this.$refs.viewport?.setPointerCapture?.(e.pointerId);
                    },
                    onPointerMove(e) {
                        if (! this.dragging) return;
                        const now = performance.now();
                        const dx = e.clientX - this.startX;
                        const dt = Math.max(now - this.lastT, 1);
                        this.velocity = (e.clientX - this.lastX) / dt;
                        this.lastX = e.clientX;
                        this.lastT = now;
                        this.dragPx = dx;
                    },
                    onPointerUp(e) {
                        if (! this.dragging) return;
                        this.dragging = false;
                        try { this.$refs.viewport?.releasePointerCapture?.(e.pointerId); } catch (_) {}

                        const threshold = this.slideWidth() * 0.18;
                        const flicked = Math.abs(this.velocity) > 0.45;
                        const dragged = Math.abs(this.dragPx) > threshold;

                        if (flicked || dragged) {
                            if (this.dragPx < 0 || this.velocity < 0) {
                                this.next();
                            } else {
                                this.prev();
                            }
                        }

                        this.dragPx = 0;
                        this.velocity = 0;
                    },
                }"
            >
                <div
                    x-ref="viewport"
                    class="cursor-grab overflow-hidden select-none active:cursor-grabbing"
                    @pointerdown="onPointerDown($event)"
                    @pointermove="onPointerMove($event)"
                    @pointerup="onPointerUp($event)"
                    @pointercancel="onPointerUp($event)"
                    @dragstart.prevent
                >
                    <div
                        class="flex ease-out"
                        :class="dragging ? 'transition-none' : 'transition-transform duration-500'"
                        :style="`transform: translateX(calc(-${active * slidePercent}% + ${dragPx}px))`"
                    >
                        <template x-for="(item, index) in items" :key="index">
                            <div
                                class="shrink-0 px-3"
                                :style="`width: ${slidePercent}%`"
                            >
                                <h3
                                    class="mb-4 text-center text-h3 text-deep-blue-500"
                                    x-text="item.title"
                                ></h3>
                                <div class="overflow-hidden aspect-square">
                                    <img
                                        :src="item.image"
                                        :alt="item.title"
                                        class="pointer-events-none size-full object-cover"
                                        loading="lazy"
                                        draggable="false"
                                    >
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-center gap-4">
                    <button
                        type="button"
                        class="inline-flex size-11 items-center justify-center rounded-full border border-deep-blue-500 text-deep-blue-500 transition-colors hover:bg-deep-blue-500 hover:text-white"
                        @click="prev()"
                        aria-label="{{ site_copy('daypass.prev') }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M15 6 9 12l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        class="inline-flex size-11 items-center justify-center rounded-full border border-deep-blue-500 text-deep-blue-500 transition-colors hover:bg-deep-blue-500 hover:text-white"
                        @click="next()"
                        aria-label="{{ site_copy('daypass.next') }}"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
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

    {{-- Co-Work --}}
    <section class="bg-beige-100 py-12 md:bg-beige-500 md:py-24">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <h2 class="text-h2 text-center text-deep-blue-500">
                {{ page_text('daypass', 'cowork') }}
            </h2>

            {{-- Mobile: imagen → texto → CTA --}}
            <div class="mt-10 md:hidden">
                <div class="overflow-hidden aspect-[3/4]">
                    <x-media-fill
                        :video="page_video('daypass', 'cowork', 'videos/cowork.mp4')"
                        :image="page_image('daypass', 'cowork', 'images/column2.png')"
                        :alt="page_text('daypass', 'alt_cowork')"
                    />
                </div>

                <div class="mt-8 text-deep-blue-500">
                    <h3 class="text-h3">
                        {{ page_text('daypass', 'cowork_title') }}
                        <span class="italic">{{ page_text('daypass', 'cowork_title_italic') }}</span>
                    </h3>
                    <div class="mt-6 space-y-1 text-b2">
                        <p>{{ page_text('daypass', 'cowork_hours') }}</p>
                        <p class="font-semibold">{{ page_text('daypass', 'cowork_price') }}</p>
                        <p>{{ page_text('daypass', 'cowork_cta') }}</p>
                    </div>
                    <p class="mt-4 text-b3">
                        {{ page_text('daypass', 'cowork_note') }}
                    </p>
                    <div class="mt-8">
                        <x-button
                            variant="blue-soft"
                            href="{{ site_whatsapp_url() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ site_copy('common.reserve') }}
                        </x-button>
                    </div>
                </div>
            </div>

            {{-- Desktop --}}
            <div class="mt-14 hidden items-center gap-12 md:grid md:grid-cols-2 lg:gap-16">
                <div class="text-deep-blue-500">
                    <h3 class="text-h3">
                        {{ page_text('daypass', 'cowork_title') }}
                        <span class="italic">{{ page_text('daypass', 'cowork_title_italic') }}</span>
                    </h3>
                    <div class="mt-6 space-y-1 text-b2">
                        <p>{{ page_text('daypass', 'cowork_hours') }}</p>
                        <p class="font-semibold">{{ page_text('daypass', 'cowork_price') }}</p>
                        <p>{{ page_text('daypass', 'cowork_cta') }}</p>
                    </div>
                    <p class="mt-4 text-b3">
                        {{ page_text('daypass', 'cowork_note') }}
                    </p>
                    <div class="mt-8">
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

                <div class="overflow-hidden aspect-square bg-beige-300">
                    <x-media-fill
                        :video="page_video('daypass', 'cowork', 'videos/cowork.mp4')"
                        :image="page_image('daypass', 'cowork', 'images/column2.png')"
                        :alt="page_text('daypass', 'alt_cowork')"
                    />
                </div>
            </div>
        </div>
    </section>
@endsection
