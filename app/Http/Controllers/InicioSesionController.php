<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class InicioSesionController extends Controller
{
    public function iniciarSesion(Request $request)
    {
        $request->validate([
            'rol'        => 'required',
            'documento'  => 'required',
            'contrasena' => 'required',
        ], [
            'rol.required'        => 'Debe seleccionar un rol institucional.',
            'documento.required'  => 'Debe ingresar su número de documento.',
            'contrasena.required' => 'Debe ingresar su contraseña.',
        ]);

        // 1. Buscar usuario por documento
        $usuario = User::where('documento', $request->documento)->first();

        if (!$usuario) {
            return back()
                ->withErrors(['documento' => 'El documento ingresado no existe.'])
                ->withInput($request->except('contrasena'));
        }

        // 2. Validar que el rol seleccionado coincida con el rol en la BD
        $rolSeleccionado = strtolower(trim($request->rol));
        $rolRegistrado   = strtolower(trim($usuario->rol ?? ''));

        if ($rolSeleccionado !== $rolRegistrado) {
            return back()
                ->withErrors(['rol' => 'El rol seleccionado no coincide con el usuario ingresado.'])
                ->withInput($request->except('contrasena'));
        }

        // 3. Validar contraseña contra el Hash de la BD
        if (!Hash::check($request->contrasena, $usuario->contrasena)) {
            return back()
                ->withErrors(['contrasena' => 'La contraseña es incorrecta.'])
                ->withInput($request->except('contrasena'));
        }

        // 4. Loguear al usuario solo si cumplió las 3 validaciones
        Auth::login($usuario);
        $request->session()->regenerate();

        // 5. Redireccionar según el rol
        return match ($rolRegistrado) {
            'aprendiz'    => redirect()->route('aprendiz.inicio'),
            'profesional' => redirect()->route('area_apoyo.inicio'),
            'instructor'  => redirect()->route('instructor.inicio'),
            'comite'      => redirect()->route('comite.inicio'),
            default       => redirect()->route('login')->with('error', 'El rol registrado (' . $rolRegistrado . ') no tiene una vista asignada.'),
        };
    }
}