<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $asignacionesRaw = DB::table('alumnos as a')
            ->leftJoin('inscripciones_alumno_materia as iam', 'iam.alumno_id', '=', 'a.id')
            ->leftJoin('materias as m', function ($join): void {
                $join->on('m.id', '=', 'iam.materia_id')
                    ->whereNull('m.deleted_at');
            })
            ->leftJoin('maestros as t', function ($join): void {
                $join->on('t.id', '=', 'iam.maestro_id')
                    ->whereNull('t.deleted_at');
            })
            ->whereNull('a.deleted_at')
            ->select(
                'a.id as alumno_id',
                'a.nombre as alumno_nombre',
                'a.grado as alumno_grado',
                'm.nombre as materia_nombre',
                't.nombre as maestro_nombre',
                'iam.periodo_escolar',
                'iam.estatus'
            )
            ->orderBy('a.nombre')
            ->orderBy('m.nombre')
            ->get();

        $asignaciones = $asignacionesRaw
            ->groupBy('alumno_id')
            ->map(function ($rows) {
                $first = $rows->first();

                $materias = $rows->pluck('materia_nombre')
                    ->filter()
                    ->unique()
                    ->values();

                $maestros = $rows->pluck('maestro_nombre')
                    ->filter()
                    ->unique()
                    ->values();

                $periodos = $rows->pluck('periodo_escolar')
                    ->filter()
                    ->unique()
                    ->values();

                $estatuses = $rows->pluck('estatus')
                    ->filter()
                    ->unique()
                    ->values();

                $estatusEtiqueta = $estatuses->isEmpty()
                    ? 'Sin registro'
                    : $estatuses->map(fn ($estatus) => str_replace('_', ' ', ucfirst($estatus)))->implode(', ');

                $chipClass = 'warning';
                if ($estatuses->count() === 1) {
                    $chipClass = match ($estatuses->first()) {
                        'inscrito', 'aprobado' => 'success',
                        'baja', 'reprobado' => 'danger',
                        default => 'warning',
                    };
                }

                return (object) [
                    'alumno_id' => $first->alumno_id,
                    'alumno_nombre' => $first->alumno_nombre,
                    'alumno_grado' => $first->alumno_grado,
                    'materia_nombre' => $materias->isNotEmpty() ? $materias->implode(', ') : 'Sin asignar',
                    'maestro_nombre' => $maestros->isNotEmpty() ? $maestros->implode(', ') : 'Sin profesor',
                    'periodo_escolar' => $periodos->isNotEmpty() ? $periodos->implode(', ') : '-',
                    'estatus_etiqueta' => $estatusEtiqueta,
                    'chip_class' => $chipClass,
                ];
            })
            ->values();

        $totalAlumnos = DB::table('alumnos')->whereNull('deleted_at')->count();
        $totalMaterias = DB::table('materias')->whereNull('deleted_at')->count();
        $totalMaestros = DB::table('maestros')->whereNull('deleted_at')->count();
        $alumnosSinAsignacion = DB::table('alumnos as a')
            ->leftJoin('inscripciones_alumno_materia as iam', 'iam.alumno_id', '=', 'a.id')
            ->whereNull('a.deleted_at')
            ->whereNull('iam.id')
            ->count();

        return view('inicio', [
            'asignaciones' => $asignaciones,
            'totalAlumnos' => $totalAlumnos,
            'totalMaterias' => $totalMaterias,
            'totalMaestros' => $totalMaestros,
            'alumnosSinAsignacion' => $alumnosSinAsignacion,
        ]);
    }
}
