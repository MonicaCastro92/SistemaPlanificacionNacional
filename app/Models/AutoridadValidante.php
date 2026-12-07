<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class AutoridadValidante extends User
{
    use HasFactory;

    protected $table = 'autoridad_validantes';

    protected $primaryKey = 'idAutoridadValidante';

    protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function observaciones()
    {
        return $this->hasMany(
            Observacion::class,
            'idAutoridadValidante',
            'idAutoridadValidante'
        );
    }
}