<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nombre', 'sexo_aplicable', 'duracion_minutos', 'precio', 'descripcion'])]
class Servicio extends Model
{
    use SoftDeletes;

    protected $table = 'servicios';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duracion_minutos' => 'integer',
            'precio' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the appointments that include this service.
     *
     * @return BelongsToMany<Cita, $this>
     */
    public function citas(): BelongsToMany
    {
        return $this->belongsToMany(Cita::class);
    }
}
