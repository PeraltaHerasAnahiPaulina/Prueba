<?php

namespace App\Models\Alumnos;

use App\Models\Maestros\Maestro;
use App\Models\Materias\Materia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use SoftDeletes;

    protected $table = 'alumnos';

    protected $fillable = [
        'nombre',
        'codigo_alumno',
        'grado',
        'edad',
        'fecha_nacimiento',
        'correo_electronico',
        'telefono',
        'fecha_inscripcion',
        'estatus',
        'direccion',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'edad' => 'integer',
            'fecha_nacimiento' => 'date',
            'fecha_inscripcion' => 'date',
        ];
    }

    public function materias(): BelongsToMany
    {
        return $this->belongsToMany(
            Materia::class,
            'inscripciones_alumno_materia',
            'alumno_id',
            'materia_id'
        )
            ->withPivot(['maestro_id', 'periodo_escolar', 'fecha_inscripcion', 'estatus', 'calificacion_final', 'notas'])
            ->withTimestamps();
    }

    public function maestros(): BelongsToMany
    {
        return $this->belongsToMany(
            Maestro::class,
            'inscripciones_alumno_materia',
            'alumno_id',
            'maestro_id'
        )
            ->withPivot(['materia_id', 'periodo_escolar', 'fecha_inscripcion', 'estatus', 'calificacion_final', 'notas'])
            ->withTimestamps();
    }
}
