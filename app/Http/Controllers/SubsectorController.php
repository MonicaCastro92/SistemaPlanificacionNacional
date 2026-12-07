<?php
namespace App\Http\Controllers;
use App\Models\Subsector;
use Illuminate\Http\Request;

class SubsectorController extends Controller
{
    public function index()
    {
        $subsectores = Subsector::all();

        return view('subsectores.index', compact('subsectores'));
    }

    public function create()
    {
        return view('subsectores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required',
            'nombre' => 'required',
            'macrosector' => 'required',
            'sector' => 'required'
        ]);

        Subsector::create([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'macrosector' => $request->macrosector,
            'sector' => $request->sector
        ]);

        return redirect()->route('subsectores.index')
            ->with('success', 'Subsector registrado correctamente.');
    }

    public function edit($id)
    {
        $subsector = Subsector::findOrFail($id);

        return view('subsectores.edit', compact('subsector'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo' => 'required',
            'nombre' => 'required',
            'macrosector' => 'required',
            'sector' => 'required'
        ]);

        $subsector = Subsector::findOrFail($id);

        $subsector->update([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'macrosector' => $request->macrosector,
            'sector' => $request->sector
        ]);

        return redirect()->route('subsectores.index')
            ->with('success', 'Subsector actualizado correctamente.');
    }

    public function destroy($id)
    {
        $subsector = Subsector::findOrFail($id);

        // Verificar si existen instituciones relacionadas
        if ($subsector->instituciones()->exists()) {
            return redirect()->route('subsectores.index')
                ->with('error', 'No se puede eliminar este subsector porque está asignado a una o más instituciones.');
        }

        $subsector->delete();

        return redirect()->route('subsectores.index')
            ->with('success', 'Subsector eliminado correctamente.');
    }
}