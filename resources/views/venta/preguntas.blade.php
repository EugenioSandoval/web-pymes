<section id="preguntas" class="scroll-mt-16 bg-white py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="{{ $titulo }} max-w-4xl text-4xl leading-[1.04] sm:text-6xl">Estamos en {{ now()->year }}. <span class="text-naranja">¿Tu negocio ya está en internet?</span></h2>
        <ul class="mt-10 grid gap-x-10 gap-y-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($negocio['preguntas'] as $item)
                <li class="border-t-2 border-tinta pt-4">
                    <p class="text-lg font-bold leading-snug">{{ $item['pregunta'] }}</p>
                    <p class="mt-1.5 leading-snug text-stone-600">{{ $item['respuesta'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
