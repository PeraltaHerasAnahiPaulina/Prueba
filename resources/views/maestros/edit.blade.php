@extends('layouts.panel')

@section('title', 'Editar Maestro | Panel')
@section('page_title', 'Editar maestro')
@section('page_subtitle', 'Actualiza informacion del docente')

@section('content')
    <section class="panel-card">
        @php
            $materiaSeleccionada = old('materia_id', optional($maestro->materias->first())->id);
        @endphp
        <form method="POST" action="{{ route('maestros.update', $maestro) }}" class="panel-grid" data-maestro-form novalidate>
            @csrf
            @method('PUT')

            <div class="panel-field">
                <label>Nombre</label>
                <input class="panel-input" type="text" name="nombre" value="{{ old('nombre', $maestro->nombre) }}" required maxlength="120" autocomplete="name" data-validate="nombre">
                <small class="panel-field-error" data-error-for="nombre">@error('nombre'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Codigo empleado</label>
                <input class="panel-input" type="text" name="codigo_empleado" value="{{ old('codigo_empleado', $maestro->codigo_empleado) }}" required minlength="8" maxlength="8" autocomplete="off" data-validate="codigo_empleado">
                <small class="panel-field-error" data-error-for="codigo_empleado">@error('codigo_empleado'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Correo</label>
                <input class="panel-input" type="email" name="correo_electronico" value="{{ old('correo_electronico', $maestro->correo_electronico) }}" required maxlength="255" autocomplete="email" data-validate="correo_electronico">
                <small class="panel-field-error" data-error-for="correo_electronico">@error('correo_electronico'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Telefono</label>
                <input class="panel-input" type="text" name="telefono" value="{{ old('telefono', $maestro->telefono) }}" required minlength="10" maxlength="10" inputmode="numeric" autocomplete="tel" data-validate="telefono">
                <small class="panel-field-error" data-error-for="telefono">@error('telefono'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Materia asignada</label>
                <select class="panel-select" name="materia_id" required data-validate="materia_id">
                    <option value="">Selecciona una materia</option>
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}" @selected((string) $materiaSeleccionada === (string) $materia->id)>{{ $materia->nombre }}</option>
                    @endforeach
                </select>
                <small class="panel-field-error" data-error-for="materia_id">@error('materia_id'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Fecha contratacion</label>
                <input class="panel-input" type="date" name="fecha_contratacion" value="{{ old('fecha_contratacion', optional($maestro->fecha_contratacion)->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}" data-validate="fecha_contratacion">
                <small class="panel-field-error" data-error-for="fecha_contratacion">@error('fecha_contratacion'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Estatus</label>
                <select class="panel-select" name="estatus" required data-validate="estatus">
                    <option value="">Selecciona una opción</option>
                    <option value="activo" @selected(old('estatus', $maestro->estatus) === 'activo')>Activo</option>
                    <option value="inactivo" @selected(old('estatus', $maestro->estatus) === 'inactivo')>Inactivo</option>
                    <option value="en_licencia" @selected(old('estatus', $maestro->estatus) === 'en_licencia')>En licencia</option>
                </select>
                <small class="panel-field-error" data-error-for="estatus">@error('estatus'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Biografia</label>
                <textarea class="panel-textarea" name="biografia" required minlength="20" maxlength="1000" data-validate="biografia">{{ old('biografia', $maestro->biografia) }}</textarea>
                <small class="panel-field-error" data-error-for="biografia">@error('biografia'){{ $message }}@enderror</small>
            </div>

            <div class="panel-actions full">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('maestros.show', $maestro) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
