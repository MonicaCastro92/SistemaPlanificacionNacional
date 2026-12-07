<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Observacion extends Model
{
    protected $table = 'observacions';

    protected $fillable = [
        'descripcion',
        'fechaRegistro',
        'idAutoridadValidante',
        'id_plan',
    ];

    protected $casts = [
        'fechaRegistro' => 'datetime',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'id_plan');
    }

    public function autoridadValidante(): BelongsTo
{
    return $this->belongsTo(
        AutoridadValidante::class,
        'idAutoridadValidante',
        'idAutoridadValidante'
    );
}
}
