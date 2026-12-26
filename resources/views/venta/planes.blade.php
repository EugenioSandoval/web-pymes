{{-- Proceso --}}
<section id="proceso" class="scroll-mt-16 bg-arena pt-16 lg:pt-24">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">De la idea a tu web funcionando</h2>
        <ol class="mt-10 grid gap-5 md:mt-12 md:grid-cols-4 md:gap-6">
            @foreach ($negocio['proceso'] as $i => $paso)
                <li class="revelar grid grid-cols-[2.5rem_1fr] border-t-4 border-naranja pt-4 md:block md:pt-5">
                    <p class="{{ $titulo }} row-span-2 text-4xl text-naranja md:text-5xl">{{ $i + 1 }}</p>
                    <h3 class="font-titulo text-xl font-bold md:mt-3">{{ $paso['titulo'] }}</h3>
                    <p class="col-start-2 mt-1 text-stone-600 md:mt-1.5">{{ $paso['texto'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Planes --}}
<section id="planes" class="scroll-mt-16 bg-arena py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Precios claros desde el primer día</h2>
        <p class="mt-4 max-w-2xl text-lg text-stone-600">Planes con un valor inicial y una mensualidad con todo incluido. Parte simple y crece cuando lo necesites.</p>
        <div class="mt-14 grid items-center gap-6 lg:grid-cols-3">
            @foreach ($negocio['paquetes'] as $plan)
                <div @class(['relative flex flex-col rounded-3xl p-7 sm:p-8', 'bg-tinta text-white shadow-2xl shadow-tinta/40 lg:py-12' => $plan['destacado'], 'bg-white ring-1 ring-stone-200' => ! $plan['destacado']])>
                    @if ($plan['destacado'])<p class="absolute -top-4 left-7 rounded-full bg-naranja-oscuro px-4 py-1.5 text-sm font-bold text-white">Recomendado</p>@endif
                    <h3 class="font-titulo text-2xl font-bold">{{ $plan['nombre'] }}</h3>
                    <p @class(['mt-1.5', 'text-white/75' => $plan['destacado'], 'text-stone-600' => ! $plan['destacado']])>{{ $plan['para'] }}</p>
                    <p class="mt-6"><span class="text-sm">desde</span> <span class="{{ $titulo }} text-[2rem] tabular-nums min-[380px]:text-[2.5rem] sm:text-5xl lg:text-4xl xl:text-[2.75rem]">{{ $clp($plan['desde']) }}</span></p>
                    <p class="mt-1 text-lg font-semibold">y {{ $clp($plan['mensual']) }} al mes</p>
                    <ul class="mt-6 flex-1 space-y-3">
                        @foreach ($plan['incluye'] as $item)
                            <li class="flex gap-2.5"><x-icono nombre="check" @class(['mt-0.5 size-5 shrink-0', 'text-orange-300' => $plan['destacado'], 'text-naranja-oscuro' => ! $plan['destacado']]) stroke-width="2.5" />{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="#contacto" data-plan="{{ $plan['nombre'] }}" @class(['mt-8 rounded-full px-4 py-4 text-center font-bold transition', 'bg-naranja-oscuro text-white hover:bg-white hover:text-tinta' => $plan['destacado'], 'ring-2 ring-tinta hover:bg-tinta hover:text-white' => ! $plan['destacado']])>Cotizar este plan</a>
                </div>
            @endforeach
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_1.6fr]">
            <div>
                <p class="text-xl font-bold">La mensualidad incluye</p>
                <p class="mt-2 text-stone-600">Valores en pesos chilenos, más IVA. Contrato de mantención mínimo de 12 meses.</p>
            </div>
            <ul class="grid gap-x-8 gap-y-3 sm:grid-cols-2">
                @foreach ($negocio['mensualidad'] as $item)
                    <li class="flex gap-2.5 border-b border-stone-300 pb-3"><x-icono nombre="check" class="mt-0.5 size-5 shrink-0 text-naranja-oscuro" stroke-width="2.5" />{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <div class="mt-12 grid grid-cols-2 gap-x-6 gap-y-6 lg:grid-cols-4">
            @foreach ($negocio['garantias'] as $g)
                <div>
                    <x-icono :nombre="$g['icono']" class="size-8 text-naranja-oscuro" />
                    <p class="mt-2 text-lg font-bold">{{ $g['titulo'] }}</p>
                    <p class="text-stone-600">{{ $g['texto'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
