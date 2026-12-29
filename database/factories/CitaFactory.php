<?php

namespace Database\Factories;

use App\Models\Cita;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = Carbon::instance(fake()->dateTimeBetween('+1 day', '+1 month'))->startOfMinute();
        $duracionMinutos = fake()->randomElement([15, 30, 45, 60, 90]);

        return [
            'fecha_hora_inicio' => $inicio,
            'fecha_hora_fin' => $inicio->copy()->addMinutes($duracionMinutos),
            'precio_total' => fake()->randomFloat(2, 10, 120),
            'moneda' => 'EUR',
            'estado' => 'activa',
            'creada_por' => 'cliente',
            'fecha_hora_creacion' => now(),
            'sexo_contacto' => null,
            'nombre_contacto' => null,
            'telefono_contacto' => null,
            'email_contacto' => null,
            'notas' => fake()->optional()->sentence(),
            'cancelada_por' => null,
            'motivo_cancelacion' => null,
            'fecha_hora_cancelacion' => null,
            'incidencia' => null,
            'usuario_id' => User::factory(),
        ];
    }
}
