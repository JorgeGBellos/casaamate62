@extends('layouts.app')

@section('content')
    <main class="flex min-h-[calc(100vh-95px)] flex-col items-center justify-center bg-beige-100 px-6 py-16">
        <img
            src="{{ asset('images/62icon.svg') }}"
            alt=""
            class="size-10"
            width="40"
            height="40"
            aria-hidden="true"
        >

        <h1 class="mt-8 text-center text-h1 text-deep-blue-500">
            {{ site_copy('gracias.title') }}
        </h1>

        <p class="mt-3 max-w-md text-center text-b3 text-deep-blue-500">
            {{ site_copy('gracias.body') }}
        </p>

        <div class="mt-10 w-full max-w-xs md:w-auto">
            <x-button variant="beige-strong" href="{{ route('home') }}">
                {{ site_copy('common.back_home') }}
            </x-button>
        </div>
    </main>
@endsection
