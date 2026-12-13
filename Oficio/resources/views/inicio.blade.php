@extends('base')
@section('contenido')
<header class="portada">
    <div>
        <small>Portafolios freelance</small>
        <h1>Talento para<br>tu próxima idea.</h1>
        <p>Explorá trabajos y contactá a quienes los crean.</p>
        <form class="fila" action="/#catalogo">
            <input name="buscar" aria-label="Buscar por título" value="{{ $buscar }}" placeholder="Diseño, fotografía, ilustración…">
            <button>Buscar</button>
        </form>
    </div>
    <div class="arte" aria-hidden="true"></div>
</header>
<div class="banda"><a href="#catalogo">Explorar servicios</a><a href="/publicar">Publicar un trabajo</a></div>
<h2 id="catalogo">Servicios disponibles · {{ count($servicios) }}</h2>
<section>
@forelse($servicios as $s)
    <article id="servicio-{{ $s->id }}">
        <a href="/trabajos/{{ $s->imagen }}" target="_blank" rel="noopener" title="Ver imagen original en otra pestaña"><img src="/trabajos/{{ $s->imagen }}" alt="Muestra de {{ $s->titulo }}"></a>
        <small><a href="/perfil/{{ $s->prestador_id }}">{{ $s->name }} · Ver perfil</a></small>
        <h2>{{ $s->titulo }}</h2>
        <p>{{ $s->descripcion }}</p>
        <strong>ARS $ {{ number_format($s->precio, 0, ',', '.') }}</strong>
        @guest
            <a href="/ingresar">Ingresá para solicitar</a>
        @else
            @if(auth()->id() == $s->prestador_id)
                <p>Tu publicación</p>
            @elseif(isset($estados[$s->id]))
                <p class="aviso">Servicio ya solicitado · {{ ucfirst($estados[$s->id]) }}</p>
                <a href="/panel">Ver mis solicitudes</a>
            @else
                <details>
                    <summary>Solicitar servicio</summary>
                    <form method="post" action="/pedir/{{ $s->id }}">
                        @csrf
                        <textarea name="mensaje" required maxlength="500" aria-label="Pedido" placeholder="Contá qué necesitás"></textarea>
                        <button>Enviar solicitud</button>
                        <button type="button" class="simple" onclick="this.closest('details').open=false">Cancelar</button>
                    </form>
                </details>
            @endif
        @endguest
    </article>
@empty
    <p>{{ $buscar ? 'No encontramos ese título.' : 'Todavía no hay trabajos publicados.' }}
    <a href="{{ $buscar ? '/' : '/publicar' }}">{{ $buscar ? 'Ver todos' : 'Publicá el primero' }}</a></p>
@endforelse
</section>
@endsection




