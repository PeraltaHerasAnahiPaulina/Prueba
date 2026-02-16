@extends('layouts.panel')

@section('title', 'Editar Materia | Panel')
@section('page_title', 'Editar materia')
@section('page_subtitle', 'Ajusta horarios, capacidad y cupos disponibles')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('materias.update', $materia) }}" class="panel-grid" data-materia-form novalidate>
            @csrf
            @method('PUT')

            <div class="panel-field">
                <label>Nombre</label>
                <input class="panel-input" type="text" name="nombre" value="{{ old('nombre', $materia->nombre) }}" required maxlength="120" data-validate="nombre">
                <small class="panel-field-error" data-error-for="nombre">@error('nombre'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Codigo</label>
                <input class="panel-input" type="text" name="codigo" value="{{ old('codigo', $materia->codigo) }}" required minlength="4" maxlength="12" data-validate="codigo">
                <small class="panel-field-error" data-error-for="codigo">@error('codigo'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Aula</label>
                <input class="panel-input" type="text" name="aula" value="{{ old('aula', $materia->aula) }}" required maxlength="60" data-validate="aula">
                <small class="panel-field-error" data-error-for="aula">@error('aula'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Turno</label>
                <select class="panel-select" name="turno" required data-validate="turno">
                    <option value="">Selecciona una opcion</option>
                    <option value="matutino" @selected(old('turno', $materia->turno) === 'matutino')>Matutino</option>
                    <option value="vespertino" @selected(old('turno', $materia->turno) === 'vespertino')>Vespertino</option>
                    <option value="nocturno" @selected(old('turno', $materia->turno) === 'nocturno')>Nocturno</option>
                </select>
                <small class="panel-field-error" data-error-for="turno">@error('turno'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Hora inicio</label>
                <input class="panel-input" type="time" name="hora_inicio" value="{{ old('hora_inicio', substr((string) $materia->hora_inicio, 0, 5)) }}" required data-validate="hora_inicio">
                <small class="panel-field-error" data-error-for="hora_inicio">@error('hora_inicio'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Hora fin</label>
                <input class="panel-input" type="time" name="hora_fin" value="{{ old('hora_fin', substr((string) $materia->hora_fin, 0, 5)) }}" required data-validate="hora_fin">
                <small class="panel-field-error" data-error-for="hora_fin">@error('hora_fin'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Cupo maximo</label>
                <input class="panel-input" type="number" name="cupo_maximo" value="{{ old('cupo_maximo', $materia->cupo_maximo) }}" required min="1" max="200" data-validate="cupo_maximo">
                <small class="panel-field-error" data-error-for="cupo_maximo">@error('cupo_maximo'){{ $message }}@enderror</small>
                <small class="panel-empty-note">Inscritos actualmente: {{ $inscritosCount }}</small>
            </div>
            <div class="panel-field">
                <label>Activa</label>
                <label>
                    <input type="hidden" name="esta_activa" value="0">
                    <input type="checkbox" name="esta_activa" value="1" @checked(old('esta_activa', $materia->esta_activa) == 1) data-validate="esta_activa"> Si
                </label>
                <small class="panel-field-error" data-error-for="esta_activa">@error('esta_activa'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Descripcion</label>
                <textarea class="panel-textarea" name="descripcion" required minlength="20" maxlength="1000" data-validate="descripcion">{{ old('descripcion', $materia->descripcion) }}</textarea>
                <small class="panel-field-error" data-error-for="descripcion">@error('descripcion'){{ $message }}@enderror</small>
            </div>

            <div class="panel-actions full">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('materias.show', $materia) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
