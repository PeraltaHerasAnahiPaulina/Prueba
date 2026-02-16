@extends('layouts.panel')

@section('title', 'Alumnos | Panel')
@section('page_title', 'Alumnos')
@section('page_subtitle', 'Control de estudiantes, grado y materias asignadas')

@section('content')
    <section class="panel-card" data-table-root>
        <div class="panel-toolbar">
            <div class="panel-actions">
                <input type="search" class="panel-input panel-search-input" data-table-search placeholder="Buscar alumno, codigo o grado...">
                <select class="panel-select panel-per-page" data-table-per-page>
                    <option value="8">8 por pagina</option>
                    <option value="12">12 por pagina</option>
                    <option value="20">20 por pagina</option>
                </select>
            </div>
            <a href="{{ route('alumnos.create') }}" class="btn btn-primary">
                <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Nuevo alumno</span>
            </a>
        </div>

        <div class="panel-table-wrap">
            <table class="panel-table">
                <thead>
                    <tr>
                        <th data-sort="0">Nombre</th>
                        <th data-sort="1">Codigo</th>
                        <th data-sort="2">Grado</th>
                        <th data-sort="3">Materias</th>
                        <th data-sort="4">Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alumnos as $alumno)
                        <tr data-row>
                            <td>{{ $alumno->nombre }}</td>
                            <td>{{ $alumno->codigo_alumno }}</td>
                            <td>{{ $alumno->grado }}</td>
                            <td>
                                @if ($alumno->materias->isEmpty())
                                    Sin materias
                                @else
                                    {{ $alumno->materias->pluck('nombre')->take(2)->implode(', ') }}@if($alumno->materias->count() > 2) +{{ $alumno->materias->count() - 2 }}@endif
                                @endif
                            </td>
                            <td>
                                <span class="panel-chip {{ $alumno->estatus === 'activo' ? 'success' : ($alumno->estatus === 'suspendido' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($alumno->estatus) }}
                                </span>
                            </td>
                            <td>
                                <div class="panel-table-actions">
                                    <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-secondary">
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="2"/>
                                            <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        <span>Ver</span>
                                    </a>
                                    <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-secondary">
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 20h4l10-10-4-4L4 16v4Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="m12 6 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        <span>Editar</span>
                                    </a>
                                    <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST" data-confirm-delete data-confirm-message="Estas seguro de eliminar este alumno?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M4 7h16M9 7V5h6v2M8 7l1 12h6l1-12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span>Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-empty-row hidden>
                        <td colspan="6">No se encontraron resultados.</td>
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
