<?php

namespace Database\Seeders;

use App\Models\HorarioSemanal;
use App\Traits\LoadsMockData;
use Illuminate\Database\Seeder;

class HorarioSemanalSeeder extends Seeder
{
    use LoadsMockData;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horarios = $this->getHorariosSemanales();

        foreach ($horarios as $horario) {
            unset($horario['id']);
            HorarioSemanal::create($horario);
        }
    }
}
