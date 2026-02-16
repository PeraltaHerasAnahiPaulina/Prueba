@extends('layouts.panel')

@section('title', 'Detalle Maestro | Panel')
@section('page_title', 'Detalle de maestro')
@section('page_subtitle', 'Ficha del docente y datos de contacto')

@section('content')
    <section class="panel-card">
        <div class="panel-data-list">
            <div class="panel-data-item"><strong>Nombre</strong>{{ $maestro->nombre }}</div>
            <div class="panel-data-item"><strong>Codigo empleado</strong>{{ $maestro->codigo_empleado }}</div>
            <div class="panel-data-item"><strong>Correo</strong>{{ $maestro->correo_electronico ?: '-' }}</div>
            <div class="panel-data-item"><strong>Telefono</strong>{{ $maestro->telefono ?: '-' }}</div>
            <div class="panel-data-item"><strong>Materia asignada</strong>{{ optional($maestro->materias->first())->nombre ?: 'Sin materia' }}</div>
            <div class="panel-data-item"><strong>Fecha contratacion</strong>{{ optional($maestro->fecha_contratacion)->format('d/m/Y') ?: '-' }}</div>
            <div class="panel-data-item"><strong>Estatus</strong>{{ str_replace('_', ' ', ucfirst($maestro->estatus)) }}</div>
            <div class="panel-data-item" style="grid-column: 1 / -1;"><strong>Biografia</strong>{{ $maestro->biografia ?: '-' }}</div>
        </div>

        <div class="panel-actions" style="margin-top:14px;">
            <a href="{{ route('maestros.edit', $maestro) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('maestros.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </section>
@endsection
