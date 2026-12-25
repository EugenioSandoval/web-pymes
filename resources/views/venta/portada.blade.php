@use('App\Support\Formato')
@php $r = $rubros[$activo]; @endphp
{{-- Portada: foto a sangre del rubro, título que cambia y tira para elegir rubro. --}}
<section id="portada" class="relative isolate overflow-hidden bg-tinta text-white" aria-label="Software a medida por rubro">
    @foreach ($rubros as $slug => $item)<template data-textos="{{ $slug }}"><b>{{ $item['palabra'] }}</b><i>{{ $item['gancho'] }}</i></template>@endforeach
    {{-- Fotos --}}
    <div class="relative h-[19rem] overflow-hidden sm:h-[26rem] lg:absolute lg:bottom-28 lg:right-0 lg:top-0 lg:h-auto lg:w-[64%]">
        @foreach ($rubros as $slug => $item)
            <img data-foto="{{ $slug }}" alt="{{ $item['alt'] }}"
                @if ($slug === $activo) src="{{ Formato::foto($item['foto'], 1600) }}" fetchpriority="high" @else data-src="{{ Formato::foto($item['foto'], 1600) }}" aria-hidden="true" @endif
                @class(['foto-portada absolute inset-0 size-full object-cover', 'activa' => $slug === $activo])
                style="object-position: {{ $item['foco'] }}">
        @endforeach
        <div class="absolute inset-0 bg-gradient-to-t from-tinta via-tinta/10 to-transparent lg:hidden"></div>
        <div class="absolute inset-0 hidden bg-gradient-to-r from-tinta via-tinta/35 via-20% to-transparent to-45% lg:block"></div>
        <div class="absolute inset-x-0 bottom-0 hidden h-2/5 bg-gradient-to-t from-tinta via-tinta/30 to-transparent lg:block"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4">
        <div class="grid lg:min-h-[37rem] lg:grid-cols-[1.08fr_1fr] lg:gap-10">
            <div class="relative -mt-14 flex flex-col justify-center gap-5 pb-8 lg:mt-0 lg:gap-6 lg:py-14">
                <h1 class="font-titulo text-[1.9rem] min-[380px]:text-[2.5rem] font-extrabold leading-[1.02] tracking-tight sm:text-6xl lg:text-5xl xl:text-7xl">
                    Software a medida para
                    <span class="mt-2 flex min-h-[1.25em] items-center">
                        <span @class(['palabra inline-block rounded-2xl bg-naranja px-3.5 pb-2 pt-0.5 shadow-2xl shadow-black/30 sm:px-5', 'larga' => mb_strlen($r['palabra']) > 18]) data-portada="palabra">{{ $r['palabra'] }}</span>
                    </span>
                </h1>
                <p class="min-h-[3.45rem] max-w-lg text-xl font-semibold leading-snug sm:text-2xl lg:min-h-[4.2rem]" data-portada="gancho">{{ $r['gancho'] }}</p>
                <p class="max-w-lg leading-relaxed text-white/75 sm:text-lg">Una web que vende y recibe reservas a toda hora, y un panel privado para ordenar clientes, equipo, agenda y cotizaciones.</p>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <a href="#simulador" class="group inline-flex items-center gap-2 rounded-full bg-white px-4 py-3.5 text-[15px] font-bold text-tinta sm:py-4 sm:text-base shadow-xl shadow-black/20 transition hover:-translate-y-0.5 sm:px-7">Pruébalo con tu rubro <x-icono nombre="flecha" class="size-5 transition group-hover:translate-x-1" /></a>
                    <a href="#contacto" class="inline-flex items-center rounded-full px-4 py-3.5 text-[15px] font-bold ring-2 sm:py-4 sm:text-base ring-white/40 transition hover:bg-white/10 hover:ring-white sm:px-7">Cotiza gratis</a>
                </div>
            </div>

            {{-- Funciones y panel en movimiento, siempre en la parte baja para no tapar rostros --}}
            <div class="relative hidden items-end justify-end gap-4 pb-4 lg:flex" aria-hidden="true">
                @foreach ($rubros as $slug => $item)
                    <div data-panel="{{ $slug }}" class="flex w-full items-end justify-end gap-4" @if ($slug !== $activo) hidden @endif>
                        <ul class="flex flex-col items-end gap-2.5">
                            @foreach ($item['funciones'] as $j => [$icono, $texto])
                                <li class="entra flex items-center gap-2.5 rounded-full bg-tinta/80 py-2 pl-2 pr-4 text-[15px] font-semibold ring-1 ring-white/25 backdrop-blur-md" style="animation-delay: {{ 150 + $j * 130 }}ms">
                                    <span class="grid size-8 place-items-center rounded-full bg-naranja"><x-icono :nombre="$icono" class="size-4.5" /></span>{{ $texto }}
                                </li>
                            @endforeach
                        </ul>
                        <div class="entra w-80 shrink-0 rounded-2xl bg-white p-4 text-tinta shadow-2xl shadow-black/40" style="animation-delay: 450ms">
                            <p class="flex items-center justify-between text-sm font-bold"><span class="flex items-center gap-2"><x-logo class="size-5" />{{ $item['simulador']['panel'] }}</span><span class="latido size-2.5 rounded-full bg-emerald-500"></span></p>
                            <div class="mt-3 space-y-1.5 text-[13px]">
                                <div class="fila-nueva flex items-center justify-between gap-2 rounded-lg bg-emerald-50 px-3 py-2 font-semibold text-emerald-900"><span class="truncate">{{ $item['simulador']['servicios'][0][0] }}</span><span class="shrink-0">{{ $item['simulador']['horas'][1] }}</span></div>
                                @foreach (array_slice($item['simulador']['filas'], 0, 1) as [$hora, $texto])
                                    <div class="flex items-center justify-between gap-2 rounded-lg bg-stone-100 px-3 py-2"><span class="truncate">{{ $texto }}</span><span class="shrink-0 text-stone-600">{{ $hora }}</span></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tira de rubros --}}
        <div class="relative pb-8">
            <div class="mb-3 flex items-center justify-between gap-4">
                <p class="font-semibold text-white/80">Toca tu rubro y la página se adapta</p>
                <button type="button" id="pausa" class="grid size-10 place-items-center rounded-full text-white ring-1 ring-white/30 hover:bg-white/10" aria-label="Pausar el cambio de rubros" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="size-4" aria-hidden="true"><path class="icono-pausa" d="M7 5h4v14H7zM13 5h4v14h-4z"/><path class="icono-sigue" d="M8 5v14l11-7z"/></svg>
                </button>
            </div>
            <div class="tira relative -mx-4 flex snap-x gap-2.5 overflow-x-auto px-4 pb-2 lg:mx-0 lg:grid lg:grid-cols-10 lg:overflow-visible lg:px-0">
                @foreach ($rubros as $slug => $item)
                    <button type="button" data-elegir="{{ $slug }}" aria-pressed="{{ $slug === $activo ? 'true' : 'false' }}" class="miniatura group relative h-24 w-28 shrink-0 snap-start overflow-hidden rounded-xl bg-tinta-2 text-left lg:w-auto">
                        <img src="{{ Formato::foto($item['foto_tarjeta'], 400) }}" alt="" class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-110" style="object-position: {{ $item['foco_tarjeta'] }}">
                        <span class="absolute inset-0 bg-gradient-to-t from-tinta via-tinta/40 to-tinta/10"></span>
                        <span class="absolute inset-x-2.5 bottom-2 text-sm lg:inset-x-2 lg:text-xs xl:inset-x-2.5 xl:text-sm font-bold leading-tight">{{ $item['corto'] }}</span>
                        <span class="avance absolute inset-x-0 top-0 h-1 origin-left bg-naranja"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
