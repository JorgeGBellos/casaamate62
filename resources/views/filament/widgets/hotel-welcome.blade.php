<div class="relative overflow-hidden rounded-2xl bg-[#002b6f] px-6 py-8 text-white shadow-sm md:px-8 md:py-10">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_#76bcff55,_transparent_55%)]"></div>
    <div class="pointer-events-none absolute -right-8 -top-8 size-40 rounded-full bg-[#0299b3]/30 blur-2xl"></div>

    <div class="relative flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <p class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#abd6ff]">
                Casa Amate 62 · Mérida
            </p>
            <h2 class="mt-3 font-serif text-3xl font-normal tracking-tight md:text-4xl">
                Panel de contenido
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-[#cfe8ff] md:text-base">
                Gestiona textos e imágenes de cada página. El admin ya está conectado con el contenido actual del sitio.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-3">
            <img
                src="{{ asset('images/62icon.svg') }}"
                alt=""
                class="size-10 brightness-0 invert"
                aria-hidden="true"
            >
            <a
                href="{{ url('/') }}"
                target="_blank"
                class="inline-flex items-center rounded-full bg-[#cfe8ff] px-5 py-2.5 text-sm font-medium text-[#002b6f] transition hover:bg-[#abd6ff]"
            >
                Ver sitio
            </a>
        </div>
    </div>
</div>
