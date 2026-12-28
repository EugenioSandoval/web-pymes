@php
    // Caso de éxito real: Buses Sancor (autorizado por el cliente). Los módulos son los del mapa de su panel.
    $panel = [
        ['icono' => 'documento', 'titulo' => 'Cotizaciones', 'items' => ['Cotizaciones', 'Clientes', 'Contratos', 'Licitaciones']],
        ['icono' => 'calendario', 'titulo' => 'Viajes', 'items' => ['Programación', 'Viajes por convenio', 'Solicitudes de clientes', 'Demanda']],
        ['icono' => 'tarjeta', 'titulo' => 'Cobros', 'items' => ['Cobranza', 'Facturación', 'Ganancia', 'Caja chica']],
        ['icono' => 'bus', 'titulo' => 'Flota', 'items' => ['Vehículos', 'Mantenciones', 'Órdenes de trabajo', 'Combustible']],
        ['icono' => 'usuarios', 'titulo' => 'Conductores', 'items' => ['Ausencias', 'Pago a conductores', 'Documentos por vencer']],
        ['icono' => 'monitor', 'titulo' => 'Empresa y sitio web', 'items' => ['Vacaciones', 'Postulaciones', 'Textos y fotos de la web']],
    ];
    $cambios = [
        ['icono' => 'mensaje', 'texto' => 'Las solicitudes de viaje llegan ordenadas desde la web, a cualquier hora, y se convierten en cotización con un clic.'],
        ['icono' => 'calendario', 'texto' => 'Cada viaje queda programado con su bus y su conductor, a la vista de toda la oficina.'],
        ['icono' => 'campana', 'texto' => 'El sistema avisa antes de que venza un documento o toque una mantención.'],
        ['icono' => 'grafico', 'texto' => 'Cobranza, facturación y ganancia por viaje en un solo lugar, sin planillas sueltas.'],
    ];
@endphp
<section id="caso-exito" class="scroll-mt-16 bg-arena py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid items-end gap-6 lg:grid-cols-[1.4fr_1fr] lg:gap-10">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-naranja-suave px-4 py-1.5 text-sm font-bold text-naranja-oscuro"><x-icono nombre="estrella" class="size-4" />Caso de éxito</p>
                <h2 class="{{ $titulo }} mt-4 text-4xl leading-[1.04] sm:text-6xl">Buses Sancor maneja su empresa desde un solo sistema</h2>
            </div>
            <p class="text-lg text-stone-600">Empresa de transporte y turismo de Chillán, con más de 30 años en la ruta. Hicimos su web pública y el panel donde administran cotizaciones, viajes, cobros, flota y conductores.</p>
        </div>

        {{-- Web pública y bus real --}}
        <div class="mt-10 grid gap-4 lg:grid-cols-[1.5fr_1fr]">
            <a href="https://sancor.cl" target="_blank" rel="noopener" class="group block overflow-hidden rounded-3xl bg-white shadow-xl shadow-tinta/10 ring-1 ring-stone-200">
                <div class="flex items-center gap-1.5 border-b border-stone-200 px-4 py-3" aria-hidden="true"><span class="size-2.5 rounded-full bg-stone-300"></span><span class="size-2.5 rounded-full bg-stone-300"></span><span class="size-2.5 rounded-full bg-stone-300"></span><span class="ml-3 flex-1 rounded-full bg-stone-100 px-3 py-0.5 text-xs text-stone-600">sancor.cl</span></div>
                <div class="overflow-hidden">
                    <img src="{{ asset('img/casos/sancor-web.jpg') }}" alt="Portada de la web de Buses Sancor" loading="lazy" width="1440" height="900" class="w-full transition duration-500 group-hover:scale-[1.02]">
                </div>
            </a>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                <div class="relative min-h-60 overflow-hidden rounded-3xl bg-tinta-2">
                    <img src="{{ asset('img/casos/sancor-bus.jpg') }}" alt="Bus de Buses Sancor" loading="lazy" class="absolute inset-0 size-full object-cover" style="object-position: 60% 60%">
                    <div class="absolute inset-0 bg-gradient-to-t from-tinta/90 via-tinta/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 flex items-end justify-between gap-3 p-5">
                        <span class="rounded-xl bg-white px-3 py-2"><img src="{{ asset('img/casos/sancor-logo.png') }}" alt="Logo de Buses Sancor" loading="lazy" class="h-8 w-auto"></span>
                        <span class="text-right text-sm font-semibold text-white">Buses, taxibuses,<br>minibuses y autos</span>
                    </div>
                </div>
                <div class="rounded-3xl bg-tinta p-6 text-white">
                    <p class="font-titulo text-xl font-bold">En su web</p>
                    <ul class="mt-3 space-y-2.5 text-white/85">
                        @foreach (['Cotizador con un asistente que arma la solicitud conversando', 'Flota, destinos y novedades de Facebook al día', 'Postulaciones de "Trabaja con nosotros"'] as $item)
                            <li class="flex items-start gap-2.5"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-naranja"><x-icono nombre="check" class="size-3.5" /></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Mapa del panel --}}
        <div class="mt-4 rounded-3xl bg-white p-6 ring-1 ring-stone-200 md:p-9">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h3 class="font-titulo text-2xl font-bold sm:text-3xl">Su panel de gestión</h3>
                <p class="text-stone-600">Cada persona ve solo lo que le corresponde según su rol.</p>
            </div>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($panel as $modulo)
                    <div class="rounded-2xl bg-arena p-5">
                        <p class="flex items-center gap-3 font-bold"><span class="grid size-10 place-items-center rounded-xl bg-tinta text-white"><x-icono :nombre="$modulo['icono']" class="size-5" /></span>{{ $modulo['titulo'] }}</p>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($modulo['items'] as $item)<li class="rounded-full bg-white px-3 py-1 text-sm font-medium text-stone-700 ring-1 ring-stone-300">{{ $item }}</li>@endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Lo que cambió --}}
        <div class="mt-4 grid gap-4 rounded-3xl bg-tinta p-6 text-white md:p-9 lg:grid-cols-[1fr_2fr] lg:gap-10">
            <div>
                <h3 class="text-balance font-titulo text-2xl font-bold sm:text-3xl">Lo que cambió en el día a día</h3>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://sancor.cl" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 font-bold text-tinta transition hover:bg-naranja-suave">Ver sancor.cl <x-icono nombre="flecha" class="size-4" /></a>
                    <a href="#contacto" class="inline-flex items-center gap-2 rounded-full bg-naranja-oscuro px-5 py-3 font-bold text-white transition hover:bg-naranja">Quiero algo así</a>
                </div>
            </div>
            <ul class="grid gap-3 sm:grid-cols-2">
                @foreach ($cambios as $cambio)
                    <li class="flex items-start gap-3 rounded-2xl bg-white/8 p-5 ring-1 ring-white/15">
                        <x-icono :nombre="$cambio['icono']" class="mt-0.5 size-6 shrink-0 text-naranja" />
                        <span class="leading-snug text-white/90">{{ $cambio['texto'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
