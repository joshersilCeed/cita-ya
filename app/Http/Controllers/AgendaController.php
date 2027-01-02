<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\ExcepcionAgenda;
use App\Models\HorarioSemanal;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaController extends Controller
{
    private const string TIMEZONE = 'Europe/Madrid';

    /**
     * Show the public weekly agenda adapted to the authenticated user or guest visitor.
     */
    public function index(Request $request): View
    {
        $ahora = Carbon::now(self::TIMEZONE);
        $inicioSemanaActual = $ahora->copy()->startOfWeek(Carbon::MONDAY);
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
                'inicioSemana' => $inicioSemanaActual,
                'fechaLimite' => $ahora->copy()->endOfDay(),
                'puedeRetroceder' => false,
                'puedeAvanzar' => false,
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

        // Navegación semanal acotada entre la semana actual y la semana de hoy + dias_max_antelacion_reserva (FR-029)
        $diasMax = (int) ($configuracion['dias_max_antelacion_reserva'] ?? 30);
        $fechaLimite = $ahora->copy()->addDays($diasMax)->endOfDay();
        $inicioUltimaSemana = $fechaLimite->copy()->startOfWeek(Carbon::MONDAY);

        $semanaParam = $request->query('semana');
        try {
            $fechaBase = is_string($semanaParam) && $semanaParam !== ''
                ? Carbon::parse($semanaParam, self::TIMEZONE)
                : $ahora->copy();
        } catch (\Throwable) {
            $fechaBase = $ahora->copy();
        }

        $inicioSemana = $fechaBase->copy()->startOfWeek(Carbon::MONDAY);
        if ($inicioSemana->lt($inicioSemanaActual)) {
            $inicioSemana = $inicioSemanaActual->copy();
        } elseif ($inicioSemana->gt($inicioUltimaSemana)) {
            $inicioSemana = $inicioUltimaSemana->copy();
        }

        $finSemana = $inicioSemana->copy()->endOfWeek(Carbon::SUNDAY);
        $puedeRetroceder = $inicioSemana->gt($inicioSemanaActual);
        $puedeAvanzar = $inicioSemana->lt($inicioUltimaSemana);

        $inicioRango = $inicioSemana->format('Y-m-d H:i:s');
        $finRango = $finSemana->format('Y-m-d H:i:s');

        $horarios = HorarioSemanal::query()->orderBy('hora_inicio')->get();
        $excepciones = ExcepcionAgenda::query()
            ->where('fecha_hora_inicio', '<=', $finRango)
            ->where('fecha_hora_fin', '>=', $inicioRango)
            ->orderByDesc('fecha_hora_inicio')
            ->get();

        $servicios = Servicio::query()
            ->whereIn('sexo_aplicable', ['ambos', $usuario->sexo])
            ->orderBy('nombre')
            ->get();

        // Intervalos ocupados de citas activas de la semana visible (sin datos personales de terceros por RGPD)
        $tramosOcupados = Cita::query()
            ->where('estado', 'activa')
            ->where('fecha_hora_inicio', '<=', $finRango)
            ->where('fecha_hora_fin', '>=', $inicioRango)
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
            'inicioSemana',
            'fechaLimite',
            'puedeRetroceder',
            'puedeAvanzar',
        ));
    }
}
