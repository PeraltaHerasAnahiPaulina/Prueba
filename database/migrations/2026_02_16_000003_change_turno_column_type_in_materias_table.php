<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('materias', 'turno') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE materias MODIFY turno VARCHAR(20) NOT NULL DEFAULT 'matutino'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse change to enum by design.
    }
};
