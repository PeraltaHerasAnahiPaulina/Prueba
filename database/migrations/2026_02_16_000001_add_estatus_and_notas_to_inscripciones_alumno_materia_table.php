<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('inscripciones_alumno_materia', function (Blueprint $table) {
            if (!Schema::hasColumn('inscripciones_alumno_materia', 'estatus')) {
                $table->string('estatus', 20)->default('inscrito')->after('fecha_inscripcion');
                $table->index('estatus');
            }

            if (!Schema::hasColumn('inscripciones_alumno_materia', 'notas')) {
                $table->text('notas')->nullable()->after('calificacion_final');
            }
        });

        if (Schema::hasColumn('inscripciones_alumno_materia', 'status') && Schema::hasColumn('inscripciones_alumno_materia', 'estatus')) {
            DB::table('inscripciones_alumno_materia')
                ->whereNull('estatus')
                ->update([
                    'estatus' => DB::raw("
                        CASE status
                            WHEN 'enrolled' THEN 'inscrito'
                            WHEN 'dropped' THEN 'baja'
                            WHEN 'completed' THEN 'aprobado'
                            WHEN 'failed' THEN 'reprobado'
                            ELSE 'inscrito'
                        END
                    "),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inscripciones_alumno_materia', function (Blueprint $table) {
            if (Schema::hasColumn('inscripciones_alumno_materia', 'notas')) {
                $table->dropColumn('notas');
            }

            if (Schema::hasColumn('inscripciones_alumno_materia', 'estatus')) {
                $table->dropIndex(['estatus']);
                $table->dropColumn('estatus');
            }
        });
    }
};
