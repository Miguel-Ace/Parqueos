<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Canton extends Model
{
    protected $fillable = [
        'canton_cantons',
        'id_provincia_cantons',
        'numero_cantons',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'id_provincia_cantons', 'id');
    }
}
