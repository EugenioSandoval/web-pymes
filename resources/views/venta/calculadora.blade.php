@use('App\Support\Formato')
{{-- Calculadora: cuánto se pierde al mes con los números del propio cliente. --}}
@php
    $planReservas = collect($negocio['paquetes'])->firstWhere('destacado', true);
    $mensualConIva = (int) round($planReservas['mensual'] * 1.19);
@endphp
<section id="calculadora" class="scroll-mt-16 bg-naranja py-16 lg:py-24" data-mensual="{{ $mensualConIva }}">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 lg:grid-cols-[1fr_1.1fr] lg:gap-16">
        <div class="text-white">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">¿Cuánto se te escapa cada mes?</h2>
            <p class="mt-4 max-w-md text-xl font-semibold leading-snug">Mueve las barras con tus propios números y saca la cuenta.</p>
        </div>
        @foreach ($rubros as $slug => $item)
            @php
                $p = $item['perdida'];
                $veces = empty($p['mensual']) ? 4 : 1;
                $faltan = (int) ceil($mensualConIva / $p['valor']);
            @endphp
            <form data-para="{{ $slug }}" data-calculadora data-veces="{{ $veces }}" data-uno="{{ $p['unidad'][0] }}" data-varios="{{ $p['unidad'][1] }}" class="rounded-3xl bg-white p-6 shadow-2xl shadow-tinta/30 sm:p-9" onsubmit="return false" @if ($slug !== $activo) hidden @endif>
                <label class="block">
                    <span class="flex items-end justify-between gap-4 font-semibold"><span>{{ $p['pregunta'] }}</span><output class="font-titulo text-3xl font-extrabold leading-none tabular-nums" data-sale="cantidad">{{ $p['cantidad'] }}</output></span>
                    <input type="range" name="cantidad" min="1" max="{{ $p['max'] }}" value="{{ $p['cantidad'] }}" class="barra mt-3 w-full">
                </label>
                <label class="mt-6 block">
                    <span class="flex items-end justify-between gap-4 font-semibold"><span>{{ $p['pregunta_valor'] }}</span><output class="font-titulo text-3xl font-extrabold leading-none tabular-nums" data-sale="valor">{{ $clp($p['valor']) }}</output></span>
                    <input type="range" name="valor" min="{{ $p['paso'] }}" max="{{ $p['valor_max'] }}" step="{{ $p['paso'] }}" value="{{ $p['valor'] }}" class="barra mt-3 w-full">
                </label>
                <div class="mt-8 border-t-2 border-dashed border-stone-300 pt-6">
                    <p class="font-semibold text-stone-600">Dejas de recibir cerca de</p>
                    <p class="{{ $titulo }} text-4xl tabular-nums text-naranja-oscuro min-[380px]:text-5xl sm:text-6xl xl:text-7xl" data-sale="resultado">{{ $clp($p['cantidad'] * $p['valor'] * $veces) }}</p>
                    <p class="font-semibold text-stone-600">al mes</p>
                    <p class="mt-4 text-lg leading-snug">Con recuperar <strong data-sale="faltan">{{ $faltan }} {{ $faltan === 1 ? $p['unidad'][0] : $p['unidad'][1] }}</strong> al mes ya cubres la mensualidad del plan con reservas.</p>
                    <p class="mt-3 text-sm text-stone-600">Cálculo simple con tus números{{ $veces === 4 ? ', en un mes de 4 semanas' : '' }}. Mensualidad de {{ $clp($planReservas['mensual']) }} más IVA; no incluye el valor inicial.</p>
                </div>
            </form>
        @endforeach
    </div>
</section>
