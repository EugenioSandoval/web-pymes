@use('App\Support\Formato')
{{-- Simulador: a la izquierda el celular del cliente, a la derecha el panel del negocio. --}}
<section id="simulador" class="scroll-mt-16 overflow-hidden bg-white py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <div class="max-w-3xl">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Tu cliente reserva.<br><span class="text-naranja">Tú lo ves al instante.</span></h2>
            <p class="mt-4 text-lg text-stone-600">Haz la prueba: elige un servicio y una hora en el celular, y mira cómo llega al panel. Este es el ejemplo para <strong class="text-tinta" data-texto="palabra">{{ $rubros[$activo]['palabra'] }}</strong>.</p>
        </div>

        @foreach ($rubros as $slug => $item)
            @php $sim = $item['simulador']; @endphp
            <div data-para="{{ $slug }}" data-simulador data-cantidad="{{ $sim['cantidad'] }}" data-total="{{ $sim['total'] }}" class="mt-12 grid items-center gap-10 lg:grid-cols-[20rem_1fr] lg:gap-16" @if ($slug !== $activo) hidden @endif>
                {{-- Celular --}}
                <div class="relative mx-auto w-full max-w-80 rounded-[2.75rem] bg-tinta p-2.5 shadow-2xl shadow-tinta/30">
                    <div class="flex h-[34rem] flex-col overflow-hidden rounded-[2.2rem] bg-white">
                        <div class="relative h-32 shrink-0 bg-tinta-2">
                            <img src="{{ Formato::foto($item['foto'], 700) }}" alt="" loading="lazy" class="size-full object-cover" style="object-position: {{ strtok($item['foco'], ' ') }} 16%">
                            <div class="absolute inset-0 bg-gradient-to-t from-tinta/90 to-transparent"></div>
                            <p class="absolute inset-x-5 bottom-3 font-titulo text-xl font-bold text-white">{{ $sim['negocio'] }}</p>
                        </div>
                        {{-- Paso 1: elegir --}}
                        <div data-paso="elegir" class="flex flex-1 flex-col p-4">
                            <div class="space-y-2" role="group" aria-label="Servicio">
                                @foreach ($sim['servicios'] as $j => [$nombre, $precio])
                                    <button type="button" data-servicio="{{ $nombre }}" data-precio="{{ $precio }}" aria-pressed="{{ $j === 0 ? 'true' : 'false' }}" class="opcion flex min-h-12 w-full items-center justify-between gap-3 rounded-xl px-3.5 py-2 text-left text-[15px] leading-tight">
                                        <span class="font-semibold">{{ $nombre }}</span><span class="shrink-0">{{ $clp($precio) }}</span>
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-4 text-sm font-semibold">{{ $sim['pregunta_hora'] }}</p>
                            <div class="mt-2 grid grid-cols-2 gap-2" role="group" aria-label="{{ $sim['pregunta_hora'] }}">
                                @foreach ($sim['horas'] as $hora)
                                    <button type="button" data-hora="{{ $hora }}" aria-pressed="false" class="opcion min-h-11 rounded-xl px-2 py-2 text-center text-[15px] font-semibold">{{ $hora }}</button>
                                @endforeach
                            </div>
                            <button type="button" data-reservar disabled class="mt-auto w-full rounded-full bg-naranja-oscuro px-4 py-3.5 font-bold text-white transition hover:bg-tinta disabled:bg-stone-200 disabled:text-stone-600">{{ $sim['accion'] }}</button>
                        </div>
                        {{-- Paso 2: listo --}}
                        <div data-paso="listo" class="flex flex-1 flex-col items-center p-5 text-center" hidden>
                            <span class="listo mt-4 grid size-16 place-items-center rounded-full bg-emerald-600 text-white"><x-icono nombre="check" class="size-9" /></span>
                            <p class="mt-4 font-titulo text-2xl font-bold">¡Listo!</p>
                            <p class="mt-1 text-stone-600"><span data-listo="servicio"></span><br><strong class="text-tinta" data-listo="hora"></strong></p>
                            <p class="mt-5 rounded-2xl rounded-tl-sm bg-[#d9fdd3] p-3.5 text-left text-sm leading-snug"><strong class="flex items-center gap-1.5"><x-icono nombre="whatsapp" class="size-4 text-emerald-700" />{{ $sim['negocio'] }}</strong>Recibimos tu solicitud. Te enviaremos un recordatorio por aquí.</p>
                            <button type="button" data-otra class="mt-auto w-full rounded-full px-4 py-3.5 font-bold ring-2 ring-tinta hover:bg-tinta hover:text-white">Probar de nuevo</button>
                        </div>
                    </div>
                </div>

                {{-- Panel --}}
                <div class="min-w-0 overflow-hidden rounded-3xl bg-arena ring-1 ring-stone-200">
                    <div class="flex items-center justify-between gap-3 bg-tinta px-5 py-4 text-white sm:px-7">
                        <p class="flex min-w-0 items-center gap-2.5 font-bold"><x-logo class="size-6 shrink-0" invertido /><span class="truncate"><span class="max-sm:sr-only">Panel de </span>{{ $sim['negocio'] }}</span></p>
                        <p class="flex shrink-0 items-center gap-2 text-sm text-white/80"><span class="latido size-2.5 rounded-full bg-emerald-400"></span>En vivo</p>
                    </div>
                    <div class="p-5 sm:p-7">
                        <dl class="grid grid-cols-[0.75fr_1.25fr] gap-3 sm:grid-cols-2 sm:gap-4">
                            <div class="rounded-2xl bg-white p-4 sm:p-5"><dt class="text-sm text-stone-600">{{ $sim['contador'] }}</dt><dd class="{{ $titulo }} mt-1 text-2xl tabular-nums sm:text-4xl xl:text-5xl" data-cifra="cantidad">{{ $sim['cantidad'] }}</dd></div>
                            <div class="rounded-2xl bg-white p-4 sm:p-5"><dt class="text-sm text-stone-600">Total</dt><dd class="{{ $titulo }} mt-1 text-2xl tabular-nums sm:text-4xl xl:text-5xl" data-cifra="total">{{ $clp($sim['total']) }}</dd></div>
                        </dl>
                        <p class="mt-6 font-bold">{{ $sim['panel'] }}</p>
                        <ul class="mt-3 min-h-[15.5rem] space-y-2" data-filas aria-live="polite">
                            @foreach ($sim['filas'] as [$hora, $texto])
                                <li class="flex min-h-14 items-center gap-2.5 sm:gap-4 rounded-xl bg-white px-3 py-2 sm:px-4 sm:py-3"><span class="w-[4.4rem] sm:w-20 shrink-0 text-sm font-bold tabular-nums">{{ $hora }}</span><span class="min-w-0 flex-1 leading-tight text-stone-700">{{ $texto }}</span></li>
                            @endforeach
                        </ul>
                        <p class="mt-2 text-sm text-stone-600">Negocio, personas y montos de ejemplo.</p>
                    </div>
                </div>
            </div>
        @endforeach
        <p class="mt-10 text-lg text-stone-600">¿Quieres ver un sistema completo funcionando? <a href="{{ route('demo') }}" class="font-bold text-naranja-oscuro underline underline-offset-4 hover:text-tinta">Abre el demo</a></p>
    </div>
</section>
