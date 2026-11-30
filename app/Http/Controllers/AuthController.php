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

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required'
        ]);

        // buscar usuario por correo
        $usuario = Usuario::where('correo',$request->correo)->first();

        if (!$usuario || !Hash::check($request->contrasena,$usuario->contrasena)) {
            return back()->with('error', 'Correo o contraseña incorrectos.');
        }

        // guardar datos en sesion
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
}