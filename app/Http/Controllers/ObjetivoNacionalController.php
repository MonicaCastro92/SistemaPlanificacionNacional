<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Eje;
use Illuminate\Http\Request;
use App\Models\ObjetivoNacional;

class ObjetivoNacionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $objetivos = ObjetivoNacional::all();

        return view('objetivo_nacionales.index', compact('objetivos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ejes = Eje::all();

    return view('objetivo_nacionales.create', compact('ejes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'codigo' => 'required',
        'nombre' => 'required',
        'descripcion' => 'nullable',
        'idEje' => 'required'
    ]);

    ObjetivoNacional::create([
        'codigo' => $request->codigo,
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
        'idEje' => $request->idEje
    ]);

    return redirect()->route('objetivo_nacionales.index');
}

    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $objetivo = ObjetivoNacional::findOrFail($id);
    $ejes = Eje::all();

    return view('objetivo_nacionales.edit', compact('objetivo', 'ejes'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
 
    $objetivo = ObjetivoNacional::findOrFail($id);

    $request->validate([
        'codigo' => 'required',
        'nombre' => 'required',
        'descripcion' => 'nullable',
        'idEje' => 'required'
    ]);

    $objetivo->update([
        'codigo' => $request->codigo,
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
        'idEje' => $request->idEje
    ]);
    return redirect()->route('objetivo_nacionales.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $objetivo = ObjetivoNacional::findOrFail($id);

    $objetivo->delete();

    return redirect()->route('objetivo_nacionales.index');
}
   
}
