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
        Schema::create('maestro_materia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materia_id')->constrained();
            $table->foreignId('maestro_id')->constrained();
            $table->string('periodo_escolar')->default('general');
            $table->string('grupo')->nullable();
            $table->date('fecha_asignacion')->nullable();
            $table->timestamps();

            $table->unique(['materia_id', 'maestro_id', 'periodo_escolar', 'grupo'], 'maestro_materia_periodo_grupo_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maestro_materia');
    }
};
