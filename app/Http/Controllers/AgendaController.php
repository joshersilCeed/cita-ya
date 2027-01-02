<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\ExcepcionAgenda;
use App\Models\HorarioSemanal;
use App\Models\Servicio;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /**
     * Show the public weekly agenda adapted to the authenticated user or guest visitor.
     */
    public function index(): View
    {
        $usuario = Auth::user();

        if (! $usuario) {
            return view('agenda.index', [
                'cliente' => null,
                'configuracion' => null,
                'horarios' => collect(),
                'excepciones' => collect(),
                'servicios' => collect(),
                'citasActivasUsuario' => collect(),
                'tramosOcupados' => collect(),
            ]);
        }

        // Exponer únicamente los campos permitidos en la zona pública (FR-018)
        $cliente = $usuario->only(['name', 'sexo']);

        $configuracionCompleta = Configuracion::query()->first();
        $configuracion = $configuracionCompleta?->only([
            'minutos_antelacion_reserva',
            'minutos_antelacion_cancelacion',
            'dias_max_antelacion_reserva',
            'mostrar_precio',
            'moneda',
        ]);

        $horarios = HorarioSemanal::query()->orderBy('hora_inicio')->get();
        $excepciones = ExcepcionAgenda::query()->orderByDesc('fecha_hora_inicio')->get();

        $servicios = Servicio::query()
            ->whereIn('sexo_aplicable', ['ambos', $usuario->sexo])
            ->orderBy('nombre')
            ->get();

        // Intervalos ocupados de citas activas (sin datos personales de terceros por RGPD)
        $tramosOcupados = Cita::query()
            ->where('estado', 'activa')
            ->get(['fecha_hora_inicio', 'fecha_hora_fin']);

        $citasActivasUsuario = Cita::with('servicios')
            ->where('estado', 'activa')
            ->where('usuario_id', $usuario->id)
            ->get();

        return view('agenda.index', compact(
            'cliente',
            'configuracion',
            'horarios',
            'excepciones',
            'servicios',
            'citasActivasUsuario',
            'tramosOcupados',
        ));
    }
}
