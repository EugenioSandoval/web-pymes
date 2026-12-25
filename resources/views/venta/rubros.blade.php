@use('App\Support\Formato')
<section id="rubros" class="scroll-mt-16 overflow-hidden bg-tinta py-16 text-white lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid items-end gap-4 lg:grid-cols-[1.4fr_1fr] lg:gap-10">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Hecho a la medida de tu rubro</h2>
            <p class="text-lg text-white/75">Cada sistema se arma según cómo trabaja tu negocio. Elige el tuyo y pruébalo.</p>
        </div>
        @foreach (array_chunk($rubros, 5, true) as $fila)
            <div class="tira -mx-4 {{ $loop->first ? 'mt-10' : 'mt-2 lg:mt-3' }} flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-2 lg:pb-0 lg:mx-0 lg:h-[23rem] lg:overflow-visible lg:px-0">
                @foreach ($fila as $slug => $item)
                    <a href="{{ route('inicio', ['rubro' => $slug]) }}#simulador" data-elegir="{{ $slug }}" data-ir="#simulador" @class(['rubro group relative h-80 w-[78vw] max-w-80 shrink-0 snap-center overflow-hidden rounded-2xl bg-tinta-2 lg:h-full lg:w-auto lg:max-w-none lg:shrink', 'abierta' => $loop->first])>
                        <img src="{{ Formato::foto($item['foto_tarjeta'], 900) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover" style="object-position: {{ $item['foco_tarjeta'] }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-tinta via-tinta/15 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 lg:p-4 xl:p-5">
                            <span class="grid size-10 place-items-center rounded-xl bg-naranja"><x-icono :nombre="$item['icono']" class="size-5" /></span>
                            <p class="mt-3 font-titulo text-2xl lg:text-xl xl:text-2xl font-bold leading-tight">{{ $item['corto'] }}</p>
                            <div class="rubro-detalle">
                                <p class="pt-1.5 leading-snug text-white/85 lg:w-72">{{ $item['detalle'] }}</p>
                                <p class="flex items-center gap-1.5 pt-3 font-bold text-orange-300">Probar este ejemplo <x-icono nombre="flecha" class="size-4" /></p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endforeach
        <p class="mt-8 text-lg text-white/75">¿Tu rubro no está? <a href="#contacto" class="font-bold text-orange-300 underline underline-offset-4 hover:text-white">Cuéntanos cómo trabajas</a></p>
    </div>
</section>
