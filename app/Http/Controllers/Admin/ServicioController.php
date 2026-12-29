<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\Servicio;
use Illuminate\View\View;

class ServicioController extends Controller
{
    /**
     * Show all active services.
     */
    public function index(): View
    {
        $servicios = Servicio::query()
            ->orderBy('nombre')
            ->get();

        $moneda = Configuracion::query()->value('moneda') ?? 'EUR';

        return view('admin.servicios.index', compact('servicios', 'moneda'));
    }

    /**
     * Show the edit preview for the specified active service (no show route in specs).
     */
    public function edit(Servicio $servicio): View
    {
        $moneda = Configuracion::query()->value('moneda') ?? 'EUR';

        return view('admin.servicios.edit', compact('servicio', 'moneda'));
    }
}
