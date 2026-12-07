<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\UsuarioExterno;
use Illuminate\Http\Request;

class PlanController extends Controller
{
  public function index(Request $request)
{
    $query = Plan::query();

    if ($request->filled('buscar')) {
        $query->where('nombre', 'like', '%' . $request->buscar . '%');
    }

    $plans = $query->with([
        'usuarioExterno.user',
        'usuarioExterno.institucion',
        'eje',
        'objetivoNacional',
        'ods'
    ])->get();

    return view('plans.index', compact('plans'));
}
  public function create()
{
    if (auth()->user()->role->nombre !== 'Usuario Externo') {
         
        return redirect()->route('dashboard')
           ->with('error', 'Solo los usuarios externos pueden ingresar planes.');
    }
      $ejes = \App\Models\Eje::all();
    $objetivos = \App\Models\ObjetivoNacional::all();
    $ods = \App\Models\Ods::all();

    return view('plans.create', compact(
        'ejes',
        'objetivos',
        'ods'
    ));

    return view('plans.create');
}
  
    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'id_plan' => 'required',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'nullable|date',
        'idEje' => 'required',
        'idObjetivoNacional' => 'required',
        'idODS' => 'required'
    ]);

    $usuarioExterno = UsuarioExterno::where(
        'user_id',
        auth()->id()
    )->firstOrFail();

    Plan::create([
        'nombre' => $request->nombre,
        'id_plan' => $request->id_plan,
        'fecha_inicio' => $request->fecha_inicio,
        'fecha_fin' => $request->fecha_fin,
        'idEje' => $request->idEje,
        'idObjetivoNacional' => $request->idObjetivoNacional,
        'idODS' => $request->idODS,
        'estado' => 'BORRADOR',
        'idUsuarioExterno' => $usuarioExterno->idUsuarioExterno
    ]);

    return redirect()->route('plans.index');
}


    public function edit($id)
    {
        $plan = Plan::findOrFail($id);

        return view('plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $plan->update([
            'nombre' => $request->nombre,
            'id_plan' => $request->id_plan,
            'estado' => $request->estado,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
        ]);

        return redirect()->route('plans.index');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);

        $plan->delete();

        return redirect()->route('plans.index');
    }
}
