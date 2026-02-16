<?php

namespace Tests\Feature\Api;

use App\Models\Alumnos\Alumno;
use App\Models\Materias\Materia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MateriasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_materias_collection(): void
    {
        Materia::create($this->validMateriaPayload([
            'codigo' => 'API001',
            'nombre' => 'Algebra',
        ]));

        $response = $this->getJson('/api/materias');

        $response->assertOk()
            ->assertJsonPath('data.0.codigo', 'API001')
            ->assertJsonPath('data.0.nombre', 'Algebra');
    }

    public function test_store_creates_materia_and_normalizes_time(): void
    {
        $response = $this->postJson('/api/materias', $this->validMateriaPayload([
            'codigo' => 'API002',
            'hora_inicio' => '09:20 a. m.',
            'hora_fin' => '10:45 a. m.',
        ]));

        $response->assertCreated()
            ->assertJsonPath('data.codigo', 'API002')
            ->assertJsonPath('data.hora_inicio', '09:20')
            ->assertJsonPath('data.hora_fin', '10:45');

        $this->assertDatabaseHas('materias', [
            'codigo' => 'API002',
        ]);
    }

    public function test_store_returns_validation_errors(): void
    {
        $response = $this->postJson('/api/materias', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'nombre',
                'codigo',
                'hora_inicio',
                'hora_fin',
                'turno',
                'cupo_maximo',
                'esta_activa',
                'descripcion',
            ]);
    }

    public function test_update_rejects_cupo_below_current_enrolled_students(): void
    {
        $materia = Materia::create($this->validMateriaPayload([
            'codigo' => 'API003',
            'cupo_maximo' => 50,
        ]));

        $alumnoA = $this->createAlumno('APIA0001');
        $alumnoB = $this->createAlumno('APIA0002');
        $this->enrollAlumno($alumnoA->id, $materia->id);
        $this->enrollAlumno($alumnoB->id, $materia->id);

        $response = $this->putJson("/api/materias/{$materia->id}", $this->validMateriaPayload([
            'codigo' => 'API003',
            'cupo_maximo' => 1,
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cupo_maximo']);

        $materia->refresh();
        $this->assertSame(50, $materia->cupo_maximo);
    }

    /**
     * @return array<string, mixed>
     */
    private function validMateriaPayload(array $overrides = []): array
    {
        return array_merge([
            'nombre' => 'Programacion Avanzada',
            'codigo' => 'API000',
            'aula' => '102B',
            'hora_inicio' => '08:00',
            'hora_fin' => '09:00',
            'turno' => 'matutino',
            'cupo_maximo' => 30,
            'esta_activa' => true,
            'descripcion' => 'Descripcion valida de la materia para endpoints API.',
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
