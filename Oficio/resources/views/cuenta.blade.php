@extends('base')
@section('contenido')
<section>
@foreach(['ingresar' => 'Ingresar', 'registro' => 'Crear cuenta'] as $ruta => $titulo)
    <article>
        <h2>{{ $titulo }}</h2>
        <form method="post" action="/{{ $ruta }}">
            @csrf
            @if($ruta == 'registro')
                <label>Nombre<input name="name" required maxlength="60"></label>
            @endif
            <label>Correo<input type="email" name="email" required></label>
            <label>Contraseña (mínimo 8 caracteres)<input type="password" name="password" minlength="8" maxlength="72" required></label>
            <button>{{ $titulo }}</button>
        </form>
    </article>
@endforeach
</section>
@endsection
