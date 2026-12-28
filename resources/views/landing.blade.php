@extends('layouts.app')
@use('App\Support\Formato')

@php
    $clp = fn ($n) => Formato::clp($n);
    $titulo = 'font-titulo font-extrabold tracking-tight text-balance';
    $campo = 'mt-1.5 w-full rounded-xl border border-stone-400 bg-white px-3.5 py-3 text-base font-normal focus:border-tinta focus:outline-none focus:ring-2 focus:ring-naranja/40';
    $saludo = $elegido ? 'Hola, quiero información para mi negocio. Rubro: '.$rubros[$activo]['nombre'] : 'Hola, quiero información para mi negocio';
    $whatsapp = 'https://wa.me/'.$negocio['whatsapp'].'?text='.rawurlencode($saludo);
@endphp

@if ($elegido)
    @section('titulo', 'Software para '.$rubros[$activo]['palabra'].' | '.$negocio['nombre'])
    @section('descripcion', $rubros[$activo]['gancho'].' '.$rubros[$activo]['detalle'])
@endif
@section('imagen', asset("img/rubros/{$activo}-compartir.jpg"))

@section('contenido')
<header class="sticky top-0 z-40 bg-white shadow-sm shadow-tinta/10">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-3">
        <a href="{{ route('inicio') }}" class="flex items-center gap-2.5">
            <x-logo class="size-9" />
            <span class="whitespace-nowrap font-logo text-base font-extrabold tracking-tight min-[380px]:text-lg sm:text-xl">{{ $negocio['nombre'] }}</span>
        </a>
        <div class="hidden items-center gap-1 font-medium text-stone-700 lg:flex">
            @foreach (['#simulador' => 'Pruébalo', '#caso-exito' => 'Caso de éxito', '#rubros' => 'Rubros', '#whatsapp' => 'WhatsApp', '#servicios' => 'Qué hacemos', '#planes' => 'Planes', route('demo') => 'Demo'] as $enlace => $texto)
                <a href="{{ $enlace }}" class="whitespace-nowrap rounded-full px-2.5 py-2 hover:bg-arena hover:text-tinta xl:px-3.5">{{ $texto }}</a>
            @endforeach
        </div>
        <a href="#contacto" class="shrink-0 whitespace-nowrap rounded-full bg-naranja-oscuro px-3.5 py-2.5 text-sm font-bold text-white transition hover:bg-tinta sm:px-5">Cotiza gratis</a>
    </nav>
</header>

<main id="venta" data-activo="{{ $activo }}" data-elegido="{{ $elegido ? '1' : '' }}" data-telefono="{{ $negocio['whatsapp'] }}">
    @include('venta.portada')
    @include('venta.simulador')
    @include('venta.caso-exito')
    @include('venta.calculadora')
    @include('venta.antes-despues')
    @include('venta.whatsapp')
    @include('venta.rubros')
    @include('venta.preguntas')
    @include('venta.servicios')
    @include('venta.planes')
    @include('venta.cierre')
</main>

<footer class="border-t border-white/15 bg-tinta text-white/75">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <p class="flex items-center gap-2.5 text-white"><x-logo class="size-8" invertido /><span class="font-logo text-xl font-extrabold tracking-tight">{{ $negocio['nombre'] }}</span></p>
            <p class="mt-3 max-w-sm leading-relaxed">Páginas web y sistemas de gestión para pymes de {{ $negocio['ciudad'] }}.</p>
        </div>
        <div>
            <p class="font-bold text-white">Rubros</p>
            <ul class="mt-3 grid grid-cols-2 gap-x-6 gap-y-2">
                @foreach ($rubros as $slug => $item)<li><a href="{{ route('inicio', ['rubro' => $slug]) }}" class="hover:text-white hover:underline">{{ $item['corto'] }}</a></li>@endforeach
            </ul>
        </div>
        <div>
            <p class="font-bold text-white">Contacto</p>
            <ul class="mt-3 space-y-2">
                <li><a href="{{ $whatsapp }}" data-whatsapp target="_blank" rel="noopener" class="hover:text-white hover:underline">WhatsApp</a></li>
                <li><a href="mailto:{{ $negocio['email'] }}" class="hover:text-white hover:underline">{{ $negocio['email'] }}</a></li>
                <li><a href="{{ route('demo') }}" class="hover:text-white hover:underline">Ver demo</a></li>
            </ul>
        </div>
    </div>
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-4 px-4 pb-24 text-sm">
        <span>© {{ date('Y') }} {{ $negocio['nombre'] }}, {{ $negocio['ciudad'] }}</span>
        {{-- Sello de origen --}}
        <span class="inline-flex items-center gap-2.5 rounded-full bg-white/8 py-1.5 pl-2 pr-4 text-white ring-1 ring-white/20">
            <svg viewBox="0 0 36 24" class="h-[18px] w-[26px] shrink-0 rounded-[3px]" aria-hidden="true"><rect width="36" height="24" fill="#fff"/><rect y="12" width="36" height="12" fill="#D52B1E"/><rect width="12" height="12" fill="#0039A6"/><path d="M6 2.6l1.06 3.26h3.43l-2.77 2.02 1.06 3.26L6 9.12l-2.78 2.02 1.06-3.26-2.77-2.02h3.43z" fill="#fff"/></svg>
            <span>Hecho en la <strong class="font-bold">Región de Ñuble, Chile</strong></span>
        </span>
        <span>Fotografías: <a href="https://www.pexels.com" class="underline hover:text-white" rel="noopener">Pexels</a></span>
    </div>
</footer>

{{-- Barra flotante: cambiar de rubro sin volver arriba y escribir por WhatsApp --}}
<div id="barra-rubro" class="pointer-events-none fixed inset-x-0 bottom-0 z-50 flex items-center justify-between gap-3 p-3 sm:p-5">
    <label class="barra-selector pointer-events-auto flex items-center gap-2 rounded-full bg-white py-1.5 pl-4 pr-2 font-bold shadow-xl shadow-tinta/25 ring-1 ring-stone-300">
        <span class="hidden text-sm font-medium text-stone-600 sm:inline">Viendo</span>
        <span class="sr-only">Cambiar rubro</span>
        <select id="selector-rubro" class="h-10 max-w-60 cursor-pointer rounded-full bg-transparent pr-1 text-base focus:outline-none">
            @foreach ($rubros as $slug => $item)<option value="{{ $slug }}" @selected($slug === $activo)>{{ $item['corto'] }}</option>@endforeach
        </select>
    </label>
    <a href="{{ $whatsapp }}" data-whatsapp target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"
       class="pointer-events-auto ml-auto flex items-center gap-2 rounded-full bg-[#075E54] p-3.5 font-bold text-white shadow-xl shadow-tinta/25 transition hover:bg-tinta sm:px-5">
        <x-icono nombre="whatsapp" class="size-6" /><span class="hidden sm:inline">Escríbenos</span>
    </a>
</div>
@endsection
