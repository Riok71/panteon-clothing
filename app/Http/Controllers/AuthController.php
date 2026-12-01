<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    // Valida credenciales e inicia sesión
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->contrasena, $usuario->contrasena)) {
            return back()->with('error', 'Correo o contraseña incorrectos.');
        }

        session([
            'usuario_id' => $usuario->id_usuario,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol' => $usuario->rol
        ]);

        return redirect('/')->with('exito', 'Bienvenido, ' . $usuario->nombre);
    }

    public function registroForm()
    {
        return view('auth.registro');
    }

    // Registra un nuevo cliente y lo deja logueado
    public function registro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'correo' => 'required|email|unique:usuario,correo',
            'contrasena' => 'required|min:6',
            'direccion' => 'nullable|string|max:255'
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'rol' => 'cliente',
            'direccion' => $request->direccion
        ]);

        session([
            'usuario_id' => $usuario->id_usuario,
            'usuario_nombre' => $usuario->nombre,
            'usuario_rol' => $usuario->rol
        ]);

        return redirect('/')->with('exito', 'Cuenta creada correctamente.');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/')->with('exito', 'Sesión cerrada.');
    }

    // Muestra perfil y pedidos del usuario actual
    public function configuracionForm()
    {
        if (!session('usuario_id')) {
            return redirect('/login')->with('error', 'Inicia sesión para ver tu configuración.');
        }

        $usuario = Usuario::find(session('usuario_id'));
        $pedidos = $usuario->pedidos()
            ->with(['detalles.inventario.producto', 'pagos'])
            ->orderByDesc('id_pedido')
            ->get();

        return view('auth.configuracion', compact('usuario', 'pedidos'));
    }

    // Actualiza nombre, correo y dirección
    public function actualizarDatos(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $usuario = Usuario::find(session('usuario_id'));

        $request->validate([
            'nombre' => 'required|string|max:120',
            'correo' => 'required|email|unique:usuario,correo,' . $usuario->id_usuario . ',id_usuario',
            'direccion' => 'nullable|string|max:255'
        ]);

        $usuario->update([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'direccion' => $request->direccion
        ]);

        session(['usuario_nombre' => $usuario->nombre]);

        return back()->with('exito', 'Datos actualizados correctamente.');
    }

    // Cambia la contraseña verificando primero la actual
    public function actualizarContrasena(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $request->validate([
            'contrasena_actual' => 'required',
            'nueva_contrasena' => 'required|min:6|confirmed'
        ]);

        $usuario = Usuario::find(session('usuario_id'));

        if (!Hash::check($request->contrasena_actual, $usuario->contrasena)) {
            return back()->with('error', 'La contraseña actual no es correcta.');
        }

        $usuario->update([
            'contrasena' => Hash::make($request->nueva_contrasena)
        ]);

        return back()->with('exito', 'Contraseña actualizada correctamente.');
    }
}