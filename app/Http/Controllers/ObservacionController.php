<?php

namespace App\Http\Controllers;

use App\Models\Observacion;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObservacionController extends Controller
{
    public function index()
{
    $observaciones = Observacion::with(['plan', 'autoridadValidante'])
        ->latest()
        ->get();

    return view('observaciones.index', compact('observaciones'));
}

    public function create()
    {
        $planes = Plan::all();

        return view('observaciones.create', compact('planes'));
    }

    public function store(Request $request)
    {
        $request->validate([
    'descripcion' => 'required|string',
    'id_plan' => 'nullable|exists:plans,id',
]);

        Observacion::create([
            'descripcion' => $request->descripcion,
            'fechaRegistro' => now(),
            'idAutoridadValidante' => Auth::id(),
            'id_plan' => $request->id_plan ?: null,
        ]); 

        return redirect()
            ->route('observaciones.index')
            ->with('success', 'Observación registrada correctamente.');
    }

}
