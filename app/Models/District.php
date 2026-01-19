<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = [
        'distrito_districts',
        'id_canton_districts',
        'id_provincia_districts',
    ];
}
