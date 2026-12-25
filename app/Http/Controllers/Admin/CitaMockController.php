<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class CitaMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show the weekly admin agenda with active appointments only.
     */
    public function index(): View
    {
        $citasActivas = array_filter(
            $this->getCitas(),
            static fn (array $cita): bool => $cita['estado'] === 'activa'
        );

        $citas = $this->enrichCitas($citasActivas, esAdmin: true);
        $horarios = $this->getHorariosSemanales();
        $excepciones = $this->getExcepcionesAgenda();
        $servicios = $this->getServiciosActivos();
        $clientes = $this->getClientesActivos();
        $configuracion = $this->getConfiguraciones()[1];

        return view('admin.citas.index', compact(
            'citas',
            'horarios',
            'excepciones',
            'servicios',
            'clientes',
            'configuracion',
        ));
    }

    /**
     * Show the detail of the specified appointment (active or cancelled).
     */
    public function show(string $id): View
    {
        $citas = $this->getCitas();
        $cita = $citas[(int) $id] ?? null;

        if (! $cita) {
            abort(404, __('messages.errors.cita_not_found'));
        }

        $cita = $this->enrichCitas([(int) $id => $cita], esAdmin: true)[(int) $id];

        return view('admin.citas.show', compact('cita'));
    }
}
