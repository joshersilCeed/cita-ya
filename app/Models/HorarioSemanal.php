<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['dia_semana', 'hora_inicio', 'hora_fin'])]
class HorarioSemanal extends Model
{
    protected $table = 'horarios_semanales';

    public $timestamps = false;
}
