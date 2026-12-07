<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ods extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'nombre',
        'descripcion',
        'idObjetivoNacional'
    ];
    public function objetivoNacional()
    {
        return $this->belongsTo(
            ObjetivoNacional::class,
            'idObjetivoNacional',
            'id'
        );
    }
}