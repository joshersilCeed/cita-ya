<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HorarioSemanal;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class HorarioSemanalController extends Controller
{
    /**
     * Show the weekly schedule template grouped by weekday.
     */
    public function index(): View
    {
        $horariosPorDia = $this->agruparPorDiaSemana(
            HorarioSemanal::query()->orderBy('hora_inicio')->get()
        );

        return view('admin.horario-semanal.index', compact('horariosPorDia'));
    }

    /**
     * Show the edit preview for the specified schedule slot (no show route in specs).
     */
    public function edit(HorarioSemanal $horario_semanal): View
    {
        return view('admin.horario-semanal.edit', [
            'horarioSemanal' => $horario_semanal,
        ]);
    }

    /**
     * Group weekly schedule slots by weekday name in calendar order.
     *
     * @param  Collection<int, HorarioSemanal>  $horarios
     * @return array<string, array<int, HorarioSemanal>>
     */
    private function agruparPorDiaSemana(Collection $horarios): array
    {
        $dias = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
        $agrupado = array_fill_keys($dias, []);

        foreach ($horarios as $horario) {
            $dia = $horario->dia_semana;
            if (array_key_exists($dia, $agrupado)) {
                $agrupado[$dia][] = $horario;
            }
        }

        return $agrupado;
    }
}
