@props([
    'action' => null,
])

@php
    $cellBase = 'relative min-h-14 min-w-0 flex-1 items-center justify-center px-2 py-4 sm:px-3';
    $cell = $cellBase.' flex';
    $cellDesktop = $cellBase.' hidden md:flex';
    $cellText = 'flex items-center gap-1.5 text-[11px] leading-none sm:text-btn-sm md:gap-2 md:text-btn-md';
    $months = array_values(__('site.months'));
    $bookingBase = cloudbeds_url();
    $bookingCurrency = config('site.cloudbeds.currency', 'mxn');
@endphp

<div
    x-data="{
        open: null,
        month: {{ now()->month - 1 }},
        year: {{ now()->year }},
        checkIn: null,
        checkOut: null,
        guests: 2,
        promoCode: '',
        bookingBase: @js($bookingBase),
        currency: @js($bookingCurrency),
        months: @js($months),
        labels: {
            checkIn: @js(site_copy('booking.check_in')),
            checkOut: @js(site_copy('booking.check_out')),
            guests: @js(site_copy('booking.guests')),
            guest: @js(site_copy('booking.guest')),
            guestsPlural: @js(site_copy('booking.guests_plural')),
            addCode: @js(site_copy('booking.add_code')),
        },
        get days() {
            const total = new Date(this.year, this.month + 1, 0).getDate();
            return Array.from({ length: total }, (_, i) => i + 1);
        },
        get monthLabel() {
            return `${this.months[this.month]} ${this.year}`;
        },
        iso(day) {
            return `${this.year}-${String(this.month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        },
        toggle(which) {
            this.open = this.open === which ? null : which;
        },
        prevMonth() {
            this.month === 0 ? (this.month = 11, this.year--) : this.month--;
        },
        nextMonth() {
            this.month === 11 ? (this.month = 0, this.year++) : this.month++;
        },
        select(day) {
            const value = this.iso(day);

            if (this.open === 'out' && this.checkIn && value > this.checkIn) {
                this.checkOut = value;
                this.open = null;

                if (window.matchMedia('(max-width: 767px)').matches) {
                    this.submit();
                }

                return;
            }

            this.checkIn = value;
            this.checkOut = null;
            this.open = 'out';
        },
        isSelected(day) {
            const value = this.iso(day);
            return value === this.checkIn || value === this.checkOut;
        },
        inRange(day) {
            const value = this.iso(day);
            return this.checkIn && this.checkOut && value > this.checkIn && value < this.checkOut;
        },
        label(value, fallback) {
            if (! value) return fallback;
            const [, month, day] = value.split('-');
            return `${Number(day)} ${this.months[Number(month) - 1].slice(0, 3)}`;
        },
        get guestsLabel() {
            return `${this.guests} ${this.guests === 1 ? this.labels.guest : this.labels.guestsPlural}`;
        },
        selectGuests(value) {
            this.guests = value;
            this.open = null;
        },
        buildUrl() {
            const url = new URL(this.bookingBase);
            url.searchParams.set('currency', this.currency);

            if (this.checkIn) url.searchParams.set('checkin', this.checkIn);
            if (this.checkOut) url.searchParams.set('checkout', this.checkOut);
            if (this.guests) url.searchParams.set('adults', String(this.guests));

            const promo = (this.promoCode || '').trim();
            if (promo) url.searchParams.set('promo', promo);

            return url.toString();
        },
        submit() {
            if (! this.checkIn || ! this.checkOut) {
                this.open = this.checkIn ? 'out' : 'in';
                return;
            }

            window.open(this.buildUrl(), '_blank', 'noopener,noreferrer');
        },
    }"
    @keydown.escape.window="open = null"
    @click.outside="open = null"
    {{ $attributes->class(['relative w-full']) }}
>
    <div
        x-show="open === 'in' || open === 'out'"
        x-transition.opacity.duration.150ms
        x-cloak
        class="absolute bottom-full z-30 mb-4 w-[285px] rounded-[28px] bg-blue-100 p-6 text-deep-blue-500 shadow-lg"
        :class="open === 'out' ? 'left-[18%]' : 'left-0'"
    >
        <div class="flex items-center justify-between">
            <button
                type="button"
                class="flex size-6 items-center justify-center rounded-full transition-colors hover:bg-blue-300"
                @click="prevMonth()"
                aria-label="{{ site_copy('booking.prev_month') }}"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M15 6 9 12l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <p class="text-b2 font-medium" x-text="monthLabel"></p>

            <button
                type="button"
                class="flex size-6 items-center justify-center rounded-full transition-colors hover:bg-blue-300"
                @click="nextMonth()"
                aria-label="{{ site_copy('booking.next_month') }}"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="mt-5 grid grid-cols-6 gap-y-2">
            <template x-for="day in days" :key="day">
                <button
                    type="button"
                    class="mx-auto flex size-7 items-center justify-center rounded-full text-b3 transition-colors"
                    :class="isSelected(day)
                        ? 'bg-deep-blue-500 text-white'
                        : (inRange(day) ? 'bg-blue-300' : 'hover:bg-blue-300')"
                    @click="select(day)"
                    x-text="day"
                ></button>
            </template>
        </div>
    </div>

    <div
        x-show="open === 'guests'"
        x-transition.opacity.duration.150ms
        x-cloak
        class="absolute bottom-full left-1/2 z-30 mb-4 w-[240px] -translate-x-1/2 rounded-[28px] bg-blue-100 p-6 text-deep-blue-500 shadow-lg md:left-[40%] md:translate-x-0"
    >
        <p class="text-center text-b2 font-medium" x-text="labels.guests"></p>

        <div class="mt-5 grid grid-cols-4 gap-2">
            @foreach (range(1, 8) as $n)
                <button
                    type="button"
                    class="mx-auto flex size-9 items-center justify-center rounded-full text-b3 transition-colors"
                    :class="guests === {{ $n }} ? 'bg-deep-blue-500 text-white' : 'hover:bg-blue-300'"
                    @click="selectGuests({{ $n }})"
                >
                    {{ $n }}
                </button>
            @endforeach
        </div>
    </div>

    <form
        action="{{ $action ?? $bookingBase }}"
        method="GET"
        target="_blank"
        rel="noopener noreferrer"
        class="flex w-full flex-row items-stretch overflow-hidden rounded-full border-2 border-white bg-deep-blue-500 shadow-lg"
        @submit.prevent="submit()"
    >
        <input type="hidden" name="currency" :value="currency">
        <input type="hidden" name="checkin" :value="checkIn">
        <input type="hidden" name="checkout" :value="checkOut">
        <input type="hidden" name="adults" :value="guests">
        <input type="hidden" name="promo" :value="promoCode">

        <button
            type="button"
            class="{{ $cell }} text-white transition-colors hover:bg-deep-blue-300"
            :class="open === 'in' && 'bg-deep-blue-300'"
            @click="toggle('in')"
        >
            <span class="{{ $cellText }}">
                <span x-text="label(checkIn, labels.checkIn)"></span>
                <svg class="size-3 shrink-0 md:size-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </button>

        <button
            type="button"
            class="{{ $cell }} text-white transition-colors hover:bg-deep-blue-300"
            :class="open === 'out' && 'bg-deep-blue-300'"
            @click="toggle('out')"
        >
            <span class="{{ $cellText }}">
                <span x-text="label(checkOut, labels.checkOut)"></span>
                <svg class="size-3 shrink-0 md:size-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </button>

        <button
            type="button"
            class="{{ $cellDesktop }} text-white transition-colors hover:bg-deep-blue-300"
            :class="open === 'guests' && 'bg-deep-blue-300'"
            @click="toggle('guests')"
        >
            <span class="{{ $cellText }}">
                <span x-text="guests ? guestsLabel : labels.guests"></span>
                <svg class="size-3 shrink-0 md:size-3.5" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </button>

        <label class="{{ $cellDesktop }} cursor-text text-white transition-colors hover:bg-deep-blue-300">
            <span
                class="pointer-events-none text-[11px] leading-none sm:text-btn-sm md:text-btn-md"
                x-show="! promoCode"
                x-text="labels.addCode"
            ></span>
            <span
                class="pointer-events-none text-[11px] leading-none sm:text-btn-sm md:text-btn-md"
                x-show="promoCode"
                x-text="promoCode"
                x-cloak
            ></span>
            <input
                type="text"
                x-model="promoCode"
                class="absolute inset-0 cursor-text bg-transparent px-2 text-center text-[11px] text-white opacity-0 outline-none focus:bg-deep-blue-500 focus:opacity-100 sm:text-btn-sm md:text-btn-md"
                :placeholder="labels.addCode"
                :aria-label="labels.addCode"
                autocomplete="off"
            >
        </label>

        <button
            type="submit"
            class="{{ $cellDesktop }} bg-blue-100 text-[11px] leading-none text-deep-blue-500 transition-colors hover:bg-blue-300 sm:text-btn-sm md:text-btn-md"
        >
            {{ site_copy('common.reserve') }}
        </button>
    </form>
</div>
