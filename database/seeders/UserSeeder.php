<?php

namespace Database\Seeders;

use App\Models\User;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios = $this->getUsuarios();

        // Insertar primero titulares (tutor_id === null) y luego dependientes para respetar la FK reflexiva.
        $titulares = array_filter($usuarios, static fn (array $usuario): bool => $usuario['tutor_id'] === null);
        $dependientes = array_filter($usuarios, static fn (array $usuario): bool => $usuario['tutor_id'] !== null);

        foreach (array_merge($titulares, $dependientes) as $usuario) {
            $rol = $usuario['rol'];
            $estado = $usuario['estado'];
            $bloqueado = (bool) $usuario['bloqueado'];
            $fechaHoraRegistro = $usuario['fecha_hora_registro'];
            $fechaHoraConsentimiento = $usuario['fecha_hora_consentimiento'];
            $deletedAt = $usuario['deleted_at'];
            $rememberToken = $usuario['remember_token'];

            // Mapear `nombre` del mock a la columna estándar `name` de Laravel.
            $usuario['name'] = $usuario['nombre'];

            unset(
                $usuario['id'],
                $usuario['nombre'],
                $usuario['rol'],
                $usuario['estado'],
                $usuario['bloqueado'],
                $usuario['fecha_hora_registro'],
                $usuario['fecha_hora_consentimiento'],
                $usuario['deleted_at'],
                $usuario['remember_token'],
            );

            $registro = new User($usuario);
            $registro->rol = $rol;
            $registro->estado = $estado;
            $registro->bloqueado = $bloqueado;
            $registro->fecha_hora_registro = $fechaHoraRegistro;
            $registro->fecha_hora_consentimiento = $fechaHoraConsentimiento;
            $registro->remember_token = $rememberToken;
            if ($deletedAt !== null) {
                $registro->deleted_at = $deletedAt;
            }
            $registro->save();
        }
    }
}
