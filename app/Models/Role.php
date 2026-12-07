<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
   protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'descripcion',
        'permiso',
    ];

    protected $casts = [
    'permiso' => 'array',
];
    public function users()
{
    return $this->hasMany(User::class);
}

}
