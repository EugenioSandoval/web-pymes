@use('App\Support\Formato')
<section id="whatsapp" class="scroll-mt-16 overflow-hidden bg-[#eaf8ef] py-16 lg:py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 lg:grid-cols-2">
        <div>
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">¡Chao inasistencias!</h2>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-stone-700">Tus clientes piden su hora por WhatsApp a cualquier hora, reciben la confirmación al instante y un recordatorio antes de llegar.</p>
            <ul class="mt-8 space-y-5">
                @foreach ([
                    ['calendario', 'Reserva automática', 'Ofrece las horas libres de tu agenda y confirma sola.'],
                    ['campana', 'Recordatorios', 'Un aviso el día antes y otro un par de horas antes.'],
                    ['chispa', 'Asistente con IA (opcional)', 'Responde precios, horarios y dudas frecuentes de tu negocio.'],
                ] as [$icono, $nombre, $texto])
                    <li class="flex gap-4">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#075E54] text-white"><x-icono :nombre="$icono" class="size-6" /></span>
                        <span><strong class="block text-lg">{{ $nombre }}</strong><span class="text-stone-700">{{ $texto }}</span></span>
                    </li>
                @endforeach
            </ul>
            <a href="#contacto" class="mt-9 inline-flex items-center gap-2 rounded-full bg-[#075E54] px-7 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:bg-tinta">Lo quiero en mi negocio</a>
        </div>
        <div class="mx-auto w-full max-w-sm rounded-[2.75rem] bg-tinta p-2.5 shadow-2xl shadow-tinta/30">
            <div class="overflow-hidden rounded-[2.2rem] bg-[#efe7dd]">
                @foreach ($rubros as $slug => $item)
                    <div data-para="{{ $slug }}" @if ($slug !== $activo) hidden @endif>
                        <div class="flex items-center gap-3 bg-[#075E54] px-5 pb-3.5 pt-6 text-white">
                            <span class="grid size-11 place-items-center rounded-full bg-white text-[#075E54]"><x-icono :nombre="$item['icono']" class="size-6" /></span>
                            <span><strong class="block">{{ $item['simulador']['negocio'] }}</strong><span class="text-sm text-white/80">en línea</span></span>
                        </div>
                        <div class="chat flex h-[25rem] flex-col gap-3 p-4 text-[15px] leading-snug">
                            @foreach ($item['chat'] as $j => $texto)
                                <p @class(['burbuja max-w-[84%] rounded-2xl px-3.5 pb-2 pt-2.5 shadow-sm', 'self-end rounded-tr-sm bg-[#d9fdd3]' => $j % 2 === 0, 'self-start rounded-tl-sm bg-white' => $j % 2 === 1])>{{ $texto }}<span class="mt-0.5 block text-right text-xs text-stone-600">21:{{ 37 + intdiv($j, 2) }}</span></p>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
