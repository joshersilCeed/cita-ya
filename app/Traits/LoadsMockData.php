<?php

namespace App\Traits;

trait LoadsMockData
{
    /**
     * Load configuraciones from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getConfiguraciones(): array
    {
        return require database_path('data/mock-configuraciones.php');
    }

    /**
     * Load horarios semanales from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getHorariosSemanales(): array
    {
        return require database_path('data/mock-horarios-semanales.php');
    }

    /**
     * Load excepciones de agenda from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getExcepcionesAgenda(): array
    {
        return require database_path('data/mock-excepciones-agenda.php');
    }

    /**
     * Load servicios from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getServicios(): array
    {
        return require database_path('data/mock-servicios.php');
    }

    /**
     * Load usuarios from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getUsuarios(): array
    {
        return require database_path('data/mock-usuarios.php');
    }

    /**
     * Load citas from mock file.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getCitas(): array
    {
        return require database_path('data/mock-citas.php');
    }

    /**
     * Load cita_servicio pivot records from mock file.
     *
     * @return array<int, array{cita_id: int, servicio_id: int}>
     */
    protected function getCitaServicio(): array
    {
        return require database_path('data/mock-cita-servicio.php');
    }

    /**
     * Return active (non-deleted) services indexed by ID.
     * Helper compartido: se reutiliza en Admin\ServicioMockController, Admin\CitaMockController y AgendaMockController.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getServiciosActivos(): array
    {
        return array_filter(
            $this->getServicios(),
            static fn (array $servicio): bool => $servicio['deleted_at'] === null
        );
    }

    /**
     * Return active (non-deleted) client users indexed by ID (excluding administrators).
     * Helper compartido: se reutiliza en Admin\ClienteMockController, Admin\CitaMockController y AgendaMockController.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getClientesActivos(): array
    {
        return array_filter(
            $this->getUsuarios(),
            static fn (array $usuario): bool => $usuario['rol'] === 'cliente' && $usuario['deleted_at'] === null
        );
    }

    /**
     * Enrich citas with their services (via cita_servicio pivot), total duration, and client summary.
     * Helper compartido: se reutiliza en Admin\CitaMockController (esAdmin: true) y AgendaMockController (esAdmin: false).
     *
     * @param  array<int, array<string, mixed>>  $citas
     * @return array<int, array<string, mixed>>
     */
    protected function enrichCitas(array $citas, bool $esAdmin = false): array
    {
        $servicios = $this->getServicios();
        $usuarios = $this->getUsuarios();
        $pivotRows = $this->getCitaServicio();

        /** @var array<int, array<int, int>> $servicioIdsPorCita */
        $servicioIdsPorCita = [];
        foreach ($pivotRows as $row) {
            $servicioIdsPorCita[$row['cita_id']][] = $row['servicio_id'];
        }

        $enriched = [];
        foreach ($citas as $id => $cita) {
            $serviciosCita = [];
            $duracionTotal = 0;

            foreach ($servicioIdsPorCita[$cita['id']] ?? [] as $servicioId) {
                if (! isset($servicios[$servicioId])) {
                    continue;
                }

                $servicio = $servicios[$servicioId];
                $duracionTotal += (int) $servicio['duracion_minutos'];

                $nombreMostrar = $servicio['nombre'];
                if ($esAdmin && $servicio['deleted_at'] !== null) {
                    $nombreMostrar = __('messages.fallbacks.servicio_eliminado', [
                        'nombre' => $servicio['nombre'],
                        'fecha' => $servicio['deleted_at'],
                    ]);
                }

                $serviciosCita[] = [
                    'id' => $servicio['id'],
                    'nombre' => $servicio['nombre'],
                    'nombre_mostrar' => $nombreMostrar,
                    'duracion_minutos' => $servicio['duracion_minutos'],
                    'sexo_aplicable' => $servicio['sexo_aplicable'],
                    'eliminado' => $servicio['deleted_at'] !== null,
                ];
            }

            $cita['servicios'] = $serviciosCita;
            $cita['duracion_total'] = $duracionTotal;

            if ($esAdmin) {
                $usuarioId = $cita['usuario_id'];
                if ($usuarioId !== null && isset($usuarios[$usuarioId])) {
                    $usuario = $usuarios[$usuarioId];
                    $cita['cliente'] = [
                        'id' => $usuario['id'],
                        'nombre' => $usuario['nombre'],
                        'email' => $usuario['email'],
                        'telefono' => $usuario['telefono'],
                        'sexo' => $usuario['sexo'],
                        'sin_cuenta' => false,
                    ];
                } else {
                    $cita['cliente'] = [
                        'id' => null,
                        'nombre' => $cita['nombre_contacto'] ?? __('messages.fallbacks.usuario_sin_cuenta'),
                        'email' => $cita['email_contacto'],
                        'telefono' => $cita['telefono_contacto'],
                        'sexo' => $cita['sexo_contacto'],
                        'sin_cuenta' => true,
                    ];
                }
            } else {
                // Zona pública: no exponer campos internos de usuario ni notas privadas de la cita
                unset(
                    $cita['notas'],
                    $cita['incidencia'],
                    $cita['usuario_id'],
                    $cita['sexo_contacto'],
                    $cita['nombre_contacto'],
                    $cita['telefono_contacto'],
                    $cita['email_contacto'],
                );
            }

            $enriched[$id] = $cita;
        }

        return $enriched;
    }
}
