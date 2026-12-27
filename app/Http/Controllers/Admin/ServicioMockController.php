<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LoadsMockData;
use Illuminate\View\View;

class ServicioMockController extends Controller
{
    use LoadsMockData;

    /**
     * Show all active services.
     */
    public function index(): View
    {
        $servicios = $this->getServiciosActivos();
        $moneda = $this->getConfiguraciones()[1]['moneda'];

        return view('admin.servicios.index', compact('servicios', 'moneda'));
    }

    /**
     * Show the edit preview for the specified active service (no show route in specs).
     */
    public function edit(string $id): View
    {
        $servicios = $this->getServiciosActivos();
        $servicio = $servicios[(int) $id] ?? null;

        if (! $servicio) {
            abort(404, __('messages.errors.servicio_not_found'));
        }

        $moneda = $this->getConfiguraciones()[1]['moneda'];

        return view('admin.servicios.edit', compact('servicio', 'moneda'));
    }
}
