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
        Schema::create('horarios_semanales', function (Blueprint $table) {
            $table->id();
            $table->enum('dia_semana', [
                'lunes',
                'martes',
                'miercoles',
                'jueves',
                'viernes',
                'sabado',
                'domingo',
            ]);
            $table->time('hora_inicio');
            $table->time('hora_fin');
        });

        DB::statement('ALTER TABLE horarios_semanales ADD CONSTRAINT chk_horarios_semanales_rango CHECK (hora_fin > hora_inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_semanales');
    }
};
