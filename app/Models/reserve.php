<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class reserve extends Model
{
    protected $fillable = [
        'id_usuario_reserves',
        'id_sucursal_reserves',
        'id_parqueo_reserves',
        'id_vehiculo_reserves',
        'fecha_hora_inicia_reserves',
        'fecha_hora_final_reserves',
        'id_size_reserves',
        'fecha_hora_entrada_reserves',
        'fecha_hora_salida_reserves',
        'observaciones_reserves',
        'espacio_reservado_reserves',
        'activo_reserves',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_reserves', 'id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'id_sucursal_reserves', 'id');
    }

    public function parking(): BelongsTo
    {
        return $this->belongsTo(Parking::class, 'id_parqueo_reserves', 'id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'id_vehiculo_reserves', 'id');
    }

    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'id_size_reserves', 'id');
    }
}
