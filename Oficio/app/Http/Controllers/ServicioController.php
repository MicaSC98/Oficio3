<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    public function inicio(Request $request)
    {
        // JOIN permite mostrar el nombre sin copiarlo en cada publicación.
        $buscar = $request->string('buscar')->trim()->toString();
        // Recordamos la búsqueda para regresar al mismo catálogo.
        session(['catalogo' => '/'.($buscar === '' ? '' : '?buscar='.urlencode($buscar))]);
        $servicios = DB::table('servicios')
            ->join('users', 'users.id', '=', 'servicios.prestador_id')
            ->select('servicios.*', 'users.name')
            ->where('titulo', 'like', '%'.$buscar.'%')
            ->orderByDesc('servicios.id')->get();

        // Usamos el id del servicio como clave para consultar su estado en la tarjeta.
        $estados = DB::table('solicitudes')->where('cliente_id', auth()->id())
            ->whereIn('estado', ['pendiente', 'aceptada'])->pluck('estado', 'servicio_id');

        return view('inicio', compact('servicios', 'buscar', 'estados'));
    }

    public function publicar(Request $request)
    {
        $datos = $request->validate([
            'titulo' => 'required|string|max:70',
            'descripcion' => 'required|string|max:500',
            'precio' => 'required|integer|min:1|max:99999999',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'imagen.max' => 'La imagen supera los 20 MB.',
            'imagen.uploaded' => 'No se pudo subir la imagen. Revisá que pese hasta 20 MB.',
            'imagen.image' => 'Elegí una imagen JPG, PNG o WebP.',
            'imagen.mimes' => 'Elegí una imagen JPG, PNG o WebP.',
        ]);

        // Guardamos el archivo con un nombre aleatorio y en SQLite solo su nombre.
        $archivo = $request->file('imagen');
        $datos['imagen'] = $archivo->hashName();
        $destino = public_path('trabajos/'.$datos['imagen']);
        abort_unless(move_uploaded_file($archivo->getPathname(), $destino), 500);
        $datos['prestador_id'] = auth()->id();
        DB::table('servicios')->insert($datos);

        return redirect('/')->with('ok', 'Tu servicio ya está publicado.');
    }
}




