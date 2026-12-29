<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\ExcepcionAgenda;
use App\Models\HorarioSemanal;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\View\View;

class CitaController extends Controller
{
    /**
     * Show the weekly admin agenda with active appointments only.
     */
    public function index(): View
    {
        $citas = Cita::with([
            'servicios',
            'usuario' => static fn ($query) => $query->withTrashed(),
        ])
            ->where('estado', 'activa')
            ->get();

        $horarios = HorarioSemanal::query()->orderBy('hora_inicio')->get();
        $excepciones = ExcepcionAgenda::query()->orderByDesc('fecha_hora_inicio')->get();
        $servicios = Servicio::query()->orderBy('nombre')->get();
        $clientes = User::query()->where('rol', 'cliente')->orderBy('name')->get();
        $configuracion = Configuracion::query()->first();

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
    public function show(Cita $cita): View
    {
        $cita->load([
            'servicios',
            'usuario' => static fn ($query) => $query->withTrashed(),
        ]);

        return view('admin.citas.show', compact('cita'));
    }
}
