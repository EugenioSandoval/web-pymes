@use('App\Support\Formato')
<section id="antes-despues" class="scroll-mt-16 bg-arena py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="{{ $titulo }} max-w-4xl text-4xl leading-[1.04] sm:text-6xl">Del cuaderno y el teléfono a todo en un solo lugar</h2>
        @foreach ($rubros as $slug => $item)
            <div data-para="{{ $slug }}" class="mt-10 grid overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200 lg:grid-cols-[1fr_22rem]" @if ($slug !== $activo) hidden @endif>
                <div>
                    <div class="hidden grid-cols-2 md:grid">
                        <p class="px-8 pb-2 pt-7 text-lg font-bold text-stone-600">Hoy</p>
                        <p class="bg-tinta px-8 pb-2 pt-7 text-lg font-bold text-white">Con {{ $negocio['nombre'] }}</p>
                    </div>
                    @foreach ($item['antes'] as $j => $antes)
                        <div class="grid md:grid-cols-2">
                            <p class="flex items-start gap-3 px-6 pb-3 pt-6 text-lg leading-snug text-stone-600 md:px-8 md:py-6"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-stone-200 text-stone-700"><svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></span><span><span class="sr-only">Hoy: </span>{{ $antes }}</span></p>
                            <p class="flex items-start gap-3 bg-tinta px-6 py-5 text-lg font-semibold leading-snug text-white md:px-8 md:py-6"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-naranja"><x-icono nombre="check" class="size-4" /></span><span><span class="sr-only">Con {{ $negocio['nombre'] }}: </span>{{ $item['ahora'][$j] }}</span></p>
                        </div>
                    @endforeach
                </div>
                <div class="relative min-h-72 bg-tinta-2">
                    <img src="{{ Formato::foto($item['foto_tarjeta'], 700) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover" style="object-position: {{ $item['foco_tarjeta'] }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-tinta via-tinta/30 to-transparent"></div>
                    <p class="absolute inset-x-0 bottom-0 p-6 font-titulo text-2xl font-bold leading-tight text-white">{{ $item['resultado'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
