<?php

namespace Database\Seeders;

use App\Models\Configuracion;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configuraciones = $this->getConfiguraciones();

        foreach ($configuraciones as $configuracion) {
            $instalacionCompletada = (bool) $configuracion['instalacion_completada'];
            unset($configuracion['id'], $configuracion['instalacion_completada']);

            $registro = new Configuracion($configuracion);
            $registro->instalacion_completada = $instalacionCompletada;
            $registro->save();
        }
    }
}
