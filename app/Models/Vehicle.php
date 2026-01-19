<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'id_usuario_vehicle',
        'placa_vehicle',
        'marca_vehicle',
        'modelo_vehicle',
        'color_vehicle',
        'id_size_vehicle',
        'datos_reloj_vehicle',
        'card_no_vehicle',
        'card_status_vehicle',
        'card_type_vehicle',
        'card_password_vehicle',
        'recno_vehicle',
        'principal_vehicle',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_vehicle', 'id');
    }

    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'id_size_vehicle', 'id');
    }
}
