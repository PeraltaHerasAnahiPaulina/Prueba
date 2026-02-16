<?php

namespace App\Http\Controllers\Materias;

use App\Http\Controllers\Controller;
use App\Models\Materias\Materia;
use App\Support\TimeNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MateriaController extends Controller
{
    public function index(): View
    {
        $materias = Materia::query()
            ->withCount([
                'alumnos as alumnos_inscritos_count' => fn ($query) => $query->where('inscripciones_alumno_materia.estatus', 'inscrito'),
            ])
            ->latest()
            ->get()
            ->map(function ($materia) {
                $materia->cupo_disponible = max((int) $materia->cupo_maximo - (int) $materia->alumnos_inscritos_count, 0);
                return $materia;
            });

        return view('materias.index', compact('materias'));
    }

    public function create(): View
    {
        return view('materias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));
        $data = $request->validate($this->rules(), $this->messages());

        $materia = Materia::create($data);

        return redirect()
            ->route('materias.show', $materia)
            ->with('ok', 'Materia creada correctamente.');
    }

    public function show(Materia $materia): View
    {
        $inscritosCount = DB::table('inscripciones_alumno_materia')
            ->where('materia_id', $materia->id)
            ->where('estatus', 'inscrito')
            ->count();

        $cupoDisponible = max((int) $materia->cupo_maximo - $inscritosCount, 0);

        return view('materias.show', compact('materia', 'inscritosCount', 'cupoDisponible'));
    }

    public function edit(Materia $materia): View
    {
        $inscritosCount = DB::table('inscripciones_alumno_materia')
            ->where('materia_id', $materia->id)
            ->where('estatus', 'inscrito')
            ->count();

        return view('materias.edit', compact('materia', 'inscritosCount'));
    }

    public function update(Request $request, Materia $materia): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));
        $data = $request->validate($this->rules($materia), $this->messages());

        $this->validateCupoLimitOrFail($materia, (int) $data['cupo_maximo']);

        $materia->update($data);

        return redirect()
            ->route('materias.show', $materia)
            ->with('ok', 'Materia actualizada correctamente.');
    }

    public function destroy(Materia $materia): RedirectResponse
    {
        $materia->delete();

        return redirect()
            ->route('materias.index')
            ->with('ok', 'Materia eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Materia $materia = null): array
    {
        $materiaId = $materia?->id;

        return [
            'nombre' => ['required', 'string', 'min:3', 'max:120', 'regex:/^\p{Lu}[\p{L}\s\'.-]*$/u'],
            'codigo' => [
                'required',
                'string',
                'min:4',
                'max:12',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('materias', 'codigo')->ignore($materiaId),
            ],
            'aula' => ['required', 'string', 'min:2', 'max:60', 'regex:/^\d+[A-Za-z]?$/'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'turno' => ['required', 'in:matutino,vespertino,nocturno'],
            'cupo_maximo' => ['required', 'integer', 'min:1', 'max:200'],
            'esta_activa' => ['required', 'boolean'],
            'descripcion' => ['required', 'string', 'min:20', 'max:1000', 'regex:/^\p{Lu}/u'],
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
            'codigo.required' => 'El codigo es obligatorio.',
            'codigo.regex' => 'El codigo solo admite mayusculas, numeros, guion y guion bajo.',
            'codigo.unique' => 'Este codigo ya esta registrado.',
            'aula.required' => 'El aula es obligatoria.',
            'aula.regex' => 'El aula debe iniciar con mayuscula.',
            'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            'hora_inicio.date_format' => 'La hora de inicio debe tener formato HH:MM.',
            'hora_fin.required' => 'La hora de fin es obligatoria.',
            'hora_fin.date_format' => 'La hora de fin debe tener formato HH:MM.',
            'hora_fin.after' => 'La hora de fin debe ser mayor que la hora de inicio.',
            'turno.required' => 'El turno es obligatorio.',
            'cupo_maximo.required' => 'El cupo maximo es obligatorio.',
            'cupo_maximo.min' => 'El cupo maximo debe ser mayor a cero.',
            'esta_activa.required' => 'Debes indicar si la materia esta activa.',
            'descripcion.required' => 'La descripcion es obligatoria.',
            'descripcion.min' => 'La descripcion debe tener al menos 20 caracteres.',
            'descripcion.regex' => 'La descripcion debe iniciar con mayuscula.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeInput(Request $request): array
    {
        return [
            'nombre' => $this->uppercaseFirst(trim((string) $request->input('nombre'))),
            'codigo' => strtoupper(trim((string) $request->input('codigo'))),
            'aula' => $this->uppercaseFirst(trim((string) $request->input('aula'))),
            'hora_inicio' => TimeNormalizer::normalize($request->input('hora_inicio')),
            'hora_fin' => TimeNormalizer::normalize($request->input('hora_fin')),
            'turno' => $request->input('turno'),
            'cupo_maximo' => $request->input('cupo_maximo'),
            'esta_activa' => $request->input('esta_activa'),
            'descripcion' => $this->uppercaseFirst(trim((string) $request->input('descripcion'))),
        ];
    }

    private function uppercaseFirst(string $value): string
    {
        if ($value === '') {
            return $value;
        }

        return mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1);
    }

    private function validateCupoLimitOrFail(Materia $materia, int $nuevoCupo): void
    {
        $inscritos = DB::table('inscripciones_alumno_materia')
            ->where('materia_id', $materia->id)
            ->where('estatus', 'inscrito')
            ->count();

        if ($nuevoCupo < $inscritos) {
            throw ValidationException::withMessages([
                'cupo_maximo' => "No puedes definir un cupo de {$nuevoCupo}. Actualmente hay {$inscritos} alumnos inscritos.",
            ]);
        }
    }
}
