<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'sucursal_branches',
        'id_provincia_branches',
        'id_canton_branches',
        'id_distrito_branches',
        'barrio_branches',
        'direccion_branches',
        'telefono_branches',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'id_provincia_branches', 'id');
    }

    public function canton(): BelongsTo
    {
        return $this->belongsTo(Canton::class, 'id_canton_branches', 'id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'id_distrito_branches', 'id');
    }
    
    public function parkings(): HasMany
    {
        return $this->hasMany(Parking::class, 'id_sucursal_parkings', 'id');
    }
}
