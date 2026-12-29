@props([
    'video' => null,
    'image' => null,
    'alt' => '',
])

@if ($video)
    <video
        {{ $attributes->class(['size-full object-cover']) }}
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        @if ($image) poster="{{ $image }}" @endif
        @if ($alt !== '') aria-label="{{ $alt }}" @else aria-hidden="true" @endif
    >
        <source src="{{ $video }}" type="video/mp4">
    </video>
@elseif ($image)
    <img
        src="{{ $image }}"
        alt="{{ $alt }}"
        {{ $attributes->class(['size-full object-cover']) }}
        loading="lazy"
    >
@endif
