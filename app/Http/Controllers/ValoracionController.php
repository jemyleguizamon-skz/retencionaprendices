<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ValoracionController extends Controller
{
    /**
     * Obtiene el registro del profesional autenticado (idprofesionalcaso y area_idarea).
     */
    private function obtenerProfesionalSesion()
    {
        $nombreRealSesion = 'Profesional SENA';

        if (Auth::check()) {
            $user = Auth::user();
            $primerNombre = $user->name ?? $user->nombre ?? $user->nombres ?? '';
            $apellido     = $user->lastname ?? $user->apellido ?? $user->apellidos ?? '';
            $completo     = trim($primerNombre . ' ' . $apellido);

            if ($completo !== '') {
                $nombreRealSesion = $completo;
            }
        }

        $profesional = DB::table('profesionalcaso')
            ->leftJoin('area', 'profesionalcaso.area_idarea', '=', 'area.idarea')
            ->select(
                'profesionalcaso.idprofesionalcaso',
                'profesionalcaso.nombre',
                'profesionalcaso.area_idarea',
                'area.nombre as area_nombre'
            )
            ->whereRaw('LOWER(TRIM(profesionalcaso.nombre)) = ?', [mb_strtolower(trim($nombreRealSesion))])
            ->first();

        if ($profesional && $profesional->area_idarea) {
            return $profesional;
        }

        $areaDefault = DB::table('area')
            ->where('nombre', 'LIKE', '%psicolog%')
            ->first() ?? DB::table('area')->first();

        $areaId = $areaDefault ? $areaDefault->idarea : 1;

        if ($profesional) {
            DB::table('profesionalcaso')
                ->where('idprofesionalcaso', $profesional->idprofesionalcaso)
                ->update(['area_idarea' => $areaId]);

            $profesional->area_idarea = $areaId;
            $profesional->area_nombre = $areaDefault->nombre ?? 'Área de Apoyo';
            return $profesional;
        }

        $nuevoId = DB::table('profesionalcaso')->insertGetId([
            'nombre'      => $nombreRealSesion,
            'area_idarea' => $areaId,
        ]);

        return (object) [
            'idprofesionalcaso' => $nuevoId,
            'nombre'            => $nombreRealSesion,
            'area_idarea'       => $areaId,
            'area_nombre'       => $areaDefault->nombre ?? 'Área de Apoyo',
        ];
    }

    /**
     * Resuelve automáticamente el idapoyoinstitucional según el área del profesional.
     */
    private function obtenerApoyoPorDefecto($profesional): int
    {
        $todosApoyos = DB::table('apoyoinstitucional')->get();
        $areaTexto = mb_strtolower($profesional->area_nombre ?? '');

        $coincidencia = $todosApoyos->first(function ($apoyo) use ($profesional, $areaTexto) {
            if (isset($apoyo->idarea) && $apoyo->idarea !== null) {
                return (int) $apoyo->idarea === (int) $profesional->area_idarea;
            }

            $tipo = mb_strtolower($apoyo->tipo ?? '');
            if (str_contains($areaTexto, 'psicolog')) {
                return str_contains($tipo, 'psicosocial') || str_contains($tipo, 'psicolog') || str_contains($tipo, 'emocional');
            }
            if (str_contains($areaTexto, 'capellan') || str_contains($areaTexto, 'espiritual')) {
                return str_contains($tipo, 'espiritual') || str_contains($tipo, 'capellan');
            }
            if (str_contains($areaTexto, 'enfermer') || str_contains($areaTexto, 'salud')) {
                return str_contains($tipo, 'salud') || str_contains($tipo, 'enfermer');
            }
            if (str_contains($areaTexto, 'bienestar') || str_contains($areaTexto, 'econom')) {
                return str_contains($tipo, 'sostenimiento') || str_contains($tipo, 'monitor') || str_contains($tipo, 'bienestar');
            }

            return false;
        });

        if ($coincidencia) {
            return (int) $coincidencia->idapoyoinstitucional;
        }

        $primerApoyo = $todosApoyos->first();
        return $primerApoyo ? (int) $primerApoyo->idapoyoinstitucional : 1;
    }

    /**
     * INICIO (/area-apoyo/inicio): Muestra la tabla de valoraciones del profesional.
     */
    public function create(Request $request)
    {
        $profesional = $this->obtenerProfesionalSesion();
        $search = $request->input('buscar');

        $query = DB::table('procesoaconmpaniamento')
            ->join('area', 'procesoaconmpaniamento.idarea', '=', 'area.idarea')
            ->leftJoin('apoyoinstitucional', 'procesoaconmpaniamento.idapoyoinstitucional', '=', 'apoyoinstitucional.idapoyoinstitucional')
            ->select(
                'procesoaconmpaniamento.*',
                'area.nombre as area_nombre',
                'apoyoinstitucional.tipo as apoyo_nombre'
            )
            ->where('procesoaconmpaniamento.idprofesionalcaso', $profesional->idprofesionalcaso);

        if ($search) {
            $query->where('procesoaconmpaniamento.nombre_aprendiz', 'LIKE', '%' . $search . '%');
        }

        $valoraciones = $query->orderBy('procesoaconmpaniamento.fecha_inicio', 'desc')->get();
        $areaAsignada = $profesional->area_nombre ?? 'Área de Apoyo';

        return view('AreaApoyo.inicio', compact('valoraciones', 'areaAsignada'));
    }

    /**
     * FORMULARIO (/area-apoyo/mis-valoraciones): Muestra el formulario de registro.
     */
    public function indexHistorial()
    {
        $profesional = $this->obtenerProfesionalSesion();

        $aprendicesInstructor = DB::table('programa_ficha')
            ->join('aprendiz', 'programa_ficha.idAprendiz', '=', 'aprendiz.idAprendiz')
            ->select(
                DB::raw("CONCAT(aprendiz.nombre, ' ', aprendiz.apellido) as nombre"),
                'programa_ficha.ficha'
            )
            ->distinct()
            ->orderBy('nombre', 'asc')
            ->get();

        $fichas = $aprendicesInstructor->pluck('ficha')->unique()->sort()->values();
        $areaAsignada = $profesional->area_nombre ?? 'Área de Apoyo';

        return view('AreaApoyo.historial', compact('fichas', 'aprendicesInstructor', 'areaAsignada'));
    }

    public function storeHistorial(Request $request)
    {
        $request->validate([
            'ficha'               => 'required',
            'nombre_aprendiz'     => 'required|string',
            'fecha_inicio'        => 'required|date',
            'archivo_seguimiento' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $profesional = $this->obtenerProfesionalSesion();
        $idApoyoDefault = $this->obtenerApoyoPorDefecto($profesional);

        $rutaArchivo = null;
        if ($request->hasFile('archivo_seguimiento')) {
            $rutaArchivo = $request->file('archivo_seguimiento')->store('seguimientos', 'public');
        }

        DB::table('procesoaconmpaniamento')->insert([
            'nombre_aprendiz'      => $request->nombre_aprendiz,
            'ficha'                => $request->ficha,
            'idarea'               => $profesional->area_idarea,
            'idapoyoinstitucional' => $idApoyoDefault,
            'fecha_inicio'         => $request->fecha_inicio,
            'fecha_fin'            => $request->fecha_inicio,
            'idprofesionalcaso'    => $profesional->idprofesionalcaso,
            'archivo'              => $rutaArchivo,
        ]);

        return redirect()->route('area_apoyo.inicio')->with('success', 'Valoración guardada exitosamente.');
    }

    public function storeProfesional(Request $request)
    {
        $request->validate([
            'profesional' => 'required|string',
            'area'        => 'required',
        ]);

        DB::table('profesionalcaso')->insert([
            'nombre'      => $request->profesional,
            'area_idarea' => $request->area,
        ]);

        return back()->with('success', 'Profesional registrado correctamente.');
    }

    public function edit($id)
    {
        $valoracion = DB::table('procesoaconmpaniamento')
            ->where('idProcesoaconmpaniamento', $id)
            ->first();

        if (!$valoracion) {
            return redirect()->route('area_apoyo.inicio')->with('error', 'Registro no encontrado.');
        }

        $aprendicesInstructor = DB::table('programa_ficha')
            ->join('aprendiz', 'programa_ficha.idAprendiz', '=', 'aprendiz.idAprendiz')
            ->select(
                DB::raw("CONCAT(aprendiz.nombre, ' ', aprendiz.apellido) as nombre"),
                'programa_ficha.ficha'
            )
            ->distinct()
            ->orderBy('nombre', 'asc')
            ->get();

        $fichas = $aprendicesInstructor->pluck('ficha')->unique()->sort()->values();

        $areas = DB::table('area')
            ->select('idarea', 'nombre')
            ->get();

        $apoyos = DB::table('apoyoinstitucional')->get();

        return view('AreaApoyo.editar', compact('valoracion', 'fichas', 'aprendicesInstructor', 'areas', 'apoyos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ficha'               => 'required',
            'nombre_aprendiz'     => 'required|string',
            'fecha_inicio'        => 'required|date',
            'archivo_seguimiento' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $valoracion = DB::table('procesoaconmpaniamento')
            ->where('idProcesoaconmpaniamento', $id)
            ->first();

        if (!$valoracion) {
            return redirect()->route('area_apoyo.inicio')->with('error', 'Registro no encontrado.');
        }

        $profesional = $this->obtenerProfesionalSesion();
        $rutaArchivo = $valoracion->archivo;

        if ($request->hasFile('archivo_seguimiento')) {
            $rutaArchivo = $request->file('archivo_seguimiento')->store('seguimientos', 'public');
        }

        DB::table('procesoaconmpaniamento')
            ->where('idProcesoaconmpaniamento', $id)
            ->update([
                'nombre_aprendiz'      => $request->nombre_aprendiz,
                'ficha'                => $request->ficha,
                'idarea'               => $request->nombre_area ?? $profesional->area_idarea,
                'idapoyoinstitucional' => $request->idapoyoinstitucional ?? $valoracion->idapoyoinstitucional,
                'fecha_inicio'         => $request->fecha_inicio,
                'fecha_fin'            => $request->fecha_inicio,
                'archivo'              => $rutaArchivo,
            ]);

        return redirect()->route('area_apoyo.inicio')->with('success', 'Valoración actualizada exitosamente.');
    }
}