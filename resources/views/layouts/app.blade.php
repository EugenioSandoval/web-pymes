<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', config('negocio.nombre').' | Páginas web y sistemas para pymes')</title>
    <meta name="description" content="@yield('descripcion', 'Páginas web, reservas en línea y sistemas de gestión a medida para pymes de '.config('negocio.ciudad').'.')">
    <meta property="og:title" content="@yield('titulo', config('negocio.nombre').' | Páginas web y sistemas para pymes')">
    <meta property="og:description" content="@yield('descripcion', 'Páginas web, reservas en línea y sistemas de gestión a medida para pymes de '.config('negocio.ciudad').'.')">
    @hasSection('imagen')<meta property="og:image" content="@yield('imagen')">@endif
    <meta name="theme-color" content="#0f2c3a">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@108,600..800&family=Onest:wght@400..700&family=Bricolage+Grotesque:opsz,wght@12..96,800&display=swap" rel="stylesheet">
    {{-- Las animaciones de entrada solo se activan si hay JavaScript: sin él, todo se ve igual. --}}
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-texto text-tinta antialiased">
    @yield('contenido')
</body>
</html>
