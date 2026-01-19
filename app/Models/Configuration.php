<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    protected $fillable = [
        'nombre_empresa_configurations',
        'direccion_empresa_configurations',
        'telefono_empresa_configurations',
        'cedula_empresa_configurations',
        'usuario_mail_configurations',
        'password_mail_configurations',
        'puerto_mail_configurations',
        'servidor_mail_configurations',
        'dias_reserva_configurations',
        'minutos_vence_configurations',
    ];
}
