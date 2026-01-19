<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeBranch extends Model
{
    protected $fillable = [
        'id_usuario_employee_branches',
        'id_sucursal_employee_branches',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario_employee_branches', 'id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'id_sucursal_employee_branches', 'id');
    }
}
