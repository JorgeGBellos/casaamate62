@php
    /** @var \Illuminate\Support\Collection $pages */
@endphp

<div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#cfe8ff] md:p-8">
    <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
        <div>
            <h3 class="font-serif text-2xl font-normal text-[#002b6f]">
                Contenido publicado
            </h3>
            <p class="mt-1 text-sm text-[#002b6f]/70">
                {{ $totalCount }} secciones conectadas al sitio público
            </p>
        </div>

        <div class="flex gap-4 text-sm text-[#002b6f]">
            <a
                href="{{ route('filament.admin.resources.contact-inquiries.index') }}"
                class="rounded-xl bg-[#fffaf0] px-4 py-2 ring-1 ring-[#ffebc8] transition hover:bg-[#cfe8ff]/50"
            >
                <span class="block text-[10px] uppercase tracking-wider text-[#002b6f]/60">Contactos nuevos</span>
                <span class="text-lg font-medium">{{ $contacts }}</span>
            </a>
            <a
                href="{{ route('filament.admin.resources.volunteer-inquiries.index') }}"
                class="rounded-xl bg-[#fffaf0] px-4 py-2 ring-1 ring-[#ffebc8] transition hover:bg-[#cfe8ff]/50"
            >
                <span class="block text-[10px] uppercase tracking-wider text-[#002b6f]/60">Voluntarios nuevos</span>
                <span class="text-lg font-medium">{{ $volunteers }}</span>
            </a>
        </div>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($pages as $page)
            @php
                $slug = $page->page;
                $label = $pageLabels[$slug] ?? ucfirst($slug);
                $route = $pageRoutes[$slug] ?? null;
                $href = $route ? route('filament.admin.pages.'.$route) : null;
            @endphp

            <a
                @if ($href) href="{{ $href }}" @endif
                class="group flex items-center justify-between rounded-xl border border-[#cfe8ff] bg-[#fffaf0] px-4 py-3 transition hover:border-[#0299b3] hover:bg-[#cfe8ff]/40"
            >
                <div>
                    <p class="text-sm font-medium text-[#002b6f]">{{ $label }}</p>
                    <p class="mt-0.5 text-xs text-[#002b6f]/50">
                        {{ $page->updated_at?->timezone(config('app.timezone'))->format('d/m/Y H:i') ?? 'Sin editar' }}
                    </p>
                </div>
                <span class="size-2.5 rounded-full bg-[#0299b3]" aria-hidden="true"></span>
            </a>
        @endforeach
    </div>
</div>
