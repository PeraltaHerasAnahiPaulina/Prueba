@extends('layouts.panel')

@section('title', 'Crear Maestro | Panel')
@section('page_title', 'Nuevo maestro')
@section('page_subtitle', 'Alta de personal docente')

@section('content')
    <section class="panel-card">
        <form method="POST" action="{{ route('maestros.store') }}" class="panel-grid" data-maestro-form novalidate>
            @csrf

            <div class="panel-field">
                <label>Nombre completo</label>
                <input class="panel-input" type="text" name="nombre" value="{{ old('nombre') }}" required maxlength="120" autocomplete="name" data-validate="nombre">
                <small class="panel-field-error" data-error-for="nombre">@error('nombre'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Codigo empleado</label>
                <input class="panel-input" type="text" name="codigo_empleado" value="{{ old('codigo_empleado') }}" required minlength="8" maxlength="8" autocomplete="off" data-validate="codigo_empleado">
                <small class="panel-field-error" data-error-for="codigo_empleado">@error('codigo_empleado'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Correo</label>
                <input class="panel-input" type="email" name="correo_electronico" value="{{ old('correo_electronico') }}" required maxlength="255" autocomplete="email" data-validate="correo_electronico">
                <small class="panel-field-error" data-error-for="correo_electronico">@error('correo_electronico'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Telefono</label>
                <input class="panel-input" type="text" name="telefono" value="{{ old('telefono') }}" required minlength="10" maxlength="10" inputmode="numeric" autocomplete="tel" data-validate="telefono">
                <small class="panel-field-error" data-error-for="telefono">@error('telefono'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Materia asignada</label>
                <select class="panel-select" name="materia_id" required data-validate="materia_id">
                    <option value="">Selecciona una materia</option>
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}" @selected((string) old('materia_id') === (string) $materia->id)>{{ $materia->nombre }}</option>
                    @endforeach
                </select>
                <small class="panel-field-error" data-error-for="materia_id">@error('materia_id'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Fecha contratacion</label>
                <input class="panel-input" type="date" name="fecha_contratacion" value="{{ old('fecha_contratacion') }}" required max="{{ now()->format('Y-m-d') }}" data-validate="fecha_contratacion">
                <small class="panel-field-error" data-error-for="fecha_contratacion">@error('fecha_contratacion'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Estatus</label>
                <select class="panel-select" name="estatus" required data-validate="estatus">
                    <option value="">Selecciona una opción</option>
                    <option value="activo" @selected(old('estatus') === 'activo')>Activo</option>
                    <option value="inactivo" @selected(old('estatus') === 'inactivo')>Inactivo</option>
                    <option value="en_licencia" @selected(old('estatus') === 'en_licencia')>En licencia</option>
                </select>
                <small class="panel-field-error" data-error-for="estatus">@error('estatus'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Biografia</label>
                <textarea class="panel-textarea" name="biografia" required minlength="20" maxlength="1000" data-validate="biografia">{{ old('biografia') }}</textarea>
                <small class="panel-field-error" data-error-for="biografia">@error('biografia'){{ $message }}@enderror</small>
            </div>

            <div class="panel-actions full">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('maestros.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </section>
@endsection
