@extends('layouts.panel')

@section('title', 'Editar Alumno | Panel')
@section('page_title', 'Editar alumno')
@section('page_subtitle', 'Actualiza la informacion del estudiante')

@section('content')
    <section class="panel-card">
        @php
            $materiasSeleccionadas = collect(old('materia_ids', $alumno->materias->pluck('id')->all()))->map(fn ($id) => (string) $id)->all();
        @endphp
        <form method="POST" action="{{ route('alumnos.update', $alumno) }}" class="panel-grid" data-alumno-form novalidate>
            @csrf
            @method('PUT')

            <div class="panel-field">
                <label>Nombre</label>
                <input class="panel-input" type="text" name="nombre" value="{{ old('nombre', $alumno->nombre) }}" required maxlength="120" data-validate="nombre">
                <small class="panel-field-error" data-error-for="nombre">@error('nombre'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Codigo</label>
                <input class="panel-input" type="text" name="codigo_alumno" value="{{ old('codigo_alumno', $alumno->codigo_alumno) }}" required minlength="8" maxlength="8" data-validate="codigo_alumno">
                <small class="panel-field-error" data-error-for="codigo_alumno">@error('codigo_alumno'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Grado</label>
                <input class="panel-input" type="text" name="grado" value="{{ old('grado', $alumno->grado) }}" required maxlength="50" data-validate="grado">
                <small class="panel-field-error" data-error-for="grado">@error('grado'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Edad</label>
                <input class="panel-input" type="number" name="edad" value="{{ old('edad', $alumno->edad) }}" required min="3" max="120" data-validate="edad">
                <small class="panel-field-error" data-error-for="edad">@error('edad'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Fecha nacimiento</label>
                <input class="panel-input" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', optional($alumno->fecha_nacimiento)->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}" data-validate="fecha_nacimiento">
                <small class="panel-field-error" data-error-for="fecha_nacimiento">@error('fecha_nacimiento'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Correo</label>
                <input class="panel-input" type="email" name="correo_electronico" value="{{ old('correo_electronico', $alumno->correo_electronico) }}" required maxlength="255" data-validate="correo_electronico">
                <small class="panel-field-error" data-error-for="correo_electronico">@error('correo_electronico'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Telefono</label>
                <input class="panel-input" type="text" name="telefono" value="{{ old('telefono', $alumno->telefono) }}" required minlength="10" maxlength="10" inputmode="numeric" data-validate="telefono">
                <small class="panel-field-error" data-error-for="telefono">@error('telefono'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Fecha inscripcion</label>
                <input class="panel-input" type="date" name="fecha_inscripcion" value="{{ old('fecha_inscripcion', optional($alumno->fecha_inscripcion)->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}" data-validate="fecha_inscripcion">
                <small class="panel-field-error" data-error-for="fecha_inscripcion">@error('fecha_inscripcion'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field">
                <label>Estatus</label>
                <select class="panel-select" name="estatus" required data-validate="estatus">
                    <option value="">Selecciona una opcion</option>
                    <option value="activo" @selected(old('estatus', $alumno->estatus) === 'activo')>Activo</option>
                    <option value="inactivo" @selected(old('estatus', $alumno->estatus) === 'inactivo')>Inactivo</option>
                    <option value="graduado" @selected(old('estatus', $alumno->estatus) === 'graduado')>Graduado</option>
                    <option value="suspendido" @selected(old('estatus', $alumno->estatus) === 'suspendido')>Suspendido</option>
                </select>
                <small class="panel-field-error" data-error-for="estatus">@error('estatus'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Direccion</label>
                <textarea class="panel-textarea" name="direccion" required minlength="10" maxlength="255" data-validate="direccion">{{ old('direccion', $alumno->direccion) }}</textarea>
                <small class="panel-field-error" data-error-for="direccion">@error('direccion'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Notas</label>
                <textarea class="panel-textarea" name="notas" required minlength="10" maxlength="600" data-validate="notas">{{ old('notas', $alumno->notas) }}</textarea>
                <small class="panel-field-error" data-error-for="notas">@error('notas'){{ $message }}@enderror</small>
            </div>
            <div class="panel-field full">
                <label>Materias asignadas</label>
                @if ($materias->isEmpty())
                    <p class="panel-empty-note">No hay materias activas disponibles.</p>
                @else
                    <div class="panel-check-grid">
                        @foreach ($materias as $materia)
                            @php
                                $selected = in_array((string) $materia->id, $materiasSeleccionadas, true);
                                $llena = (int) $materia->cupo_disponible <= 0;
                            @endphp
                            <label class="panel-check-item {{ $llena && !$selected ? 'is-disabled' : '' }}">
                                <input type="checkbox" name="materia_ids[]" value="{{ $materia->id }}" data-materia-check @checked($selected) @disabled($llena && !$selected)>
                                <span>{{ $materia->nombre }} ({{ $materia->cupo_disponible }} cupos)</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                <small class="panel-field-error" data-error-for="materia_ids">@error('materia_ids'){{ $message }}@enderror @error('materia_ids.*'){{ $message }}@enderror</small>
            </div>

            <div class="panel-actions full">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('alumnos.show', $alumno) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
