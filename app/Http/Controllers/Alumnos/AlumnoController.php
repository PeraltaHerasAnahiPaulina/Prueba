<?php

namespace App\Http\Controllers\Alumnos;

use App\Http\Controllers\Controller;
use App\Models\Alumnos\Alumno;
use App\Models\Materias\Materia;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AlumnoController extends Controller
{
    public function index(): View
    {
        $alumnos = Alumno::query()
            ->with('materias:id,nombre')
            ->latest()
            ->get();

        return view('alumnos.index', compact('alumnos'));
    }

    public function create(): View
    {
        $materias = $this->materiasActivas();

        return view('alumnos.create', compact('materias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));
        $data = $request->validate($this->rules(), $this->messages());

        $materiaIds = collect($data['materia_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $this->validateMateriaCapacityOrFail($materiaIds, null);

        unset($data['materia_ids']);

        $alumno = Alumno::create($data);
        $this->syncMaterias($alumno, $materiaIds, $data['fecha_inscripcion'] ?? null);

        return redirect()
            ->route('alumnos.show', $alumno)
            ->with('ok', 'Alumno creado correctamente.');
    }

    public function show(Alumno $alumno): View
    {
        $alumno->load('materias:id,nombre');

        return view('alumnos.show', compact('alumno'));
    }

    public function edit(Alumno $alumno): View
    {
        $materias = $this->materiasActivas();
        $alumno->load('materias:id,nombre');

        return view('alumnos.edit', compact('alumno', 'materias'));
    }

    public function update(Request $request, Alumno $alumno): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));
        $data = $request->validate($this->rules($alumno), $this->messages());

        $materiaIds = collect($data['materia_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $this->validateMateriaCapacityOrFail($materiaIds, $alumno->id);

        unset($data['materia_ids']);

        $alumno->update($data);
        $this->syncMaterias($alumno, $materiaIds, $data['fecha_inscripcion'] ?? null);

        return redirect()
            ->route('alumnos.show', $alumno)
            ->with('ok', 'Alumno actualizado correctamente.');
    }

    public function destroy(Alumno $alumno): RedirectResponse
    {
        $alumno->delete();

        return redirect()
            ->route('alumnos.index')
            ->with('ok', 'Alumno eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Alumno $alumno = null): array
    {
        $alumnoId = $alumno?->id;

        return [
            'nombre' => ['required', 'string', 'min:3', 'max:120',  'regex:/^\p{Lu}[\p{L}\s\'.-]*$/u'],
            'codigo_alumno' => [
                'required',
                'string',
                'size:8',
                'regex:/^[A-Z0-9]{8}$/',
                Rule::unique('alumnos', 'codigo_alumno')->ignore($alumnoId),
            ],
            'grado' => ['required', 'string', 'min:1', 'max:50', 'regex:/^\d+[A-Za-z]?$/'],
            'edad' => ['required', 'integer', 'min:3', 'max:120'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'correo_electronico' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('alumnos', 'correo_electronico')->ignore($alumnoId),
            ],
            'telefono' => ['required', 'digits:10'],
            'fecha_inscripcion' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:fecha_nacimiento'],
            'estatus' => ['required', 'in:activo,inactivo,graduado,suspendido'],
            'direccion' => ['required', 'string', 'min:10', 'max:255', 'regex:/^\p{Lu}/u'],
            'notas' => ['required', 'string', 'min:10', 'max:600', 'regex:/^\p{Lu}/u'],
            'materia_ids' => ['required', 'array', 'min:1'],
            'materia_ids.*' => [
                'integer',
                Rule::exists('materias', 'id')->where(fn (Builder $query) => $query->whereNull('deleted_at')->where('esta_activa', 1)),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.regex' => 'El nombre debe iniciar con mayuscula y solo contener letras.',
            'codigo_alumno.required' => 'El codigo de alumno es obligatorio.',
            'codigo_alumno.size' => 'El codigo de alumno debe tener exactamente 8 caracteres.',
            'codigo_alumno.regex' => 'El codigo de alumno solo admite letras mayusculas y numeros.',
            'codigo_alumno.unique' => 'Este codigo de alumno ya esta registrado.',
            'grado.required' => 'El grado es obligatorio.',
            'grado.regex' => 'El grado debe iniciar con mayuscula.',
            'edad.required' => 'La edad es obligatoria.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'correo_electronico.required' => 'El correo electronico es obligatorio.',
            'correo_electronico.email' => 'Debes capturar un correo electronico valido.',
            'correo_electronico.unique' => 'Este correo electronico ya esta registrado.',
            'telefono.required' => 'El telefono es obligatorio.',
            'telefono.digits' => 'El telefono debe tener exactamente 10 digitos.',
            'fecha_inscripcion.required' => 'La fecha de inscripcion es obligatoria.',
            'fecha_inscripcion.after_or_equal' => 'La fecha de inscripcion no puede ser menor a la fecha de nacimiento.',
            'fecha_inscripcion.before_or_equal' => 'La fecha de inscripcion no puede ser futura.',
            'estatus.required' => 'El estatus es obligatorio.',
            'direccion.required' => 'La direccion es obligatoria.',
            'direccion.min' => 'La direccion debe tener al menos 10 caracteres.',
            'direccion.regex' => 'La direccion debe iniciar con mayuscula.',
            'notas.required' => 'Las notas son obligatorias.',
            'notas.min' => 'Las notas deben tener al menos 10 caracteres.',
            'notas.regex' => 'Las notas deben iniciar con mayuscula.',
            'materia_ids.required' => 'Debes asignar al menos una materia.',
            'materia_ids.min' => 'Debes asignar al menos una materia.',
            'materia_ids.*.exists' => 'Una de las materias seleccionadas no es valida o esta inactiva.',
        ];
    }

    /**
     * @return array<string, mixed>
     * limpia y formatea covierte primera letra mayuscual
     */
    private function normalizeInput(Request $request): array
    {
        return [
            'nombre' => $this->uppercaseFirst(trim((string) $request->input('nombre'))),
            'codigo_alumno' => strtoupper(trim((string) $request->input('codigo_alumno'))),
            'grado' => $this->uppercaseFirst(trim((string) $request->input('grado'))),
            'edad' => (int) $request->input('edad'),
            'fecha_nacimiento' => $request->input('fecha_nacimiento'),
            'correo_electronico' => strtolower(trim((string) $request->input('correo_electronico'))),
            'telefono' => preg_replace('/\D+/', '', (string) $request->input('telefono')) ?? '',
            'fecha_inscripcion' => $request->input('fecha_inscripcion'),
            'estatus' => $request->input('estatus'),
            'direccion' => $this->uppercaseFirst(trim((string) $request->input('direccion'))),
            'notas' => $this->uppercaseFirst(trim((string) $request->input('notas'))),
            'materia_ids' => $request->input('materia_ids', []),
        ];
    }

    private function uppercaseFirst(string $value): string
    {
        if ($value === '') {
            return $value;
        }

        return mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1);
    }

    private function validateMateriaCapacityOrFail(array $materiaIds, ?int $alumnoId): void
    {
        if ($materiaIds === []) {
            return;
        }

        $materias = Materia::query()->whereIn('id', $materiaIds)->get(['id', 'nombre', 'cupo_maximo']);
        $sinCupo = [];

        foreach ($materias as $materia) {
            $inscritos = DB::table('inscripciones_alumno_materia')
                ->where('materia_id', $materia->id)
                ->where('estatus', 'inscrito')
                ->when($alumnoId !== null, fn ($query) => $query->where('alumno_id', '!=', $alumnoId))
                ->count();

            if ($inscritos >= (int) $materia->cupo_maximo) {
                $sinCupo[] = $materia->nombre;
            }
        }

        if ($sinCupo !== []) {
            throw ValidationException::withMessages([
                'materia_ids' => 'Sin cupo disponible en: ' . implode(', ', $sinCupo),
            ]);
        }
    }

    private function syncMaterias(Alumno $alumno, array $materiaIds, ?string $fechaInscripcion): void
    {
        if ($materiaIds === []) {
            $alumno->materias()->detach();
            return;
        }

        $maestrosPorMateria = DB::table('maestro_materia')
            ->select('materia_id', DB::raw('MIN(maestro_id) as maestro_id'))
            ->whereIn('materia_id', $materiaIds)
            ->groupBy('materia_id')
            ->pluck('maestro_id', 'materia_id');

        $syncData = [];
        $fechaBase = $fechaInscripcion ?: now()->toDateString();

        foreach ($materiaIds as $materiaId) {
            $syncData[$materiaId] = [
                'maestro_id' => $maestrosPorMateria[$materiaId] ?? null,
                'periodo_escolar' => 'general',
                'fecha_inscripcion' => $fechaBase,
                'estatus' => 'inscrito',
                'calificacion_final' => null,
                'notas' => null,
            ];
        }

        $alumno->materias()->sync($syncData);
    }

    private function materiasActivas()
    {
        return Materia::query()
            ->whereNull('deleted_at')
            ->where('esta_activa', true)
            ->withCount([
                'alumnos as alumnos_inscritos_count' => fn ($query) => $query->where('inscripciones_alumno_materia.estatus', 'inscrito'),
            ])
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'cupo_maximo'])
            ->map(function ($materia) {
                $materia->cupo_disponible = max((int) $materia->cupo_maximo - (int) $materia->alumnos_inscritos_count, 0);
                return $materia;
            });
    }
}
