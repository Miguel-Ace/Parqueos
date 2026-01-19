<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Access extends Model
{
    protected $fillable = [
        'id_control_acceso_accesses',
        'identificador_accesses',
        'id_usuario_accesses',
        'fecha_hora_accesses',
    ];

    public function accessControl(): BelongsTo
    {
        return $this->belongsTo(AccessControl::class, 'id_control_acceso_accesses', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_accesses', 'id');
    }
}
