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
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('sexo_aplicable', ['hombre', 'mujer', 'ambos']);
            $table->integer('duracion_minutos');
            $table->decimal('precio', 6, 2);
            $table->string('descripcion')->nullable();
            $table->softDeletes();
        });

        DB::statement('ALTER TABLE servicios ADD CONSTRAINT chk_servicios_duracion_positiva CHECK (duracion_minutos > 0)');
        DB::statement('ALTER TABLE servicios ADD CONSTRAINT chk_servicios_precio_no_negativo CHECK (precio >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};
