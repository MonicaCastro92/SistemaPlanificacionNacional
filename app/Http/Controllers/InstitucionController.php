<?php

namespace App\Http\Controllers;

use App\Models\Institucion;
use Illuminate\Http\Request;
use App\Models\Subsector;

class InstitucionController extends Controller
{
    // 📋 LISTAR
   public function index()
{
    $institucions = Institucion::all();

    return view('institucions.index', compact('institucions'));
}


    // 📝 FORMULARIO CREAR
    public function create()
{
$subsectores = Subsector::all();

return view('institucions.create', compact('subsectores'));

}

    // 💾 GUARDAR
    public function store(Request $request)
    {   
        $request->validate([
        'codigo' => 'required',
        'idSubsector' => 'required',
        'nivel_gobierno' => 'required',
        'estado' => 'required'
        ]);


        Institucion::create([
            'codigo' => $request->codigo,
            'idSubsector' => $request->idSubsector,
            'nivel_gobierno' => $request->nivel_gobierno,
            'estado' => $request->estado
        ]);

return redirect()->route('institucions.index');

}


    // ✏️ FORMULARIO EDITAR
 public function edit($id)
{
$institucion = Institucion::findOrFail($id);
$subsectores = Subsector::all();

return view('institucions.edit', compact('institucion', 'subsectores'));
}




    // 🔄 ACTUALIZAR
   public function update(Request $request, $id)
{
$institucion = Institucion::findOrFail($id);
$institucion->update([
    'codigo' => $request->codigo,
    'idSubsector' => $request->idSubsector,
    'nivel_gobierno' => $request->nivel_gobierno,
    'estado' => $request->estado
]);

return redirect()->route('institucions.index');


}


    // 🗑️ ELIMINAR
    public function destroy($id)
    {
        $institucion = Institucion::findOrFail($id);
        $institucion->delete();

        return redirect()->route('institucions.index');
    }
}