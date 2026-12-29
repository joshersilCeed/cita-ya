<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'rol' => 'cliente',
            'estado' => 'activo',
            'bloqueado' => false,
            'fecha_hora_registro' => now(),
            'telefono' => '+346'.fake()->unique()->numerify('########'),
            'sexo' => fake()->randomElement(['hombre', 'mujer']),
            'notas' => fake()->optional()->sentence(),
            'remember_token' => Str::random(10),
            'fecha_hora_consentimiento' => now(),
            'tutor_id' => null,
        ];
    }
}
