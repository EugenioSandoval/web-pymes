<section id="preguntas" class="scroll-mt-16 bg-white py-16 lg:py-24">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 lg:grid-cols-[1fr_1.15fr] lg:gap-20">
        <div class="lg:sticky lg:top-28 lg:self-start">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Estamos en {{ now()->year }}. <span class="text-naranja">¿Tu negocio ya está en internet?</span></h2>
            <p class="mt-5 max-w-md text-lg text-stone-600">Si respondes “sí” a alguna de estas preguntas, estás dejando ventas en la mesa.</p>
            <a href="#contacto" class="group mt-7 inline-flex items-center gap-2 rounded-full bg-tinta px-7 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:bg-tinta-2">Quiero resolverlo <x-icono nombre="flecha" class="size-5 transition group-hover:translate-x-1" /></a>
        </div>
        <ul>
            @foreach ($negocio['preguntas'] as $item)
                <li class="revelar grid grid-cols-[auto_1fr] gap-x-5 border-t border-stone-300 py-6 last:border-b">
                    <span class="grid size-12 place-items-center rounded-2xl bg-naranja-suave text-naranja-oscuro"><x-icono :nombre="$item['icono']" class="size-6" /></span>
                    <div>
                        <p class="text-xl font-bold leading-snug">{{ $item['pregunta'] }}</p>
                        <p class="mt-1.5 text-lg leading-snug text-stone-600">{{ $item['respuesta'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
