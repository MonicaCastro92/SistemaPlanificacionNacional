<?php 

namespace App\Models; 

use Illuminate\Database\Eloquent\Model; 


class Institucion extends Model 
{ 
    protected $fillable = [
    'nombre',
    'codigo',
    'idSubsector',
    'nivel_gobierno',
    'estado',
];
    public function subsector() { 
        return $this->belongsTo( Subsector::class, 'idSubsector', 'idSubsector' ); 
        
    } 
}