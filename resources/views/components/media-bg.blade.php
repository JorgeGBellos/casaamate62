@props([
    'video' => null,
    'image' => null,
    'alt' => '',
])

@if ($video)
    <video
        {{ $attributes->class(['absolute inset-0 size-full object-cover']) }}
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        @if ($image) poster="{{ $image }}" @endif
        aria-hidden="true"
    >
        <source src="{{ $video }}" type="video/mp4">
    </video>
@elseif ($image)
    <img
        src="{{ $image }}"
        alt="{{ $alt }}"
        {{ $attributes->class(['absolute inset-0 size-full object-cover']) }}
        @if ($alt === '') aria-hidden="true" @endif
    >
@endif
