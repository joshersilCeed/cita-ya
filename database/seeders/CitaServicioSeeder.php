<?php

namespace Database\Seeders;

use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitaServicioSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filas = array_values($this->getCitaServicio());

        if ($filas !== []) {
            DB::table('cita_servicio')->insert($filas);
        }
    }
}
