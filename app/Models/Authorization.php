<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Authorization extends Model
{
    protected $fillable = [
        'id_rol_permission',
        'id_user_permission',
        'id_module_permission',
        'edit_permission',
        'create_permission',
        'all_permission',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_permission', 'id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'id_module_permission', 'id');
    }
}
