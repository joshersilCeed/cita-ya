<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExcepcionAgenda;
use Illuminate\View\View;

class ExcepcionAgendaController extends Controller
{
    /**
     * Show all agenda exceptions ordered from most recent to oldest.
     */
    public function index(): View
    {
        $excepciones = ExcepcionAgenda::query()
            ->orderByDesc('fecha_hora_inicio')
            ->get();

        return view('admin.excepciones-agenda.index', compact('excepciones'));
    }

    /**
     * Show the edit preview for the specified agenda exception (no show route in specs).
     */
    public function edit(ExcepcionAgenda $excepciones_agenda): View
    {
        return view('admin.excepciones-agenda.edit', [
            'excepcionAgenda' => $excepciones_agenda,
        ]);
    }
}
