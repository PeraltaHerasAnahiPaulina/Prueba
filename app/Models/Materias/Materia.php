<?php

namespace App\Models\Materias;

use App\Models\Alumnos\Alumno;
use App\Models\Maestros\Maestro;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materia extends Model
{
    use SoftDeletes;

    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'codigo',
        'aula',
        'hora_inicio',
        'hora_fin',
        'turno',
        'cupo_maximo',
        'esta_activa',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'cupo_maximo' => 'integer',
            'esta_activa' => 'boolean',
        ];
    }

    public function maestros(): BelongsToMany
    {
        return $this->belongsToMany(
            Maestro::class,
            'maestro_materia',
            'materia_id',
            'maestro_id'
        )
            ->withPivot(['periodo_escolar', 'grupo', 'fecha_asignacion'])
            ->withTimestamps();
    }

    public function alumnos(): BelongsToMany
    {
        return $this->belongsToMany(
            Alumno::class,
            'inscripciones_alumno_materia',
            'materia_id',
            'alumno_id'
        )
            ->withPivot(['maestro_id', 'periodo_escolar', 'fecha_inscripcion', 'estatus', 'calificacion_final', 'notas'])
            ->withTimestamps();
    }
}
