<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parking extends Model
{
    protected $fillable = [
        'parqueo_parkings',
        'identificador_parkings',
        'id_sucursal_parkings',
        'lugares_grandes_parkings',
        'lugares_peques_parkings',
        'lugares_motos_parkings',
        'lugares_grandes_ocupados_parkings',
        'lugares_peques_ocupados_parkings',
        'lugares_motos_ocupados_parkings',
        'numerados_parkings',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'id_sucursal_parkings', 'id');
    }

    public function reserves(): HasMany
    {
        return $this->hasMany(reserve::class, 'id_parqueo_reserves', 'id');
    }
}
