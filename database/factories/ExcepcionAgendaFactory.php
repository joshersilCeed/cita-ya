<?php

namespace Database\Factories;

use App\Models\ExcepcionAgenda;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<ExcepcionAgenda>
 */
class ExcepcionAgendaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = Carbon::instance(fake()->dateTimeBetween('now', '+2 months'))->startOfMinute();
        $fin = $inicio->copy()->addHours(fake()->numberBetween(1, 8));

        return [
            'fecha_hora_inicio' => $inicio,
            'fecha_hora_fin' => $fin,
            'tipo' => fake()->randomElement(['cierre', 'apertura']),
            'motivo' => fake()->optional()->sentence(4),
        ];
    }
}
