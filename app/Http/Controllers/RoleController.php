<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('descripcion', 'like', '%' . $request->buscar . '%');
        }

        $roles = $query->get();

        return view('roles.index', compact('roles'));
    }


    public function create(Request $request)
    {
        $roles = Role::all();

        $rolSeleccionado = null;
        $permisosSeleccionados = [];

        if ($request->filled('role_id')) {

            $rolSeleccionado = Role::find($request->role_id);

            if ($rolSeleccionado && is_array($rolSeleccionado->permiso)) {
                $permisosSeleccionados = $rolSeleccionado->permiso;
            }
        }

        return view('roles.create', compact(
            'roles',
            'rolSeleccionado',
            'permisosSeleccionados'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'permiso' => 'nullable|array',
        ]);

        Role::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'permiso' => $request->permiso ?? [],
        ]);

        return redirect()->route('roles.index');
    }


    public function edit($id)
    {
        $role = Role::findOrFail($id);

        return view('roles.edit', compact('role'));
    }


   public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required',
        'descripcion' => 'nullable',
        'permiso' => 'nullable|array',
    ]);

    $role = Role::findOrFail($id);

    $role->update([
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
        'permiso' => $request->permiso ?? [],
    ]);

    return redirect()->route('roles.index');
}   


    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        $role->delete();

        return redirect()->route('roles.index');
    }
    
    public function permisos($id)
{
    $role = Role::findOrFail($id);

    $permisosSeleccionados = is_array($role->permiso)
        ? $role->permiso
        : [];

    return view('roles.permisos', compact(
        'role',
        'permisosSeleccionados'
    ));
}
}