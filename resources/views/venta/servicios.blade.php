@use('App\Support\Formato')
@php $s = $negocio['servicios']; @endphp
<section id="servicios" class="scroll-mt-16 bg-white py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="{{ $titulo }} max-w-5xl text-4xl leading-[1.04] sm:text-6xl">Elige solo lo que te sirve hoy. Suma el resto cuando crezcas.</h2>
        <div class="mt-12 grid gap-4 md:grid-cols-3">
            <div class="group relative overflow-hidden rounded-3xl bg-arena p-7 md:col-span-2 md:min-h-[19rem] md:p-9">
                <div class="md:w-[40%]">
                    <span class="grid size-12 place-items-center rounded-2xl bg-tinta text-white"><x-icono :nombre="$s[0]['icono']" class="size-6" /></span>
                    <h3 class="mt-5 font-titulo text-2xl font-bold">{{ $s[0]['titulo'] }}</h3>
                    <p class="mt-2 text-lg text-stone-600">{{ $s[0]['texto'] }}</p>
                </div>
                {{-- La web de ejemplo cambia con el rubro --}}
                <div class="mt-7 overflow-hidden rounded-t-2xl bg-white shadow-2xl shadow-tinta/20 transition duration-500 group-hover:-translate-y-2 md:absolute md:-bottom-4 md:right-0 md:mt-0 md:w-[54%] md:rounded-tr-none" aria-hidden="true">
                    <div class="flex items-center gap-1.5 border-b border-stone-200 px-4 py-3"><span class="size-2.5 rounded-full bg-stone-300"></span><span class="size-2.5 rounded-full bg-stone-300"></span><span class="size-2.5 rounded-full bg-stone-300"></span><span class="ml-3 flex-1 rounded-full bg-stone-100 px-3 py-0.5 text-xs text-stone-600">www.tunegocio.cl</span></div>
                    @foreach ($rubros as $slug => $item)
                        <div data-para="{{ $slug }}" @if ($slug !== $activo) hidden @endif>
                            <div class="relative h-56">
                                <img src="{{ Formato::foto($item['foto'], 1000) }}" alt="" loading="lazy" class="size-full object-cover" style="object-position: {{ $item['foco'] }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-tinta/95 via-tinta/40 to-transparent"></div>
                                <div class="absolute inset-x-5 bottom-8 text-white"><p class="font-titulo text-2xl font-bold">{{ $item['simulador']['negocio'] }}</p><p class="mt-2 inline-block rounded-full bg-naranja-oscuro px-4 py-1.5 text-sm font-bold">{{ $item['simulador']['accion'] }}</p></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-3xl bg-[#075E54] p-7 text-white md:row-span-2 md:p-9">
                <span class="grid size-12 place-items-center rounded-2xl bg-white text-[#075E54]"><x-icono :nombre="$s[1]['icono']" class="size-6" /></span>
                <h3 class="mt-5 font-titulo text-2xl font-bold">{{ $s[1]['titulo'] }}</h3>
                <p class="mt-2 text-lg text-white/85">{{ $s[1]['texto'] }}</p>
                <div class="mt-8 space-y-3 text-[15px]" aria-hidden="true">
                    @foreach (['Tu hora quedó confirmada para mañana a las 10:00.', 'Te esperamos hoy a las 16:00. ¿Confirmas?', 'Tu auto ya está listo para retiro.', 'Tu torta estará lista el sábado a las 11:00.'] as $mensaje)
                        <p class="revelar rounded-2xl rounded-tl-sm bg-white px-4 py-3 text-tinta">{{ $mensaje }}</p>
                    @endforeach
                </div>
            </div>
            @foreach (array_slice($s, 2) as $item)
                <div class="grid grid-cols-[auto_1fr] gap-x-4 rounded-3xl p-5 ring-1 ring-inset ring-stone-300 transition hover:bg-naranja-suave md:block md:p-7 hover:ring-naranja">
                    <x-icono :nombre="$item['icono']" class="size-8 text-naranja-oscuro" />
                    <h3 class="font-titulo text-xl font-bold md:mt-4">{{ $item['titulo'] }}</h3>
                    <p class="col-start-2 mt-1 leading-snug text-stone-600 md:mt-1.5 md:leading-relaxed">{{ $item['texto'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
