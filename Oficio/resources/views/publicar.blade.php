@extends('base')
@section('contenido')
<article class="centro">
    <h2>Publicá tu servicio</h2>
    {{-- multipart permite enviar el archivo junto a los campos de texto. --}}
    <form method="post" action="/publicar" enctype="multipart/form-data">
        @csrf
        <label>Título<input name="titulo" value="{{ old('titulo') }}" maxlength="70" required></label>
        <label>¿Qué incluye?<textarea name="descripcion" maxlength="500" required>{{ old('descripcion') }}</textarea></label>
        <label>Precio en pesos argentinos<input name="precio" type="number" min="1" max="99999999" value="{{ old('precio') }}" required></label>
        <label>Trabajo de muestra (JPG, PNG o WebP hasta 20 MB)<input type="file" onchange="this.setCustomValidity(this.files[0]?.size > 20971520 ? 'La imagen supera los 20 MB.' : ''); this.reportValidity()" name="imagen" accept=".jpg,.jpeg,.png,.webp" required></label>
        <button>Publicar servicio</button>
    </form>
</article>
@endsection

