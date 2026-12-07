<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eje extends Model
{
    protected $fillable = [
    'codigo',
    'nombre',
    'descripcion'
];
public function objetivos()
{
    return $this->hasMany(ObjetivoNacional::class, 'idEje', 'id');
}
    use HasFactory;
}
