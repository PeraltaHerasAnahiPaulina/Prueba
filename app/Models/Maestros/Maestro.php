<?php

namespace App\Models\Maestros;

use App\Models\Alumnos\Alumno;
use App\Models\Materias\Materia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Maestro extends Model
{
    use SoftDeletes;

    protected $table = 'maestros';

    protected $fillable = [
        'nombre',
        'codigo_empleado',
        'correo_electronico',
        'telefono',
        'especialidad',
        'fecha_contratacion',
        'estatus',
        'biografia',
    ];

    protected function casts(): array
    {
        return [
            'fecha_contratacion' => 'date',
        ];
    }

    public function materias(): BelongsToMany
    {
        return $this->belongsToMany(
            Materia::class,
            'maestro_materia',
            'maestro_id',
            'materia_id'
        )
            ->withPivot(['periodo_escolar', 'grupo', 'fecha_asignacion'])
            ->withTimestamps();
    }

    public function alumnos(): BelongsToMany
    {
        return $this->belongsToMany(
            Alumno::class,
            'inscripciones_alumno_materia',
            'maestro_id',
            'alumno_id'
        )
            ->withPivot(['materia_id', 'periodo_escolar', 'fecha_inscripcion', 'estatus', 'calificacion_final', 'notas'])
            ->withTimestamps();
    }
}
