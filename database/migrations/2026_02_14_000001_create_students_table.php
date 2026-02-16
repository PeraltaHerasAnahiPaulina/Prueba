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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_alumno')->unique();
            $table->string('grado', 50);
            $table->unsignedTinyInteger('edad');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('correo_electronico')->nullable()->unique();
            $table->string('telefono', 20)->nullable();
            $table->date('fecha_inscripcion')->nullable();
            $table->string('estatus');
            $table->text('direccion')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
