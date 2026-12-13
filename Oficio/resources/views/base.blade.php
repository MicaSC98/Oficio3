<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Oficio · Talento freelance</title>
    <link rel="stylesheet" href="/estilo.css?v=4">
</head>
<body>
<nav>
    <a class="logo" href="/">Oficio</a>
    @auth
        <a href="/perfil/{{ auth()->id() }}">Mi perfil</a>
        <a href="/panel">Solicitudes</a>
        <a class="boton" href="/publicar">Publicar</a>
        <form method="post" action="/salir">@csrf <button class="simple">Salir</button></form>
    @else
        <a class="boton" href="/ingresar">Ingresar o registrarme</a>
    @endauth
</nav>
<main>
    @if(!request()->is('/'))
        <a class="volver" href="{{ session('catalogo', '/') }}">← Volver al catálogo</a>
    @elseif(request()->filled('buscar'))
        <a class="volver" href="/">← Ver todos los servicios</a>
    @endif
    @auth
        <aside id="avisos" aria-live="polite" data-token="{{ csrf_token() }}"></aside>
        <script src="/avisos.js" defer></script>
    @endauth
    @if(session('ok')) <p class="aviso">{{ session('ok') }}</p> @endif
    @if($errors->any()) <p class="aviso">{{ $errors->first() }}</p> @endif
    @yield('contenido')
</main><footer>Oficio <span>Portafolios freelance</span></footer>
</body>
</html>



