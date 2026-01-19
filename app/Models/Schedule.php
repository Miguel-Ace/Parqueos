<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'horario_schedules',
        'horario_entrada_schedules',
        'horario_salida_schedules',
    ];
}
