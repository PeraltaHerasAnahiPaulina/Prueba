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
        Schema::create('maestros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo_empleado')->unique();
            $table->string('correo_electronico')->nullable()->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('especialidad')->nullable();
            $table->date('fecha_contratacion')->nullable();
            $table->string('estatus');
            $table->text('biografia')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maestros');
    }
};
