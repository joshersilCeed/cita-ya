<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'minutos_antelacion_reserva',
    'minutos_antelacion_cancelacion',
    'dias_max_antelacion_reserva',
    'mostrar_precio',
    'moneda',
])]
class Configuracion extends Model
{
    protected $table = 'configuraciones';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'minutos_antelacion_reserva' => 'integer',
            'minutos_antelacion_cancelacion' => 'integer',
            'dias_max_antelacion_reserva' => 'integer',
            'mostrar_precio' => 'boolean',
            'instalacion_completada' => 'boolean',
        ];
    }
}
