<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjetivoNacional extends Model
{
    use HasFactory;
    protected $table = 'objetivo_nacional';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'idEje'
    ];
      public function eje()
    {
        return $this->belongsTo(Eje::class, 'idEje', 'id');
    }
    public function ods()
{
    return $this->hasMany(
        Ods::class,
        'idObjetivoNacional',
        'id'
    );
}
}
