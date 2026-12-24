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
}
