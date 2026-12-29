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
        Schema::create('excepciones_agenda', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_hora_inicio');
            $table->dateTime('fecha_hora_fin');
            $table->enum('tipo', ['cierre', 'apertura']);
            $table->string('motivo')->nullable();
        });

        DB::statement('ALTER TABLE excepciones_agenda ADD CONSTRAINT chk_excepciones_agenda_rango CHECK (fecha_hora_fin > fecha_hora_inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('excepciones_agenda');
    }
};
