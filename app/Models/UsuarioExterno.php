<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UsuarioExterno extends Model
{
    use HasFactory;

    protected $table = 'usuario_externos';

    protected $primaryKey = 'idUsuarioExterno';

    protected $fillable = [
        'user_id',
        'idInstitucion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function institucion()
    {
        return $this->belongsTo(Institucion::class, 'idInstitucion');
    }
    
}
