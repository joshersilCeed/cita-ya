<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'telefono', 'sexo', 'notas', 'tutor_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'bloqueado' => 'boolean',
            'fecha_hora_registro' => 'datetime',
            'fecha_hora_consentimiento' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the guardian (tutor) user for a dependent profile.
     *
     * @return BelongsTo<self, $this>
     */
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(self::class, 'tutor_id');
    }

    /**
     * Get the dependent profiles linked to this tutor user.
     *
     * @return HasMany<self, $this>
     */
    public function dependientes(): HasMany
    {
        return $this->hasMany(self::class, 'tutor_id');
    }

    /**
     * Get the appointments booked for this user.
     *
     * @return HasMany<Cita, $this>
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'usuario_id');
    }
}
