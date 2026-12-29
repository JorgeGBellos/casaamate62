@props([
    'label',
    'name',
    'type' => 'text',
    'placeholder' => '',
    'rows' => 5,
])

@php
    $inputClasses = 'mt-2 w-full rounded border border-blue-300 bg-beige-100 px-4 py-3 text-b3 text-deep-blue-500 placeholder:text-black-300 outline-none transition-colors focus:border-blue-500';
@endphp

<div {{ $attributes }}>
    <label for="{{ $name }}" class="text-b3 text-deep-blue-500">{{ $label }}</label>

    @if ($type === 'select')
        <select
            id="{{ $name }}"
            name="{{ $name }}"
            class="{{ $inputClasses }} appearance-none bg-[length:1rem] bg-[right_1rem_center] bg-no-repeat pr-10"
            style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 16 16%22%3E%3Cpath stroke=%22%23002B6F%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m4 6 4 4 4-4%22/%3E%3C/svg%3E')"
        >
            {{ $slot }}
        </select>
    @elseif ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            class="{{ $inputClasses }} resize-y min-h-[8rem]"
        >{{ old($name) }}</textarea>
    @else
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name) }}"
            placeholder="{{ $placeholder }}"
            class="{{ $inputClasses }}"
        >
    @endif

    @error($name)
        <p class="mt-1 text-b3 text-teal-500">{{ $message }}</p>
    @enderror
</div>
