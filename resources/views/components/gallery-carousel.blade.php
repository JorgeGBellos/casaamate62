@props([
    'items' => [],
])

@php
    $items = array_values($items);
    $count = count($items);
@endphp

@if ($count > 0)
    <div
        {{ $attributes->class(['w-full']) }}
        x-data="{
            index: 0,
            count: {{ $count }},
            dragging: false,
            startX: 0,
            scrollStart: 0,
            moved: false,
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
                this.moved = false;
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
                const dx = e.clientX - this.startX;
                if (Math.abs(dx) > 4) this.moved = true;
                track.scrollLeft = this.scrollStart - dx;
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
        <div class="relative">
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
                @foreach ($items as $i => $item)
                    <div class="w-[88%] shrink-0 snap-start select-none">
                        <div class="overflow-hidden aspect-[360/420]">
                            <img
                                src="{{ $item['image'] }}"
                                alt="{{ $item['alt'] ?? 'Casa Amate 62' }}"
                                class="pointer-events-none size-full object-cover"
                                draggable="false"
                                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                            >
                        </div>
                    </div>
                @endforeach
            </div>

            <button
                type="button"
                class="absolute left-1 top-1/2 z-10 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-beige-100/95 text-deep-blue-500 shadow-md transition-opacity hover:opacity-80"
                @click="go(index - 1)"
                aria-label="{{ site_copy('daypass.prev') }}"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M15 6 9 12l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <button
                type="button"
                class="absolute right-1 top-1/2 z-10 flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-beige-100/95 text-deep-blue-500 shadow-md transition-opacity hover:opacity-80"
                @click="go(index + 1)"
                aria-label="{{ site_copy('daypass.next') }}"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <p class="mt-5 text-center text-b3 text-deep-blue-500" x-text="`${index + 1}/${count}`"></p>
    </div>
@endif
