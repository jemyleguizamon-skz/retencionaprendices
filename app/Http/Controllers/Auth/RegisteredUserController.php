<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validar los campos
        $request->validate([
            'nombre'     => ['required', 'string', 'max:255'],
            'apellido'   => ['required', 'string', 'max:255'],
            'documento'  => ['required', 'string', 'max:50', 'unique:usuario,documento'],
            'contrasena' => ['required', 'string', 'min:6', 'confirmed'],
            'rol'        => ['required', 'string', 'in:instructor,profesional,comite'],
            'tipo_area'  => ['required_if:rol,profesional', 'nullable', 'in:psicologia,enfermeria,capellania,bienestar'],
        ], [
            'tipo_area.required_if' => 'Debe seleccionar si pertenece a Psicología, Enfermería, Capellanía o Bienestar al aprendiz.',
        ]);

        // 2. Crear el usuario en la tabla 'usuario' con estado 'activo' por defecto
        $user = User::create([
            'nombre'     => $request->nombre,
            'apellido'   => $request->apellido,
            'documento'  => $request->documento,
            'contrasena' => Hash::make($request->contrasena),
            'estado'     => 'activo',
            'rol'        => $request->rol,
        ]);

        $rolNormalizado = trim(strtolower($user->rol));

        // Guardar en la tabla 'instructor' si el rol es instructor
        if ($rolNormalizado === 'instructor') {
            DB::table('instructor')->insert([
                'nombre'    => $user->nombre,
                'apellido'  => $user->apellido,
                'documento' => $user->documento,
                'ficha'     => 'Sin Asignar',
            ]);
        }

        // Guardar en la tabla 'profesionalcaso' si el rol es Área de apoyo ('profesional')
        if ($rolNormalizado === 'profesional') {
            $idArea = $this->resolverIdArea($request->tipo_area);

            DB::table('profesionalcaso')->insert([
                'nombre'      => trim($user->nombre . ' ' . $user->apellido),
                'area_idarea' => $idArea,
            ]);
        }

        event(new Registered($user));

        // 3. Iniciar sesión automáticamente
        Auth::login($user);

        // 4. Redirigir según el rol
        return match ($rolNormalizado) {
            'aprendiz'    => redirect()->route('aprendiz.inicio'),
            'profesional' => redirect()->route('area_apoyo.inicio'),
            'instructor'  => redirect()->route('instructor.inicio'),
            'comite'      => redirect()->route('comite.inicio'),
            default       => redirect()->route('login'),
        };
    }

    /**
     * Busca el idarea correspondiente en la tabla 'area' o lo crea si no existe.
     */
    private function resolverIdArea(?string $tipoArea): int
    {
        $mapa = [
            'psicologia' => ['patron' => '%psicolog%',  'nombre_default' => 'Psicología y Apoyo Emocional'],
            'enfermeria' => ['patron' => '%enfermer%',  'nombre_default' => 'Enfermería'],
            'capellania' => ['patron' => '%capellan%',  'nombre_default' => 'Capellanía y Guía Espiritual'],
            'bienestar'  => ['patron' => '%bienestar%', 'nombre_default' => 'Bienestar al Aprendiz'],
        ];

        $config = $mapa[$tipoArea] ?? $mapa['bienestar'];

        $area = DB::table('area')
            ->where('nombre', 'LIKE', $config['patron'])
            ->first();

        if ($area) {
            return (int) $area->idarea;
        }

        return (int) DB::table('area')->insertGetId([
            'nombre' => $config['nombre_default'],
        ]);
    }
}