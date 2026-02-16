@extends('layouts.panel')

@section('title', 'Crear Materia | Panel')
@section('page_title', 'Nueva materia')
@section('page_subtitle', 'Configura horario, cupo y disponibilidad')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('materias.store') }}" class="panel-grid" data-materia-form novalidate>
            @csrf

            <div class="panel-field">
                <label>Nombre Materia</label>
                <input class="panel-input" type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="120" data-validate="nombre">
                <small class="panel-field-error" data-error-for="nombre">@error('nombre'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Codigo</label>
                <input class="panel-input" type="text" name="codigo" value="{{ old('codigo') }}" required minlength="4" maxlength="12" data-validate="codigo">
                <small class="panel-field-error" data-error-for="codigo">@error('codigo'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Aula</label>
                <input class="panel-input" type="text" name="aula" value="{{ old('aula') }}" required maxlength="60" data-validate="aula">
                <small class="panel-field-error" data-error-for="aula">@error('aula'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Turno</label>
                <select class="panel-select" name="turno" required data-validate="turno">
                    <option value="">Selecciona una opcion</option>
                    <option value="matutino" @selected(old('turno') === 'matutino')>Matutino</option>
                    <option value="vespertino" @selected(old('turno') === 'vespertino')>Vespertino</option>
                    <option value="nocturno" @selected(old('turno') === 'nocturno')>Nocturno</option>
                </select>
                <small class="panel-field-error" data-error-for="turno">@error('turno'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Hora inicio</label>
                <input class="panel-input" type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required data-validate="hora_inicio">
                <small class="panel-field-error" data-error-for="hora_inicio">@error('hora_inicio'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Hora fin</label>
                <input class="panel-input" type="time" name="hora_fin" value="{{ old('hora_fin') }}" required data-validate="hora_fin">
                <small class="panel-field-error" data-error-for="hora_fin">@error('hora_fin'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Cupo maximo</label>
                <input class="panel-input" type="number" name="cupo_maximo" value="{{ old('cupo_maximo', 30) }}" required min="1" max="200" data-validate="cupo_maximo">
                <small class="panel-field-error" data-error-for="cupo_maximo">@error('cupo_maximo'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Activa</label>
                <label>
                    <input type="hidden" name="esta_activa" value="0">
                    <input type="checkbox" name="esta_activa" value="1" @checked(old('esta_activa', 1) == 1) data-validate="esta_activa"> Si
                </label>
                <small class="panel-field-error" data-error-for="esta_activa">@error('esta_activa'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Descripcion</label>
                <textarea class="panel-textarea" name="descripcion" required minlength="20" maxlength="1000" data-validate="descripcion">{{ old('descripcion') }}</textarea>
                <small class="panel-field-error" data-error-for="descripcion">@error('descripcion'){{ $message }}@enderror</small>
            </div>

            <div class="panel-actions full">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('materias.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </section>
@endsection
