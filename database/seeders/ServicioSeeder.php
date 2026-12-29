<?php

namespace Database\Seeders;

use App\Models\Servicio;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicios = $this->getServicios();

        foreach ($servicios as $servicio) {
            $deletedAt = $servicio['deleted_at'];
            unset($servicio['id'], $servicio['deleted_at']);

            $registro = new Servicio($servicio);
            if ($deletedAt !== null) {
                $registro->deleted_at = $deletedAt;
            }
            $registro->save();
        }
    }
}
