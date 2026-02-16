@extends('layouts.panel')

@section('title', 'Inicio | Panel')
@section('page_title', 'Panel de inicio')
@section('page_subtitle', 'Resumen de alumnos, materias y profesores asignados')

@section('content')
    <section class="stats-grid">
        <article class="panel-card stat-card">
            <div class="stat-icon bg-aqua">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M16 19a4 4 0 0 0-8 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="2"/>
                </svg>
            </div>
            <p class="stat-value">{{ $totalAlumnos }}</p>
            <p class="stat-label">Total alumnos</p>
        </article>

        <article class="panel-card stat-card">
            <div class="stat-icon bg-amber">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 4.5A1.5 1.5 0 0 1 6.5 3h11A1.5 1.5 0 0 1 19 4.5v15a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19.5v-15Z" stroke="currentColor" stroke-width="2"/>
                    <path d="M9 7h6M9 11h6M9 15h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="stat-value">{{ $totalMaterias }}</p>
            <p class="stat-label">Materias activas</p>
        </article>

        <article class="panel-card stat-card">
            <div class="stat-icon bg-violet">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7.5L12 4l8 3.5-8 3.5-8-3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M8 10.5V14c0 2 2.2 3.5 4 3.5s4-1.5 4-3.5v-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="stat-value">{{ $totalMaestros }}</p>
            <p class="stat-label">Maestros registrados</p>
        </article>

        <article class="panel-card stat-card">
            <div class="stat-icon bg-rose">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                    <path d="m8.5 8.5 7 7m0-7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="stat-value">{{ $alumnosSinAsignacion }}</p>
            <p class="stat-label">Alumnos sin materia</p>
        </article>
    </section>

    <section class="panel-card" data-table-root>
        <div class="panel-toolbar">
            <div class="panel-actions">
                <input type="search" class="panel-input panel-search-input" data-table-search placeholder="Buscar alumno, materia o profesor...">
                <select class="panel-select panel-per-page" data-table-per-page>
                    <option value="8">8 por pagina</option>
                    <option value="12">12 por pagina</option>
                    <option value="20">20 por pagina</option>
                </select>
            </div>
            <div class="table-title">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 5.5A2.5 2.5 0 0 1 5.5 3h13A2.5 2.5 0 0 1 21 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 18.5v-13Z" stroke="currentColor" stroke-width="2"/>
                    <path d="M3 9h18M9 9v12" stroke="currentColor" stroke-width="2"/>
                </svg>
                <strong>Alumno - Materia - Profesor</strong>
            </div>
        </div>

        <div class="panel-table-wrap">
            <table class="panel-table">
                <thead>
                    <tr>
                        <th data-sort="0">Alumno</th>
                        <th data-sort="1">Grado</th>
                        <th data-sort="2">Materia</th>
                        <th data-sort="3">Profesor</th>
                        <th data-sort="4">Periodo</th>
                        <th data-sort="5">Estatus</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($asignaciones as $item)
                        <tr data-row>
                            <td>{{ $item->alumno_nombre }}</td>
                            <td>{{ $item->alumno_grado }}</td>
                            <td>{{ $item->materia_nombre }}</td>
                            <td>{{ $item->maestro_nombre }}</td>
                            <td>{{ $item->periodo_escolar }}</td>
                            <td>
                                <span class="panel-chip {{ $item->chip_class }}">{{ $item->estatus_etiqueta }}</span>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-empty-row hidden>
                        <td colspan="6">No hay datos para mostrar.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="panel-pagination">
            <p class="panel-page-info" data-page-info></p>
            <div class="panel-page-controls">
                <button type="button" class="btn btn-secondary" data-page-prev>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Anterior</span>
                </button>
                <button type="button" class="btn btn-secondary" data-page-next>
                    <span>Siguiente</span>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>
@endsection
