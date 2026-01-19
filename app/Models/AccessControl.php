<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessControl extends Model
{
    protected $fillable = [
        'control_acceso_access_controls',
        'id_sucursal_access_controls',
        'id_parqueo_access_controls',
        'ip_access_controls',
        'usuario_access_controls',
        'clave_access_controls',
        'puerto_access_controls',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'id_sucursal_access_controls', 'id');
    }

    public function parking(): BelongsTo
    {
        return $this->belongsTo(Parking::class, 'id_parqueo_access_controls', 'id');
    }
}
