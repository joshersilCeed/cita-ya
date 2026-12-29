<?php

namespace App\Models;

use Database\Factories\ExcepcionAgendaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['fecha_hora_inicio', 'fecha_hora_fin', 'tipo', 'motivo'])]
class ExcepcionAgenda extends Model
{
    /** @use HasFactory<ExcepcionAgendaFactory> */
    use HasFactory;

    protected $table = 'excepciones_agenda';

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
        ];
    }
}
