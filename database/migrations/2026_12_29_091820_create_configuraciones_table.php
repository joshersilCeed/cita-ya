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
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->integer('minutos_antelacion_reserva')->default(60);
            $table->integer('minutos_antelacion_cancelacion')->default(120);
            $table->integer('dias_max_antelacion_reserva')->default(30);
            $table->boolean('mostrar_precio')->default(false);
            $table->enum('moneda', ['EUR', 'USD'])->default('EUR');
            $table->boolean('instalacion_completada')->default(false);
        });

        DB::statement('ALTER TABLE configuraciones ADD CONSTRAINT chk_configuraciones_antelacion_reserva CHECK (minutos_antelacion_reserva >= 0)');
        DB::statement('ALTER TABLE configuraciones ADD CONSTRAINT chk_configuraciones_antelacion_cancelacion CHECK (minutos_antelacion_cancelacion >= 0)');
        DB::statement('ALTER TABLE configuraciones ADD CONSTRAINT chk_configuraciones_dias_max_antelacion CHECK (dias_max_antelacion_reserva BETWEEN 1 AND 365)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
