<?php

namespace App\Http\Controllers;

use App\Models\Ods;
use App\Models\ObjetivoNacional;
use Illuminate\Http\Request;

class OdsController extends Controller
{
    public function index()
    {
        $ods = Ods::with('objetivoNacional')->get();

        return view('ods.index', compact('ods'));
    }

    public function create()
    {
        $objetivos = ObjetivoNacional::all();

        return view('ods.create', compact('objetivos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|integer',
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'idObjetivoNacional' => 'required'
        ]);

        Ods::create([
            'numero' => $request->numero,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'idObjetivoNacional' => $request->idObjetivoNacional
        ]);

        return redirect()->route('ods.index');
    }

    public function edit($id)
    {
        $ods = Ods::findOrFail($id);
        $objetivos = ObjetivoNacional::all();

        return view('ods.edit', compact('ods', 'objetivos'));
    }

    public function update(Request $request, $id)
    {
        $ods = Ods::findOrFail($id);

        $request->validate([
            'numero' => 'required|integer',
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'idObjetivoNacional' => 'required'
        ]);

        $ods->update([
            'numero' => $request->numero,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'idObjetivoNacional' => $request->idObjetivoNacional
        ]);

        return redirect()->route('ods.index');
    }

    public function destroy($id)
    {
        $ods = Ods::findOrFail($id);

        $ods->delete();

        return redirect()->route('ods.index');
    }
}