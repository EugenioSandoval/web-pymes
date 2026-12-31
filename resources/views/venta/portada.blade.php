@use('App\Support\Formato')
@php $r = $rubros[$activo]; @endphp
{{-- Portada: foto a sangre del rubro, título que cambia y tira para elegir rubro. --}}
<section id="portada" class="relative isolate overflow-hidden bg-tinta text-white" aria-label="Software a medida por rubro">
    @foreach ($rubros as $slug => $item)<template data-textos="{{ $slug }}"><b>{{ $item['palabra'] }}</b><i>{{ $item['gancho'] }}</i></template>@endforeach
    {{-- Fotos --}}
    <div class="relative h-[19rem] overflow-hidden sm:h-[26rem] lg:absolute lg:bottom-28 lg:right-0 lg:top-0 lg:h-auto lg:w-[64%]">
        @foreach ($rubros as $slug => $item)
            <div data-foto="{{ $slug }}" @class(['foto-portada absolute inset-0', 'activa' => $slug === $activo, 'dividida' => isset($item['foto_fondo'])]) @if ($slug !== $activo) aria-hidden="true" @endif>
                {{-- Con 'foto_fondo' la portada se divide en diagonal: la principal va adelante y esa otra más atrás. --}}
                @foreach (array_filter(['principal' => [$item['foto_dividida'] ?? $item['foto'], $item['foco_dividida'] ?? $item['foco'], $item['alt']], 'fondo' => isset($item['foto_fondo']) ? [$item['foto_fondo'], $item['foco_fondo'], $item['alt_fondo']] : null]) as $capa => [$foto, $foco, $alt])
                    <img alt="{{ $alt }}" class="{{ $capa }} absolute inset-0 size-full object-cover" style="object-position: {{ $foco }}"
                        @if ($slug === $activo) src="{{ Formato::foto($foto, 1600) }}" fetchpriority="high" @else data-src="{{ Formato::foto($foto, 1600) }}" @endif>
                @endforeach
            </div>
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
                <p class="max-w-lg leading-relaxed text-white/75 sm:text-lg lg:max-w-sm xl:max-w-lg">Desde una web sencilla hasta un sistema completo para vender, agendar y cotizar. Lo armamos según lo que tu negocio necesita.</p>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <a href="#simulador" class="group inline-flex items-center gap-2 rounded-full bg-white px-4 py-3.5 text-[15px] font-bold text-tinta sm:py-4 sm:text-base shadow-xl shadow-black/20 transition hover:-translate-y-0.5 sm:px-7">Pruébalo con tu rubro <x-icono nombre="flecha" class="size-5 transition group-hover:translate-x-1" /></a>
                    <a href="#contacto" class="inline-flex items-center rounded-full px-4 py-3.5 text-[15px] font-bold ring-2 sm:py-4 sm:text-base ring-white/40 transition hover:bg-white/10 hover:ring-white sm:px-7">Cotiza gratis</a>
                </div>
            </div>

            {{-- Aviso de ejemplo: chico y abajo, para no tapar la foto --}}
            <div class="relative hidden items-end justify-end pb-5 lg:flex" aria-hidden="true">
                @foreach ($rubros as $slug => $item)
                    <div data-panel="{{ $slug }}" class="entra flex items-center gap-3 rounded-full bg-white py-2.5 pl-4 pr-5 text-tinta shadow-2xl shadow-black/40" @if ($slug !== $activo) hidden @endif>
                        <span class="latido size-2.5 shrink-0 rounded-full bg-emerald-500"></span>
                        <span class="text-[15px] leading-tight"><strong>{{ $item['simulador']['servicios'][0][0] }}</strong> · {{ $item['simulador']['horas'][1] }}</span>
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
