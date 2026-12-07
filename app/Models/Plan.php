<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'id_plan',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'descripcion',
        'idUsuarioExterno',
        'idEje',
        'idObjetivoNacional',
        'idODS'
    ];

    public function usuarioExterno()
    {
        return $this->belongsTo(
            UsuarioExterno::class,
            'idUsuarioExterno',
            'idUsuarioExterno'
        );
    }
    public function eje()
{
    return $this->belongsTo(Eje::class, 'idEje', 'id');
}
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
public function objetivoNacional()
{
    return $this->belongsTo(
        ObjetivoNacional::class,
        'idObjetivoNacional',
        'id'
    );
}

public function ods()
{
    return $this->belongsTo(
        Ods::class,
        'idODS',
        'id'
    );
}

}
