@extends('layouts.panel')

@section('title', 'Detalle Materia | Panel')
@section('page_title', 'Detalle de materia')
@section('page_subtitle', 'Vista del plan y disponibilidad')

@section('content')
    <section class="panel-card">
        <div class="panel-data-list">
            <div class="panel-data-item"><strong>Nombre</strong>{{ $materia->nombre }}</div>
            <div class="panel-data-item"><strong>Codigo</strong>{{ $materia->codigo }}</div>
            <div class="panel-data-item"><strong>Aula</strong>{{ $materia->aula ?: '-' }}</div>
            <div class="panel-data-item"><strong>Horario</strong>{{ $materia->hora_inicio }} - {{ $materia->hora_fin }}</div>
            <div class="panel-data-item"><strong>Turno</strong>{{ ucfirst($materia->turno) }}</div>
            <div class="panel-data-item"><strong>Cupo maximo</strong>{{ $materia->cupo_maximo }}</div>
            <div class="panel-data-item"><strong>Alumnos inscritos</strong>{{ $inscritosCount }}</div>
            <div class="panel-data-item"><strong>Cupo disponible</strong>{{ $cupoDisponible }}</div>
            <div class="panel-data-item"><strong>Activa</strong>{{ $materia->esta_activa ? 'Si' : 'No' }}</div>
            <div class="panel-data-item" style="grid-column: 1 / -1;"><strong>Descripcion</strong>{{ $materia->descripcion ?: '-' }}</div>
        </div>

        <div class="panel-actions" style="margin-top:14px;">
            <a href="{{ route('materias.edit', $materia) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('materias.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </section>
@endsection
