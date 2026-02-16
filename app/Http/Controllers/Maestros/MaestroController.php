<?php

namespace App\Http\Controllers\Maestros;

use App\Http\Controllers\Controller;
use App\Models\Maestros\Maestro;
use App\Models\Materias\Materia;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaestroController extends Controller
{
    public function index(): View
    {
        $maestros = Maestro::query()
            ->with('materias:id,nombre')
            ->latest()
            ->get();

        return view('maestros.index', compact('maestros'));
    }

    public function create(): View
    {
        $materias = Materia::query()
            ->whereNull('deleted_at')
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return view('maestros.create', compact('materias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));

        $data = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $materiaId = (int) $data['materia_id'];
        unset($data['materia_id']);
        $data['especialidad'] = null;

        $maestro = Maestro::create($data);
        $this->syncMateriaPrincipal($maestro, $materiaId);

        return redirect()
            ->route('maestros.show', $maestro)
            ->with('ok', 'Maestro creado correctamente.');
    }

    public function show(Maestro $maestro): View
    {
        $maestro->load('materias:id,nombre');

        return view('maestros.show', compact('maestro'));
    }

    public function edit(Maestro $maestro): View
    {
        $materias = Materia::query()
            ->whereNull('deleted_at')
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $maestro->load('materias:id,nombre');

        return view('maestros.edit', compact('maestro', 'materias'));
    }

    public function update(Request $request, Maestro $maestro): RedirectResponse
    {
        $request->merge($this->normalizeInput($request));

        $data = $request->validate(
            $this->rules($maestro),
            $this->messages()
        );

        $materiaId = (int) $data['materia_id'];
        unset($data['materia_id']);
        $data['especialidad'] = null;

        $maestro->update($data);
        $this->syncMateriaPrincipal($maestro, $materiaId);

        return redirect()
            ->route('maestros.show', $maestro)
            ->with('ok', 'Maestro actualizado correctamente.');
    }

    public function destroy(Maestro $maestro): RedirectResponse
    {
        $maestro->delete();

        return redirect()
            ->route('maestros.index')
            ->with('ok', 'Maestro eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Maestro $maestro = null): array
    {
        $maestroId = $maestro?->id;

        return [
            'nombre' => ['required', 'string', 'min:3', 'max:120', 'regex:/^\p{Lu}[\p{L}\s\'.-]*$/u'],
            'codigo_empleado' => [
                'required',
                'string',
                'size:8',
                'regex:/^[A-Z0-9]{8}$/',
                Rule::unique('maestros', 'codigo_empleado')->ignore($maestroId),
            ],
            'correo_electronico' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('maestros', 'correo_electronico')->ignore($maestroId),
            ],
            'telefono' => ['required', 'digits:10'],
            'materia_id' => [
                'required',
                'integer',
                Rule::exists('materias', 'id')->where(fn (Builder $query) => $query->whereNull('deleted_at')),
            ],
            'fecha_contratacion' => ['required', 'date', 'before_or_equal:today'],
            'estatus' => ['required', 'in:activo,inactivo,en_licencia'],
            'biografia' => ['required', 'string', 'min:20', 'max:1000', 'regex:/^\p{Lu}/u'],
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
            'codigo_empleado.required' => 'El codigo de empleado es obligatorio.',
            'codigo_empleado.size' => 'El codigo de empleado debe tener exactamente 8 caracteres.',
            'codigo_empleado.regex' => 'El codigo de empleado solo admite letras mayusculas y numeros.',
            'codigo_empleado.unique' => 'Este codigo de empleado ya esta registrado.',
            'correo_electronico.required' => 'El correo electronico es obligatorio.',
            'correo_electronico.email' => 'Debes capturar un correo electronico valido.',
            'correo_electronico.unique' => 'Este correo electronico ya esta registrado.',
            'telefono.required' => 'El telefono es obligatorio.',
            'telefono.digits' => 'El telefono debe tener exactamente 10 digitos.',
            'materia_id.required' => 'Debes seleccionar una materia.',
            'materia_id.exists' => 'La materia seleccionada no es valida.',
            'fecha_contratacion.required' => 'La fecha de contratacion es obligatoria.',
            'fecha_contratacion.before_or_equal' => 'La fecha de contratacion no puede ser futura.',
            'estatus.required' => 'El estatus es obligatorio.',
            'biografia.required' => 'La biografia es obligatoria.',
            'biografia.min' => 'La biografia debe tener al menos 20 caracteres.',
            'biografia.regex' => 'La biografia debe iniciar con mayuscula.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeInput(Request $request): array
    {
        $nombre = trim((string) $request->input('nombre'));
        $biografia = trim((string) $request->input('biografia'));

        return [
            'nombre' => $this->uppercaseFirst($nombre),
            'codigo_empleado' => strtoupper(trim((string) $request->input('codigo_empleado'))),
            'correo_electronico' => strtolower(trim((string) $request->input('correo_electronico'))),
            'telefono' => preg_replace('/\D+/', '', (string) $request->input('telefono')) ?? '',
            'materia_id' => (int) $request->input('materia_id'),
            'fecha_contratacion' => $request->input('fecha_contratacion'),
            'estatus' => $request->input('estatus'),
            'biografia' => $this->uppercaseFirst($biografia),
        ];
    }

    private function uppercaseFirst(string $value): string
    {
        if ($value === '') {
            return $value;
        }

        $first = mb_substr($value, 0, 1);
        $rest = mb_substr($value, 1);

        return mb_strtoupper($first) . $rest;
    }

    private function syncMateriaPrincipal(Maestro $maestro, int $materiaId): void
    {
        $maestro->materias()->sync([
            $materiaId => [
                'periodo_escolar' => 'general',
                'grupo' => null,
                'fecha_asignacion' => now()->toDateString(),
            ],
        ]);
    }
}
