{{-- Demo --}}
<section class="bg-naranja">
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 py-14 text-white md:flex-row md:items-center lg:py-20">
        <div class="max-w-2xl">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Entra a un sistema completo</h2>
            <p class="mt-4 text-xl font-semibold leading-snug">Reserva en un centro de salud de ejemplo, pide un presupuesto y mira cómo llega a su panel de gestión.</p>
        </div>
        <a href="{{ route('demo') }}" class="group inline-flex shrink-0 items-center gap-2 rounded-full bg-tinta px-8 py-5 text-lg font-bold text-white shadow-2xl shadow-tinta/30 transition hover:-translate-y-0.5">Abrir el demo <x-icono nombre="flecha" class="size-5 transition group-hover:translate-x-1" /></a>
    </div>
</section>

{{-- Preguntas frecuentes --}}
<section class="bg-white py-16 lg:py-24">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-5xl">Preguntas frecuentes</h2>
            <p class="mt-4 text-lg text-stone-600">¿Tienes otra duda? Escríbenos y te respondemos al tiro.</p>
            <a href="{{ $whatsapp }}" data-whatsapp target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#075E54] px-6 py-3.5 font-bold text-white hover:bg-tinta"><x-icono nombre="whatsapp" class="size-5" />Preguntar por WhatsApp</a>
        </div>
        <div>
            @foreach ([
                ['¿Cuánto se demora?', 'Una web informativa toma entre 1 y 2 semanas. Una plataforma con gestión, entre 4 y 8 semanas según los módulos.'],
                ['¿Qué incluye la mensualidad?', 'Hosting, dominio, certificado de seguridad, respaldos, soporte y una bolsa de horas al mes para cambios y mejoras.'],
                ['¿Puedo empezar con la web y después sumar el sistema?', 'Sí. Todo se construye sobre la misma base, así que puedes subir de plan sin empezar de cero.'],
                ['¿Funciona con WhatsApp?', 'Sí. Podemos enviar confirmaciones, recordatorios y avisos automáticos por WhatsApp, y sumar un asistente que responde preguntas frecuentes.'],
                ['¿Los datos son míos?', 'Sí. Tus datos y los de tus clientes son tuyos, y si algún día te vas te los entregamos.'],
                ['¿Necesito saber de computación?', 'No. Te enseñamos a usar el panel y quedamos disponibles por WhatsApp para cualquier duda.'],
                ['¿Puedo pagar el valor inicial en partes?', 'Sí. Normalmente se paga 50% al empezar y 50% al lanzar, y podemos conversar otras opciones.'],
            ] as [$pregunta, $respuesta])
                <details class="group border-t border-stone-300 last:border-b" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 text-lg font-bold [&::-webkit-details-marker]:hidden">{{ $pregunta }}<span class="grid size-8 shrink-0 place-items-center rounded-full bg-naranja-suave text-xl text-naranja-oscuro transition group-open:rotate-45" aria-hidden="true">+</span></summary>
                    <p class="max-w-2xl pb-6 text-lg leading-relaxed text-stone-600">{{ $respuesta }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- Contacto --}}
<section id="contacto" class="scroll-mt-16 bg-tinta py-16 lg:py-24">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
        <div class="text-white">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] min-[380px]:text-5xl sm:text-6xl xl:text-7xl">Conversemos de tu negocio</h2>
            <p class="mt-5 max-w-md text-lg text-white/75">Cuéntanos qué necesitas y te contactamos dentro de 24 horas hábiles con una propuesta. La primera reunión es gratis.</p>
            <ul class="mt-8 space-y-4">
                <li><a href="{{ $whatsapp }}" data-whatsapp target="_blank" rel="noopener" class="flex items-center gap-3 font-bold hover:text-orange-300"><span class="grid size-12 place-items-center rounded-2xl bg-[#075E54]"><x-icono nombre="whatsapp" class="size-6" /></span>Escríbenos por WhatsApp</a></li>
                <li><a href="mailto:{{ $negocio['email'] }}" class="flex items-center gap-3 hover:text-orange-300"><span class="grid size-12 place-items-center rounded-2xl bg-white/10"><x-icono nombre="mensaje" class="size-6" /></span>{{ $negocio['email'] }}</a></li>
                <li class="flex items-center gap-3"><span class="grid size-12 place-items-center rounded-2xl bg-white/10"><x-logo class="size-7" invertido /></span>{{ $negocio['ciudad'] }}</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('contacto') }}" class="space-y-4 rounded-3xl bg-white p-6 text-tinta shadow-2xl sm:p-10">
            @csrf
            @if (session('ok'))
                <p role="status" class="rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-900">{{ session('ok') }}</p>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl bg-red-50 p-4 text-red-800">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif
            <p class="font-titulo text-2xl font-bold">Pide tu cotización gratis</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-semibold">Nombre *<input name="nombre" value="{{ old('nombre') }}" required autocomplete="name" class="{{ $campo }}"></label>
                <label class="block text-sm font-semibold">Nombre del negocio<input name="negocio" value="{{ old('negocio') }}" autocomplete="organization" class="{{ $campo }}"></label>
                <label class="block text-sm font-semibold">Teléfono o WhatsApp *<input name="telefono" type="tel" value="{{ old('telefono') }}" required autocomplete="tel" placeholder="+56 9 1234 5678" class="{{ $campo }}"></label>
                <label class="block text-sm font-semibold">Correo<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" class="{{ $campo }}"></label>
                <label class="block text-sm font-semibold">Rubro
                    <select name="rubro" id="campo-rubro" class="{{ $campo }}">
                        <option value="">Selecciona</option>
                        @foreach ($rubros as $slug => $item)
                            <option data-slug="{{ $slug }}" @selected(old('rubro', $elegido ? $rubros[$activo]['nombre'] : null) === $item['nombre'])>{{ $item['nombre'] }}</option>
                        @endforeach
                        <option @selected(old('rubro') === 'Otro')>Otro</option>
                    </select>
                </label>
                <label class="block text-sm font-semibold">Plan de interés
                    <select name="paquete" id="campo-paquete" class="{{ $campo }}">
                        <option value="">No sé todavía</option>
                        @foreach ($negocio['paquetes'] as $plan)
                            <option @selected(old('paquete') === $plan['nombre'])>{{ $plan['nombre'] }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="block text-sm font-semibold">¿Qué te gustaría resolver?<textarea name="mensaje" rows="3" class="{{ $campo }}">{{ old('mensaje') }}</textarea></label>
            <button class="w-full rounded-full bg-naranja-oscuro px-6 py-4 text-lg font-bold text-white transition hover:bg-tinta">Quiero mi cotización gratis</button>
            <p class="text-center text-sm text-stone-600">Sin compromiso. No compartimos tus datos.</p>
        </form>
    </div>
</section>
