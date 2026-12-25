<?php

namespace App\Http\Controllers;

use App\Traits\LoadsMockData;
use Illuminate\View\View;

class AgendaMockController extends Controller
{
    use LoadsMockData;

    /**
     * ID del cliente titular simulado mientras no hay autenticación en la fase mock.
     * Corresponde a Laura Martínez Gómez (pasó de ID 1 a ID 2 al añadir a la administradora como ID 1).
     */
    private const int SIMULATED_CLIENT_ID = 2;

    /**
     * Show the public weekly agenda (simulated for titular client ID 2).
     */
    public function index(): View
    {
        $usuario = $this->getClientesActivos()[self::SIMULATED_CLIENT_ID] ?? null;

        if (! $usuario) {
            abort(404, __('messages.errors.cliente_not_found'));
        }

        // Exponer únicamente los campos permitidos en la zona pública (FR-018)
        $cliente = [
            'nombre' => $usuario['nombre'],
            'sexo' => $usuario['sexo'],
        ];

        $configuracionCompleta = $this->getConfiguraciones()[1];
        $configuracion = [
            'minutos_antelacion_reserva' => $configuracionCompleta['minutos_antelacion_reserva'],
            'minutos_antelacion_cancelacion' => $configuracionCompleta['minutos_antelacion_cancelacion'],
            'dias_max_antelacion_reserva' => $configuracionCompleta['dias_max_antelacion_reserva'],
            'mostrar_precio' => $configuracionCompleta['mostrar_precio'],
            'moneda' => $configuracionCompleta['moneda'],
        ];

        $horarios = $this->getHorariosSemanales();
        $excepciones = $this->getExcepcionesAgenda();

        $servicios = array_filter(
            $this->getServiciosActivos(),
            static fn (array $servicio): bool => $servicio['sexo_aplicable'] === 'ambos'
                || $servicio['sexo_aplicable'] === $cliente['sexo']
        );

        $todasCitas = $this->getCitas();

        // Intervalos ocupados de citas activas (sin datos personales de terceros por RGPD)
        $tramosOcupados = [];
        $citasActivasUsuario = [];

        foreach ($todasCitas as $id => $cita) {
            if ($cita['estado'] !== 'activa') {
                continue;
            }

            $tramosOcupados[] = [
                'fecha_hora_inicio' => $cita['fecha_hora_inicio'],
                'fecha_hora_fin' => $cita['fecha_hora_fin'],
            ];

            if ($cita['usuario_id'] === self::SIMULATED_CLIENT_ID) {
                $citasActivasUsuario[$id] = $cita;
            }
        }

        $citasActivasUsuario = $this->enrichCitas($citasActivasUsuario, esAdmin: false);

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
