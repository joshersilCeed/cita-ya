<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class ExcepcionAgendaMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show all agenda exceptions ordered from most recent to oldest.
     */
    public function index(): View
    {
        $excepciones = $this->getExcepcionesAgenda();
        uasort(
            $excepciones,
            static fn (array $a, array $b): int => strcmp($b['fecha_hora_inicio'], $a['fecha_hora_inicio'])
        );

        return view('admin.excepciones-agenda.index', compact('excepciones'));
    }

    /**
     * Show the edit preview for the specified agenda exception (no show route in specs).
     */
    public function edit(string $id): View
    {
        $excepciones = $this->getExcepcionesAgenda();
        $excepcionAgenda = $excepciones[(int) $id] ?? null;

        if (! $excepcionAgenda) {
            abort(404, __('messages.errors.excepcion_agenda_not_found'));
        }

        return view('admin.excepciones-agenda.edit', compact('excepcionAgenda'));
    }
}
