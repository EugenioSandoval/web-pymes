{{-- A tu medida: el visitante marca lo que necesita y eso mismo llega por WhatsApp o al formulario. --}}
<section id="a-medida" class="scroll-mt-16 bg-naranja py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4">
        <div class="max-w-4xl text-white">
            <h2 class="{{ $titulo }} text-4xl leading-[1.04] sm:text-6xl">Tú dices qué necesitas. Nosotros lo armamos.</h2>
            <p class="mt-4 max-w-2xl text-xl font-semibold leading-snug">No es un sistema igual para todos. Marca lo que te sirve hoy y suma el resto cuando lo necesites.</p>
        </div>

        <div class="mt-10 grid gap-4 lg:grid-cols-[1.6fr_1fr]">
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3" role="group" aria-label="Lo que necesita tu negocio">
                @foreach ($negocio['modulos'] as $i => $modulo)
                    <button type="button" data-modulo="{{ $modulo['titulo'] }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" class="modulo relative flex flex-col gap-3 rounded-2xl p-4 text-left sm:flex-row sm:items-center sm:gap-4 sm:p-5">
                        <x-icono :nombre="$modulo['icono']" class="size-7 shrink-0" />
                        <span class="min-w-0 flex-1"><strong class="block leading-tight sm:text-lg">{{ $modulo['titulo'] }}</strong><span class="modulo-texto mt-0.5 hidden leading-snug sm:block">{{ $modulo['texto'] }}</span></span>
                        <span class="modulo-marca absolute right-3.5 top-3.5 grid size-7 sm:static shrink-0 place-items-center rounded-full"><x-icono nombre="check" class="size-4" stroke-width="3" /></span>
                    </button>
                @endforeach
            </div>

            <div class="flex flex-col rounded-3xl bg-tinta p-7 text-white shadow-2xl shadow-tinta/30 sm:p-8">
                <p class="font-titulo text-2xl font-bold leading-tight">Tu sistema para <span data-texto="palabra">{{ $rubros[$activo]['palabra'] }}</span></p>
                <ul data-lista class="mt-5 space-y-2.5" aria-live="polite">
                    <li class="flex items-start gap-2.5 font-semibold"><x-icono nombre="check" class="mt-0.5 size-5 shrink-0 text-orange-300" stroke-width="2.5" /><span>{{ $negocio['modulos'][0]['titulo'] }}</span></li>
                </ul>
                <p data-lista-vacia class="mt-5 text-white/75" hidden>Marca lo que necesitas, o cuéntanos con tus palabras.</p>
                <div class="mt-6 border-t border-white/20 pt-5">
                    <p class="text-sm font-semibold text-white/75">Ideas para tu rubro</p>
                    @foreach ($rubros as $slug => $item)
                        <p data-para="{{ $slug }}" class="mt-1 leading-snug" @if ($slug !== $activo) hidden @endif>{{ ucfirst(collect($item['funciones'])->map(fn ($f) => lcfirst($f[1]))->join(', ', ' y ')) }}.</p>
                    @endforeach
                </div>
                <div class="mt-auto space-y-3 pt-8">
                    <a href="{{ $whatsapp }}" data-whatsapp data-con-modulos target="_blank" rel="noopener" class="flex items-center justify-center gap-2 rounded-full bg-white px-5 py-4 text-center font-bold text-tinta transition hover:bg-naranja-suave"><x-icono nombre="whatsapp" class="size-5 shrink-0 text-[#075E54]" />Cotizar esto por WhatsApp</a>
                    <a href="#contacto" data-llevar-modulos class="block rounded-full px-5 py-3 text-center font-bold ring-2 ring-white/40 transition hover:bg-white/10 hover:ring-white">Prefiero que me contacten</a>
                </div>
            </div>
        </div>

        <ol class="mt-4 grid gap-x-8 gap-y-6 rounded-3xl bg-white p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-4">
            @foreach ($negocio['proceso'] as $i => $paso)
                <li class="grid grid-cols-[2.25rem_1fr]">
                    <span class="{{ $titulo }} text-3xl leading-none text-naranja" aria-hidden="true">{{ $i + 1 }}</span>
                    <span><strong class="block text-lg leading-tight">{{ $paso['titulo'] }}</strong><span class="mt-1 block leading-snug text-stone-600">{{ $paso['texto'] }}</span></span>
                </li>
            @endforeach
        </ol>
    </div>
</section>
