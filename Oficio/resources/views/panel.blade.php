@extends('base')
@section('contenido')
<h1>Solicitudes de {{ auth()->user()->name }}</h1>
@forelse($pedidos as $p)
    @php($recibida = $p->prestador_id == auth()->id())
    <article id="pedido-{{ $p->id }}">
        <small>{{ $recibida ? 'Recibida de '.$p->comprador : 'Enviada a '.$p->profesional }} · {{ $p->fecha }}</small>
        <br><a href="/perfil/{{ $recibida ? $p->cliente_id : $p->prestador_id }}?pedido={{ $p->id }}">
            {{ $recibida ? 'Ver perfil del solicitante' : 'Ver perfil del prestador' }}
        </a>
        <h2>{{ $p->titulo }}</h2>
        <p>{{ $p->mensaje }}</p>
        <strong>{{ ucfirst($p->estado) }}</strong>
        @if($recibida && $p->estado == 'pendiente')
            <form method="post" action="/responder/{{ $p->id }}">
                @csrf
                <button name="estado" value="aceptada">Aceptar</button>
                <button class="simple" name="estado" value="rechazada">Rechazar</button>
            </form>
        @endif
        @if($p->estado == 'aceptada')
            <p>Coordiná por correo con {{ $recibida ? $p->correo_cliente : $p->correo_autor }}</p>
        @endif
    </article>
@empty
    <p>Todavía no enviaste ni recibiste solicitudes.</p>
@endforelse
@endsection


