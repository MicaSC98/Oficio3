@extends('base')
@section('contenido')
@if(request()->integer('pedido') > 0)
    <a class="volver" href="/panel#pedido-{{ request()->integer('pedido') }}">← Volver a la solicitud</a>
@endif
<header>
    <small>PERFIL PÚBLICO · EN OFICIO DESDE {{ $persona->created_at?->format('m/Y') }}</small>
    <h1>{{ $persona->name }}</h1>
    <p>{{ $persona->presentacion ?: 'Todavía no agregó una presentación.' }}</p>
    @if(auth()->id() == $persona->id)
        <details @if($errors->any()) open @endif>
            <summary>Editar presentación</summary>
            <form method="post" action="/perfil">
                @csrf
                <label>Contá qué hacés o qué buscás. Evitá incluir datos privados.
                    <textarea name="presentacion" maxlength="350">{{ old('presentacion', $persona->presentacion) }}</textarea>
                </label>
                <button>Guardar cambios</button>
            </form>
        </details>
    @endif
</header>
<h2>Servicios publicados · {{ count($trabajos) }}</h2>
<section>
@forelse($trabajos as $trabajo)
    <article>
        <a href="/trabajos/{{ $trabajo->imagen }}" target="_blank" rel="noopener" title="Ver imagen original en otra pestaña"><img src="/trabajos/{{ $trabajo->imagen }}" alt="Muestra de {{ $trabajo->titulo }}"></a>
        <h2>{{ $trabajo->titulo }}</h2>
        <p>{{ $trabajo->descripcion }}</p>
        <a href="/#servicio-{{ $trabajo->id }}">Ver en el catálogo</a>
    </article>
@empty
    <p>Este perfil todavía no tiene servicios publicados.</p>
@endforelse
</section>
@endsection

