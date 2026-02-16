@extends('layouts.panel')

@section('title', 'Detalle Alumno | Panel')
@section('page_title', 'Detalle de alumno')
@section('page_subtitle', 'Vista completa del registro academico')

@section('content')
    <section class="panel-card">
        <div class="panel-data-list">
            <div class="panel-data-item"><strong>Nombre</strong>{{ $alumno->nombre }}</div>
            <div class="panel-data-item"><strong>Codigo</strong>{{ $alumno->codigo_alumno }}</div>
            <div class="panel-data-item"><strong>Grado</strong>{{ $alumno->grado }}</div>
            <div class="panel-data-item"><strong>Edad</strong>{{ $alumno->edad }}</div>
            <div class="panel-data-item"><strong>Fecha nacimiento</strong>{{ optional($alumno->fecha_nacimiento)->format('d/m/Y') ?: '-' }}</div>
            <div class="panel-data-item"><strong>Correo</strong>{{ $alumno->correo_electronico ?: '-' }}</div>
            <div class="panel-data-item"><strong>Telefono</strong>{{ $alumno->telefono ?: '-' }}</div>
            <div class="panel-data-item"><strong>Estatus</strong>{{ ucfirst($alumno->estatus) }}</div>
            <div class="panel-data-item"><strong>Fecha inscripcion</strong>{{ optional($alumno->fecha_inscripcion)->format('d/m/Y') ?: '-' }}</div>
            <div class="panel-data-item"><strong>Direccion</strong>{{ $alumno->direccion ?: '-' }}</div>
            <div class="panel-data-item"><strong>Notas</strong>{{ $alumno->notas ?: '-' }}</div>
            <div class="panel-data-item" style="grid-column: 1 / -1;">
                <strong>Materias asignadas</strong>
                @if ($alumno->materias->isEmpty())
                    Sin materias
                @else
                    {{ $alumno->materias->pluck('nombre')->implode(', ') }}
                @endif
            </div>
        </div>

        <div class="panel-actions" style="margin-top:14px;">
            <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </section>
@endsection
