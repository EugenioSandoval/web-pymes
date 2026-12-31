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
                ['¿Y si mi negocio trabaja distinto?', 'Para eso es a medida. Partimos por entender cómo trabajas hoy, y el sistema se ajusta a eso: tus servicios, tus precios, tus horarios y tus palabras.'],
                ['¿Cómo trabajamos?', 'Hacemos el levantamiento de información contigo, desarrollamos y probamos que el sistema funcione impecable. Si todo está bien, lo subimos a producción y queda listo para que tus clientes lo comiencen a usar.'],
                ['¿Cuánto se demora?', 'Una web informativa toma entre 3 y 4 semanas. Una web con reservas o pedidos, entre 6 y 8 semanas. Una plataforma con gestión, entre 8 y 12 semanas según los módulos. Ese tiempo incluye el levantamiento, el desarrollo y las pruebas.'],
                ['¿Qué incluye la mensualidad?', 'Hosting, dominio, certificado de seguridad, respaldos y soporte por WhatsApp. También incluye los cambios del día a día según tu plan: en la web informativa, textos, fotos, precios y horarios; con reservas o pedidos, además servicios, productos y horas disponibles; y en la plataforma, además usuarios, permisos y ajustes de los módulos que ya tienes. Las funcionalidades nuevas, como un módulo o una integración, se cotizan aparte.'],
                ['¿Puedo empezar con la web y después sumar el sistema?', 'Sí. Todo se construye sobre la misma base, así que puedes subir de plan sin empezar de cero.'],
                ['¿Funciona con WhatsApp?', 'Sí. Podemos enviar confirmaciones, recordatorios y avisos automáticos por WhatsApp, y sumar un asistente que responde preguntas frecuentes.'],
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
