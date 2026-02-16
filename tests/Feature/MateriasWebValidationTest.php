<?php

namespace Tests\Feature;

use App\Models\Alumnos\Alumno;
use App\Models\Materias\Materia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MateriasWebValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_accepts_am_pm_time_and_saves_normalized_values(): void
    {
        $payload = $this->validMateriaPayload([
            'codigo' => 'MAT101',
            'hora_inicio' => '09:20 a. m.',
            'hora_fin' => '11:40 a. m.',
        ]);

        $response = $this->post(route('materias.store'), $payload);

        $response->assertSessionHasNoErrors();
        $materia = Materia::query()->where('codigo', 'MAT101')->first();

        $this->assertNotNull($materia);
        $this->assertTrue(str_starts_with((string) $materia->hora_inicio, '09:20'));
        $this->assertTrue(str_starts_with((string) $materia->hora_fin, '11:40'));
    }

    public function test_store_rejects_invalid_time_format(): void
    {
        $payload = $this->validMateriaPayload([
            'codigo' => 'MAT102',
            'hora_inicio' => 'manana',
        ]);

        $response = $this->from(route('materias.create'))->post(route('materias.store'), $payload);

        $response->assertRedirect(route('materias.create'));
        $response->assertSessionHasErrors(['hora_inicio']);
    }

    public function test_update_rejects_cupo_below_current_enrolled_students(): void
    {
        $materia = Materia::create($this->validMateriaPayload([
            'codigo' => 'MAT201',
            'cupo_maximo' => 40,
        ]));

        $alumnoA = $this->createAlumno('ALM00001');
        $alumnoB = $this->createAlumno('ALM00002');

        $this->enrollAlumno($alumnoA->id, $materia->id);
        $this->enrollAlumno($alumnoB->id, $materia->id);

        $response = $this->from(route('materias.edit', $materia))->put(route('materias.update', $materia), $this->validMateriaPayload([
            'codigo' => 'MAT201',
            'cupo_maximo' => 1,
        ]));

        $response->assertRedirect(route('materias.edit', $materia));
        $response->assertSessionHasErrors(['cupo_maximo']);

        $materia->refresh();
        $this->assertSame(40, $materia->cupo_maximo);
    }

    /**
     * @return array<string, mixed>
     */
    private function validMateriaPayload(array $overrides = []): array
    {
        return array_merge([
            'nombre' => 'Matematicas Aplicadas',
            'codigo' => 'MAT100',
            'aula' => '101A',
            'hora_inicio' => '08:00',
            'hora_fin' => '09:00',
            'turno' => 'matutino',
            'cupo_maximo' => 30,
            'esta_activa' => 1,
            'descripcion' => 'Descripcion valida de la materia para pruebas.',
        ], $overrides);
    }

    private function createAlumno(string $codigo): Alumno
    {
        return Alumno::create([
            'nombre' => 'Alumno ' . $codigo,
            'codigo_alumno' => $codigo,
            'grado' => 'A1',
            'edad' => 15,
            'estatus' => 'activo',
        ]);
    }

    private function enrollAlumno(int $alumnoId, int $materiaId): void
    {
        DB::table('inscripciones_alumno_materia')->insert([
            'alumno_id' => $alumnoId,
            'materia_id' => $materiaId,
            'maestro_id' => null,
            'periodo_escolar' => 'general',
            'fecha_inscripcion' => now()->toDateString(),
            'estatus' => 'inscrito',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
