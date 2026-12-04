<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComiteAcademicoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('buscar');

        // 1. Seguimiento General (ya remitidos a un área)
        $query = DB::table('procesoaconmpaniamento')
            ->leftJoin('area', 'procesoaconmpaniamento.idarea', '=', 'area.idarea')
            ->leftJoin('profesionalcaso', 'procesoaconmpaniamento.idprofesionalcaso', '=', 'profesionalcaso.idprofesionalcaso')
            ->select(
                'procesoaconmpaniamento.*',
                'area.nombre as nombre_area',
                'profesionalcaso.nombre as nombre_profesional'
            )
            ->orderByDesc('procesoaconmpaniamento.idProcesoaconmpaniamento');

        if ($search) {
            $query->where('procesoaconmpaniamento.nombre_aprendiz', 'LIKE', '%' . $search . '%');
        }

        $seguimientos = $query->get();

        // 2. Traer todos los aprendices registrados por instructores (con su ficha, fecha e instructor)
        $todosAprendices = DB::table('programa_ficha as pf')
            ->join('aprendiz as a', 'pf.idAprendiz', '=', 'a.idAprendiz')
            ->join('riesgoacademico as ra', 'pf.idprograma_ficha', '=', 'ra.idprograma_ficha')
            ->leftJoin('instructor as i', 'ra.idInstructor', '=', 'i.idInstructor')
            ->select(
                'a.idAprendiz',
                'a.nombre',
                'a.apellido',
                'a.archivo',
                'pf.ficha',
                'ra.fecha_activacion as created_at',
                'i.nombre as instructor_nombre',
                'i.apellido as instructor_apellido'
            )
            ->orderBy('ra.fecha_activacion', 'asc')
            ->get();

        // Mapa rápido para mostrar instructor y archivo inicial también en Seguimiento General
        $infoPorAprendiz = $todosAprendices->keyBy(function ($a) {
            $nombre = preg_replace('/\s+/', ' ', mb_strtolower(trim(($a->nombre ?? '') . ' ' . ($a->apellido ?? ''))));
            return $nombre . '|' . trim($a->ficha ?? '');
        });

        foreach ($seguimientos as $seg) {
            $nombre = preg_replace('/\s+/', ' ', mb_strtolower(trim($seg->nombre_aprendiz ?? '')));
            $clave = $nombre . '|' . trim($seg->ficha ?? '');
            if (isset($infoPorAprendiz[$clave])) {
                $info = $infoPorAprendiz[$clave];
                $seg->nombre_instructor  = trim(($info->instructor_nombre ?? '') . ' ' . ($info->instructor_apellido ?? ''));
                $seg->archivo_instructor = $info->archivo ?? null;
            }
        }

        // Claves ya remitidas para filtrar "Por Remitir (Pendientes)"
        $clavesRemitidas = $seguimientos->map(function ($s) {
            $nombre = preg_replace('/\s+/', ' ', mb_strtolower(trim($s->nombre_aprendiz ?? '')));
            return $nombre . '|' . trim($s->ficha ?? '');
        })->unique()->toArray();

        $pendientes = $todosAprendices->filter(function ($a) use ($clavesRemitidas, $search) {
            $nombre = preg_replace('/\s+/', ' ', mb_strtolower(trim(($a->nombre ?? '') . ' ' . ($a->apellido ?? ''))));
            $clave = $nombre . '|' . trim($a->ficha ?? '');
            if (in_array($clave, $clavesRemitidas)) {
                return false;
            }
            if ($search && !str_contains($nombre, mb_strtolower($search))) {
                return false;
            }
            return true;
        })->values();

        // 3. Catálogos para el modal de remisión
        $areas = DB::table('area')->get();
        $profesionales = DB::table('profesionalcaso')->get();

        return view('ComiteAcademico.inicio', compact('seguimientos', 'pendientes', 'areas', 'profesionales'));
    }

    public function remitir(Request $request)
    {
        $request->validate([
            'id_aprendiz'       => 'required',
            'idarea'            => 'required',
            'idprofesionalcaso' => 'required',
        ]);

        $aprendiz = DB::table('aprendiz as a')
            ->join('programa_ficha as pf', 'a.idAprendiz', '=', 'pf.idAprendiz')
            ->where('a.idAprendiz', $request->id_aprendiz)
            ->select('a.nombre', 'a.apellido', 'pf.ficha')
            ->first();

        if (!$aprendiz) {
            return back()->withErrors(['error' => 'No se encontró el aprendiz seleccionado.']);
        }

        $idApoyo = $this->resolverApoyoPorArea((int) $request->idarea);
        $fechaActual = now();

        DB::table('procesoaconmpaniamento')->insert([
            'nombre_aprendiz'      => trim(($aprendiz->nombre ?? '') . ' ' . ($aprendiz->apellido ?? '')),
            'ficha'                => $aprendiz->ficha,
            'idarea'               => $request->idarea,
            'idprofesionalcaso'    => $request->idprofesionalcaso,
            'idapoyoinstitucional' => $idApoyo,
            'fecha_inicio'         => $fechaActual,
            'fecha_fin'            => $fechaActual,
            'archivo'              => null,
        ]);

        return back()->with('success', 'Aprendiz remitido correctamente al área de apoyo.');
    }

    /**
     * Busca el apoyo institucional que corresponde al área seleccionada.
     */
    private function resolverApoyoPorArea(int $idArea): int
    {
        $area = DB::table('area')->where('idarea', $idArea)->first();
        $todosApoyos = DB::table('apoyoinstitucional')->get();
        $areaTexto = mb_strtolower($area->nombre ?? '');

        $coincidencia = $todosApoyos->first(function ($apoyo) use ($idArea, $areaTexto) {
            if (isset($apoyo->idarea) && $apoyo->idarea !== null) {
                return (int) $apoyo->idarea === $idArea;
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
            return (int) ($coincidencia->idapoyoinstitucional ?? $coincidencia->idApoyoinstitucional ?? $coincidencia->id ?? 1);
        }

        $primero = $todosApoyos->first();
        return (int) ($primero->idapoyoinstitucional ?? $primero->idApoyoinstitucional ?? $primero->id ?? 1);
    }
}