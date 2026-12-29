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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_hora_inicio');
            $table->dateTime('fecha_hora_fin');
            $table->decimal('precio_total', 6, 2);
            $table->enum('moneda', ['EUR', 'USD']);
            $table->enum('estado', ['activa', 'cancelada']);
            $table->enum('creada_por', ['cliente', 'administradora']);
            $table->dateTime('fecha_hora_creacion');
            $table->enum('sexo_contacto', ['hombre', 'mujer'])->nullable();
            $table->string('nombre_contacto')->nullable();
            $table->string('telefono_contacto', 20)->nullable();
            $table->string('email_contacto')->nullable();
            $table->text('notas')->nullable();
            $table->enum('cancelada_por', ['cliente', 'administradora'])->nullable();
            $table->string('motivo_cancelacion')->nullable();
            $table->dateTime('fecha_hora_cancelacion')->nullable();
            $table->enum('incidencia', ['inasistencia', 'retraso'])->nullable();
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->index(['fecha_hora_inicio', 'fecha_hora_fin', 'estado'], 'idx_citas_rango_estado');
        });

        DB::statement('ALTER TABLE citas ADD CONSTRAINT chk_citas_rango CHECK (fecha_hora_fin > fecha_hora_inicio)');
        DB::statement('ALTER TABLE citas ADD CONSTRAINT chk_citas_precio_no_negativo CHECK (precio_total >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
