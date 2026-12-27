<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class HorarioSemanalMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show the weekly schedule template grouped by weekday.
     */
    public function index(): View
    {
        $horariosPorDia = $this->agruparPorDiaSemana($this->getHorariosSemanales());

        return view('admin.horario-semanal.index', compact('horariosPorDia'));
    }

    /**
     * Show the edit preview for the specified schedule slot (no show route in specs).
     */
    public function edit(string $id): View
    {
        $horarios = $this->getHorariosSemanales();
        $horarioSemanal = $horarios[(int) $id] ?? null;

        if (! $horarioSemanal) {
            abort(404, __('messages.errors.horario_semanal_not_found'));
        }

        return view('admin.horario-semanal.edit', compact('horarioSemanal'));
    }

    /**
     * Group weekly schedule slots by weekday name in calendar order.
     *
     * @param  array<int, array<string, mixed>>  $horarios
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function agruparPorDiaSemana(array $horarios): array
    {
        $dias = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
        $agrupado = array_fill_keys($dias, []);

        foreach ($horarios as $horario) {
            $dia = $horario['dia_semana'];
            if (array_key_exists($dia, $agrupado)) {
                $agrupado[$dia][] = $horario;
            }
        }

        return $agrupado;
    }
}
