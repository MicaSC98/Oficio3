<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CuentaController extends Controller
{
    public function perfil(int $id)
    {
        // El perfil público solo muestra la presentación y el portafolio.
        $persona = User::select('id', 'name', 'presentacion', 'created_at')->findOrFail($id);
        $trabajos = \Illuminate\Support\Facades\DB::table('servicios')
            ->where('prestador_id', $id)->orderByDesc('id')->get();
        return view('perfil', compact('persona', 'trabajos'));
    }

    public function guardarPerfil(Request $request)
    {
        $request->validate(['presentacion' => 'nullable|string|max:350']);
        // La sesión define qué cuenta se modifica, nunca el formulario.
        $usuario = $request->user();
        $usuario->presentacion = $request->presentacion;
        $usuario->save();
        return redirect('/perfil/'.$usuario->id)->with('ok', 'Perfil actualizado.');
    }

    public function formulario()
    {
        return view('cuenta');
    }

    public function registro(Request $request)
    {
        // El modelo User aplica la conversión hashed para guardar el hash de la contraseña.
        $datos = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|max:150|unique:users',
            'password' => 'required|string|min:8|max:72',
        ]);

        Auth::login(User::create($datos));
        $request->session()->regenerate();
        return redirect('/');
    }

    public function ingresar(Request $request)
    {
        // Auth compara la contraseña ingresada con el hash guardado.
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors('Revisá tu correo y contraseña.');
        }
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

