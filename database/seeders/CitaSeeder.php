<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $citas = $this->getCitas();

        foreach ($citas as $cita) {
            $fechaHoraFin = $cita['fecha_hora_fin'];
            $precioTotal = $cita['precio_total'];
            $moneda = $cita['moneda'];
            $estado = $cita['estado'];
            $creadaPor = $cita['creada_por'];
            $fechaHoraCreacion = $cita['fecha_hora_creacion'];
            $canceladaPor = $cita['cancelada_por'];
            $fechaHoraCancelacion = $cita['fecha_hora_cancelacion'];
            $incidencia = $cita['incidencia'];

            unset(
                $cita['id'],
                $cita['fecha_hora_fin'],
                $cita['precio_total'],
                $cita['moneda'],
                $cita['estado'],
                $cita['creada_por'],
                $cita['fecha_hora_creacion'],
                $cita['cancelada_por'],
                $cita['fecha_hora_cancelacion'],
                $cita['incidencia'],
            );

            $registro = new Cita($cita);
            $registro->fecha_hora_fin = $fechaHoraFin;
            $registro->precio_total = $precioTotal;
            $registro->moneda = $moneda;
            $registro->estado = $estado;
            $registro->creada_por = $creadaPor;
            $registro->fecha_hora_creacion = $fechaHoraCreacion;
            $registro->cancelada_por = $canceladaPor;
            $registro->fecha_hora_cancelacion = $fechaHoraCancelacion;
            $registro->incidencia = $incidencia;
            $registro->save();
        }
    }
}
