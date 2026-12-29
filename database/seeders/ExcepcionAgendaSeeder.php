<?php

namespace Database\Seeders;

use App\Models\ExcepcionAgenda;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class ExcepcionAgendaSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $excepciones = $this->getExcepcionesAgenda();

        foreach ($excepciones as $excepcion) {
            unset($excepcion['id']);
            ExcepcionAgenda::create($excepcion);
        }
    }
}
