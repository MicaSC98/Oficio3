<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudController extends Controller
{
    // Mientras está pendiente se avisa al autor. Al responder se avisa al cliente.
    private function avisosPendientes()
    {
        return DB::table('solicitudes')
            ->join('servicios', 'servicios.id', '=', 'solicitudes.servicio_id')
            ->where('aviso_leido', false)
            ->where(function ($consulta) {
                $consulta->where(function ($pedido) {
                    $pedido->where('estado', 'pendiente')->where('prestador_id', auth()->id());
                })->orWhere(function ($respuesta) {
                    $respuesta->where('estado', '!=', 'pendiente')->where('cliente_id', auth()->id());
                });
            });
    }

    public function avisos()
    {
        return $this->avisosPendientes()->orderByDesc('solicitudes.id')
            ->get(['solicitudes.id', 'titulo', 'estado']);
    }

    public function leer(int $id)
    {
        // El mismo filtro evita que alguien cierre avisos de otra cuenta.
        $this->avisosPendientes()->where('solicitudes.id', $id)->update(['aviso_leido' => true]);
        return response()->noContent();
    }
    public function pedir(Request $request, int $id)
    {
        $request->validate(['mensaje' => 'required|string|max:500']);
        $servicio = DB::table('servicios')->find($id);
        abort_unless($servicio, 404);

        // También lo controlamos en el servidor por si modifican el formulario.
        abort_if($servicio->prestador_id == auth()->id(), 403);
        $creada = DB::table('solicitudes')->insertOrIgnore([
            'servicio_id' => $id,
            'cliente_id' => auth()->id(),
            'mensaje' => $request->mensaje, 
            'aviso_leido' => false,
        ]);
        // Si el índice único bloqueó la inserción, avisamos sin enviar otra notificación.
        if (!$creada) {
            return back()->with('ok', 'Servicio ya solicitado');
        }
        return redirect('/panel')->with('ok', 'Solicitud enviada.');
    }

    public function panel()
    {
        // Unimos dos veces users para distinguir al cliente del prestador.
        $pedidos = DB::table('solicitudes')
            ->join('servicios', 'servicios.id', '=', 'solicitudes.servicio_id')
            ->join('users as cliente', 'cliente.id', '=', 'solicitudes.cliente_id')
            ->join('users as autor', 'autor.id', '=', 'servicios.prestador_id')
            ->select('solicitudes.*', 'servicios.titulo', 'servicios.prestador_id',
                'cliente.name as comprador', 'autor.name as profesional',
                'cliente.email as correo_cliente', 'autor.email as correo_autor')
            ->where('cliente_id', auth()->id())
            ->orWhere('prestador_id', auth()->id())
            ->orderByDesc('solicitudes.id')->get();

        return view('panel', compact('pedidos'));
    }

    public function responder(Request $request, int $id)
    {
        $request->validate(['estado' => 'required|in:aceptada,rechazada']);
        $pedido = DB::table('solicitudes')->find($id);
        abort_unless($pedido, 404);
        $servicio = DB::table('servicios')->find($pedido->servicio_id);
        abort_unless($servicio->prestador_id == auth()->id(), 403);

        // El filtro impide cambiar una respuesta ya registrada.
        $cambios = DB::table('solicitudes')->where('id', $id)
            ->where('estado', 'pendiente')->update(['estado' => $request->estado, 'aviso_leido' => false]);

        return back()->with('ok', $cambios ? 'Respuesta guardada.' : 'Ya respondiste.');
    }
}


