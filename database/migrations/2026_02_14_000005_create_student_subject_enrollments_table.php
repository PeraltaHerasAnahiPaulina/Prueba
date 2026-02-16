<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inscripciones_alumno_materia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained();
            $table->foreignId('materia_id')->constrained();
            $table->foreignId('maestro_id')->nullable()->constrained();
            $table->string('periodo_escolar')->default('general');
            $table->date('fecha_inscripcion')->nullable();
            $table->decimal('calificacion_final')->nullable();
            $table->timestamps();

            $table->unique(['alumno_id', 'materia_id', 'periodo_escolar'], 'alumno_inscrito_ 2vecesalamismamateriaenelmismoperiodo');
          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones_alumno_materia');
    }
};
