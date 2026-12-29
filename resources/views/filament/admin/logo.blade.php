@props([
    'height' => '1.75rem',
])

<div {{ $attributes->class(['flex items-center gap-3']) }}>
    <img
        src="{{ asset('images/logo-azul.svg') }}"
        alt="Casa Amate 62"
        style="height: {{ $height }}; width: auto;"
        class="block"
    >
    <span class="hidden text-[10px] font-medium uppercase tracking-[0.16em] text-[#002b6f]/70 sm:inline">
        Admin
    </span>
</div>
