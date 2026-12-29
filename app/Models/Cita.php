<?php

namespace App\Models;

use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'fecha_hora_inicio',
    'sexo_contacto',
    'nombre_contacto',
    'telefono_contacto',
    'email_contacto',
    'notas',
    'motivo_cancelacion',
    'usuario_id',
])]
class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    protected $table = 'citas';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_hora_inicio' => 'datetime',
            'fecha_hora_fin' => 'datetime',
            'precio_total' => 'decimal:2',
            'fecha_hora_creacion' => 'datetime',
            'fecha_hora_cancelacion' => 'datetime',
        ];
    }

    /**
     * Get the registered user who booked this appointment (nullable for walk-in/phone bookings).
     *
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Get the services included in this appointment (preserving soft-deleted services for active/historical records).
     *
     * @return BelongsToMany<Servicio, $this>
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class)->withTrashed();
    }
}
